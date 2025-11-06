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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('abreviacion');
            $table->string('nombre');
            $table->string('descripcion');
            $table->string('precio');
            $table->string('orden_visual');
            $table->string('recomendacions');
             $table->string('requiere_cita');

            $table->unsignedBigInteger('status_id');
            $table-> foreign('status_id')
            ->references('id')
            ->on('statuses')
            ->onDelete('cascade')
            ->onUpdate('cascade');
            
            $table->unsignedBigInteger('category_id');
            $table-> foreign('category_id')
            ->references('id')
            ->on('categories')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->unsignedBigInteger('business_id');
            $table-> foreign('business_id')
            ->references('id')
            ->on('businesses')
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
