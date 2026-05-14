<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clients_testimonies', function (Blueprint $table) {
            $table->id();
             $table->string('name');
            $table->string('role')->nullable(); // e.g Homeowner, Investor
            $table->string('image')->nullable();

           $table->text('message');

           $table->integer('rating')->default(5); // 1 - 5 stars

            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients_testimonies');
    }
};
