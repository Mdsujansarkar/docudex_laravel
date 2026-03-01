<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('fields', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('form_id')->unsigned();
            $table->string('field_name');
            $table->string('field_label');
            $table->string('field_type', 50);
            $table->json('options')->nullable();
            $table->text('validation_rules')->nullable();
            $table->smallInteger('order');
            $table->boolean('is_required');
            $table->timestamps();

            $table->foreign('form_id')->references('id')->on('forms')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('fields');
    }
};
