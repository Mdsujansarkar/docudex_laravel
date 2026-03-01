<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('workflow_templates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->bigInteger('form_id')->unsigned();
            $table->bigInteger('department_id')->unsigned()->nullable();
            $table->bigInteger('category_id')->unsigned()->nullable();
            $table->smallInteger('total_steps')->default(0);
            $table->boolean('status')->default(false);
            $table->boolean('bulk')->default(false);
            $table->timestamps();

            // Foreign key to forms will be added in a later migration
            $table->foreign('department_id')->references('term_id')->on('terms')->onDelete('set null');
            $table->foreign('category_id')->references('term_id')->on('terms')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('workflow_templates');
    }
};
