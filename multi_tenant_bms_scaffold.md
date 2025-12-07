# Multi-Tenant Building Management System (BMS) — Scaffold

This document contains a complete scaffold and instructions to build the Multi-Tenant Building Management System requested: Laravel API backend + Vue frontend with Tailwind, Dockerized, JWT auth, policies/gates, queue-based emails, seeds, tests, architecture diagram and scaling notes.

---

## Repo layout

```
/ (root)
├─ backend/
│  ├─ app/
│  ├─ bootstrap/
│  ├─ config/
│  ├─ database/
│  │  ├─ migrations/
│  │  ├─ seeders/
│  ├─ routes/
│  │  └─ api.php
│  ├─ tests/Feature/
│  ├─ Dockerfile
│  └─ .env.example
├─ frontend/
│  ├─ src/
│  │  ├─ components/
│  │  ├─ pages/
│  │  ├─ router/
│  ├─ tailwind.config.js
│  ├─ Dockerfile
│  └─ package.json
├─ docker-compose.yml
└─ README.md
```

---

## High level features implemented in scaffold

- Multi-tenant isolation by scoping all owner-related resources to `owner_id` and by `TenantScope` global scope for `Flat`/`Bill` where appropriate.
- JWT stateless authentication using `tymon/jwt-auth`.
- Authorization via Laravel Policies and Gates; `Admin`, `HouseOwner` roles enforced.
- Admin can create/manage House Owners and Tenants and assign tenants to a House Owner's building.
- House Owner can CRUD Flats, Bill Categories, Create Bills (amount, month, type, status), toggle status.
- Email notifications dispatched via Jobs and queued using Laravel queue (Redis) — sent when a bill is created and when a bill is paid.
- Docker + docker-compose for backend, frontend, db (mysql), redis, queue worker.
- Sample seeders and factories.
- A few feature tests demonstrating tenant-scoped queries and authorization.
- System design diagram (Mermaid) and scaling notes for 1M users.

---

## `docker-compose.yml` (recommended)

```yaml
version: '3.8'
services:
  app:
    build: ./backend
    env_file: ./backend/.env
    volumes:
      - ./backend:/var/www/html
    depends_on:
      - db
      - redis
    ports:
      - "9000:9000"
  worker:
    build: ./backend
    env_file: ./backend/.env
    command: php /var/www/html/artisan queue:work --sleep=3 --tries=3 --timeout=90
    volumes:
      - ./backend:/var/www/html
    depends_on:
      - redis
      - db
  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: bms
      MYSQL_USER: bms
      MYSQL_PASSWORD: bms
    volumes:
      - dbdata:/var/lib/mysql
    ports:
      - "3306:3306"
  redis:
    image: redis:6-alpine
    ports:
      - "6379:6379"
  frontend:
    build: ./frontend
    volumes:
      - ./frontend:/app
    ports:
      - "5173:5173"
volumes:
  dbdata:
```

---

## Backend — Key pieces

### Packages to install

- `laravel/framework` (latest)
- `tymon/jwt-auth` (JWT)
- `laravel/sanctum` (not used — note: use jwt instead)
- `spatie/laravel-permission` (optional for RBAC)
- `predis/predis` or phpredis
- `fakerphp/faker` (dev)
- `phpunit/phpunit` (testing)


### Important env (`backend/.env.example`)

```
APP_NAME=BMS
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:9000

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=bms
DB_USERNAME=bms
DB_PASSWORD=bms

QUEUE_CONNECTION=redis
REDIS_HOST=redis

JWT_SECRET=your_jwt_secret
```

### Database schema (high level)

- `users` (id, name, email, password, role [admin, owner, tenant], owner_id nullable for tenants linking to house owner)
- `buildings` (id, owner_id -> users.id, name, address)
- `flats` (id, building_id, number, floor, tenant_id nullable)
- `bill_categories` (id, owner_id, name)
- `bills` (id, flat_id, owner_id, category_id, amount, month (YYYY-MM), type (utility/rent/etc), status (pending, paid), created_at, paid_at nullable)

Add indexes: owner_id on tables, building_id, flat_id, category_id. Use composite indexes for frequent queries.

