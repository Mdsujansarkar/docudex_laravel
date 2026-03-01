<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('template_id')->unsigned();
            $table->string('name');
            $table->json('options')->nullable();
            $table->bigInteger('step_type_id')->unsigned();
            $table->smallInteger('order');
            $table->boolean('is_final')->default(false);
            $table->timestamps();

            $table->foreign('template_id')->references('id')->on('workflow_templates')->onDelete('cascade');
            $table->foreign('step_type_id')->references('id')->on('step_types')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('workflow_steps');
    }
};
