<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id'); // HouseOwner ID
            $table->unsignedBigInteger('user_id'); // User ID
            $table->unsignedBigInteger('flat_id')->nullable();
            $table->string('name');
            $table->string('email'); //->unique();
            $table->string('phone'); //->nullable();
            $table->timestamps();

            //  $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('owner_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