### Multi-tenant isolation strategy

- Every `owner` (house owner) has `id` in `users` table. All owner-scoped models include `owner_id` column.
- For models that belong to a building/flat, store `owner_id` directly on the row (denormalization) for fast tenant-scoped queries and to allow global indexes.
- Implement a `TenantScope` trait to add `where(owner_id, authUser->id)` when authenticated user is a House Owner. For admins, scope isn't applied.
- Also enforce in policies: Admin may bypass; Owner may only act on resources where `owner_id == auth()->id()`.

### Example `TenantScope` (app/Models/Scopes/TenantScope.php)

```php
namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $user = auth()->user();
        if (!$user) return;
        if ($user->role === 'owner') {
            $builder->where($model->getTable() . '.owner_id', $user->id);
        }
    }
}
```

Then apply this scope via a trait `UsesTenantScope` and in `Flat`, `Bill`, `BillCategory` models.

### Authentication: JWT

Use `tymon/jwt-auth` and generate tokens on login. Configure `api` guard to use `jwt` driver. Example route middleware `auth:api`.

### Policies & Gates

Create policies for `Flat`, `Bill`, `BillCategory` that check `owner_id` or for Admin role.

Example `BillPolicy@update`:

```php
public function update(User $user, Bill $bill)
{
    return $user->role === 'admin' || ($user->role === 'owner' && $bill->owner_id === $user->id);
}
```

Register policies in `AuthServiceProvider`.

### Jobs & Mail

- `BillCreated` job dispatches `SendBillCreatedMail` mailable.
- `BillPaid` job dispatches `SendBillPaidMail` mailable.

Queue driver: Redis. Worker is a service in docker-compose.

### Example migration snippets

`create_flats_table`

```php
Schema::create('flats', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('building_id');
    $table->unsignedBigInteger('owner_id');
    $table->string('number');
    $table->unsignedBigInteger('tenant_id')->nullable();
    $table->timestamps();
    $table->index(['owner_id']);
    $table->foreign('building_id')->references('id')->on('buildings')->onDelete('cascade');
});
```

`create_bills_table`

```php
Schema::create('bills', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('flat_id');
    $table->unsignedBigInteger('owner_id');
    $table->unsignedBigInteger('category_id');
    $table->decimal('amount', 10, 2);
    $table->string('month');
    $table->string('type');
    $table->string('status')->default('pending');
    $table->timestamp('paid_at')->nullable();
    $table->timestamps();
    $table->index(['owner_id', 'flat_id', 'month']);
    $table->foreign('flat_id')->references('id')->on('flats')->onDelete('cascade');
});
```

### Example controller route (routes/api.php)

```php
Route::group(['prefix' => 'v1'], function () {
    Route::post('auth/login', 'AuthController@login');

    Route::middleware(['auth:api'])->group(function () {
        Route::middleware('can:manage-owners')->group(function(){
            Route::apiResource('owners', 'Admin\OwnerController');
            Route::apiResource('tenants', 'Admin\TenantController');
        });

        Route::middleware('role:owner')->group(function(){
            Route::apiResource('flats', 'Owner\FlatController');
            Route::apiResource('bill-categories', 'Owner\BillCategoryController');
            Route::apiResource('bills', 'Owner\BillController');
            Route::post('bills/{bill}/pay', 'Owner\BillController@pay');
        });
    });
});
```

---

## Frontend (Vue 3 + Vite + Tailwind)

- Auth: Login page hits `/api/v1/auth/login` and stores JWT in localStorage; attach `Authorization: Bearer <token>` to axios requests.
- Routes: Admin and Owner dashboards.
- Components: FlatsList, BillList, BillCreate, BillDetail.
- Tailwind for styling; responsive minimal UI.

`frontend/package.json` (summary)

```json
{
  "name": "bms-frontend",
  "version": "1.0.0",
  "scripts": {
    "dev": "vite",
    "build": "vite build",
    "serve": "vite preview"
  }
}
```

`tailwind.config.js` can be the default tailwind v3 config.

Important: always attach JWT in axios interceptor and handle 401 -> redirect to login.

---

## Seeders & Factories

