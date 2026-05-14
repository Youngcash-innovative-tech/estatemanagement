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
    Schema::create('featured_properties', function (Blueprint $table) {
        $table->id();



        $table->string('title');
        $table->text('description')->nullable();

        $table->decimal('price', 15, 2);

        $table->string('location');
        $table->string('city')->nullable();

        $table->enum('type', ['house', 'apartment', 'villa', 'commercial']);
        $table->enum('status', ['sale', 'rent', 'buy']);

        $table->integer('bedrooms')->nullable();
        $table->integer('bathrooms')->nullable();
        $table->integer('area')->nullable(); // sqft

        $table->boolean('is_featured')->default(false);
        $table->boolean('is_new')->default(false);
        $table->boolean('is_hot')->default(false);

        $table->string('main_image')->nullable();
       $table->foreignId('agent_id')
      ->nullable()
      ->constrained('agents')
      ->nullOnDelete();

        $table->timestamps();
    });
}
};
