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
    Schema::create('agents', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->string('image')->nullable();


        $table->string('role')->nullable(); // e.g Senior Agent
        $table->string('avatar')->nullable();

        $table->integer('sales')->default(0);
          $table->decimal('rating', 2, 1)->default(5.0);


        $table->timestamps();

    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
