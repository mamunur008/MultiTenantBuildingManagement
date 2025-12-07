<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('flats', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('building_id');
            $t->unsignedBigInteger('owner_id');
            $t->string('number');
            $t->integer('floor')->nullable();
            $t->unsignedBigInteger('tenant_id')->nullable();
            $t->timestamps();
            $t->index('owner_id');

        });
    }
    public function down()
    {
        Schema::dropIfExists('flats');
    }
};