<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('workflow_step_data', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('workflow_id')->unsigned();
            $table->bigInteger('workflow_step_id')->unsigned();
            $table->text('observation')->nullable();
            $table->text('recipients')->nullable();
            $table->bigInteger('checked_by')->unsigned()->nullable();
            $table->bigInteger('branch_id')->unsigned()->nullable();
            $table->text('settings')->nullable();
            $table->timestamps();

            $table->foreign('workflow_id')->references('id')->on('workflow_instances')->onDelete('cascade');
            // Foreign key to workflow_steps will be added in a later migration
            $table->foreign('checked_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('workflow_step_data');
    }
};