- `UserFactory` to create Admin (role=admin), a few House Owners (role=owner), and tenants (role=tenant with `owner_id`).
- `BuildingFactory`, `FlatFactory`, `BillCategoryFactory`, `BillFactory`.

Provide `DatabaseSeeder` to create:
- 1 admin
- 3 owners each with a building and 10 flats and 20 tenants assigned randomly
- 50 bills across flats

---

## Tests (Feature)

Examples included in `tests/Feature`:

1. `TenantScopeTest` — creates two owners A & B, resources for both, asserts that when authenticated as owner A API returns only owner A resources.
2. `BillAuthorizationTest` — asserts owner cannot update another owner's bill; admin can.

Small example test code: `tests/Feature/TenantScopeTest.php`

```php
public function test_owner_only_sees_their_flats()
{
    $ownerA = User::factory()->create(['role' => 'owner']);
    $ownerB = User::factory()->create(['role' => 'owner']);
    Flat::factory()->create(['owner_id' => $ownerA->id]);
    Flat::factory()->create(['owner_id' => $ownerB->id]);

    $token = auth()->login($ownerA);
    $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])->getJson('/api/v1/flats');
    $response->assertStatus(200)->assertJsonCount(1, 'data');
}
```

---

## System Design Diagram

```mermaid
flowchart TD
  User[User (Admin / Owner / Tenant)] -->|HTTP(S)| LB[Load Balancer]
  LB --> API[Laravel API (stateless, JWT)]
  API --> DB[(MySQL Cluster - primary + replicas)]
  API --> Redis[(Redis) - cache & queue]
  API --> Mail[SMTP / SES / Mailgun]
  API --> Storage[(S3 for static assets)]
  Frontend[Vue App (SPA)] --> LB
  Worker[Queue Worker] --> Redis
  Worker --> Mail
  note right of API: Policies & Gates enforce authorization
  note left of DB: owner_id denormalized in key tables
```

---

## Scaling to 1M users (README excerpt)

**Short plan**

1. **Horizontal API scaling** — run multiple stateless Laravel app instances behind a load balancer (ALB/NGINX). Use container orchestration (Kubernetes / ECS).
2. **Database** — move to managed cluster (Amazon RDS / Cloud SQL) with read replicas for heavy read workloads, and partitioning/sharding if write volume grows. Use connection pooling and optimize queries (indexes, avoid N+1, use pagination, caching). Consider table partitioning for `bills` by month or owner.
3. **Caching** — use Redis for caching frequent reads (owner metadata, bill categories), and for sessions if necessary.
4. **Queues and async tasks** — autoscale workers based on queue length; isolate heavy jobs (report generation) into separate queues.
5. **Storage** — use S3 for attachments and CDN for static assets.
6. **Search** — for complex filters, introduce ElasticSearch/Opensearch.
7. **Security & Multitenancy** — maintain tenant isolation at application level, add data-layer encryption and auditing.
8. **Observability** — centralized logging, metrics (Prometheus/Grafana), distributed tracing (Jaeger).
9. **Cost optimizations** — batch writes for invoices, aggregate tasks, and background cleanup.

---

## README: Setup Quickstart (local)

1. Clone repo.
2. Copy `.env.example` to `.env` in backend, set `JWT_SECRET`.
3. `docker-compose up --build -d`
4. `docker-compose exec app php artisan key:generate`
5. `docker-compose exec app php artisan migrate --seed`
6. Frontend: visit `http://localhost:5173` and login with seeded users.

---

## Security & Performance Notes

- Use prepared statements / Eloquent to avoid SQL injection.
- Add indexes on `owner_id`, `flat_id`, `month` and foreign keys.
- Eager-load relationships commonly used together (e.g., bills with flat and category) to prevent N+1.
- Validate inputs at controller/form request level.

---

## Next steps I can do for you (pick one)
- Generate the actual files (Dockerfiles, controllers, models, migrations, seeders, policy classes) for both backend and frontend in this conversation so you can paste/run them locally.
- Produce a GitHub-ready `backend/` and `frontend/` zip with all code.
- Scaffold only backend code with tests and seeders.

---

*End of scaffold summary.*

