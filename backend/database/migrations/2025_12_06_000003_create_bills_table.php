<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('owner_id');
            $t->unsignedBigInteger('flat_id');
            $t->unsignedBigInteger('bill_category_id');
            $t->decimal('amount', 10, 2);
            $t->string('month', 7);
            $t->string('type')->nullable();
            $t->enum('status', ['pending', 'paid'])->default('pending');
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
            $t->index(['owner_id', 'flat_id', 'month']);
            $t->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
            $t->foreign('flat_id')->references('id')->on('flats')->onDelete('cascade');
            //   $t->foreign('bill_category_id')->references('id')->on('bill_categories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
