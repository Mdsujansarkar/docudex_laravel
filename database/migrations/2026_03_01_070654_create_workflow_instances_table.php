<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('workflow_instances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tracking_no', 20)->nullable();
            $table->string('reference_no', 20)->nullable();
            $table->integer('sequence')->nullable();
            $table->bigInteger('template_id')->unsigned();
            $table->bigInteger('category_id')->unsigned()->nullable();
            $table->bigInteger('initiator_branch')->unsigned()->nullable();
            $table->bigInteger('active_step_id')->unsigned()->nullable();
            $table->bigInteger('active_step_data_id')->unsigned()->nullable();
            $table->bigInteger('last_step_data_id')->unsigned()->nullable();
            $table->bigInteger('form_instance_id')->unsigned()->nullable();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->bigInteger('active_branch')->unsigned()->nullable();
            $table->boolean('started')->default(false);
            $table->boolean('finished')->default(false);
            $table->boolean('canceled')->default(false);
            $table->string('priority', 50)->nullable();
            $table->timestamp('priority_changed_time')->nullable();
            $table->bigInteger('priority_changed_by')->unsigned()->nullable();
            $table->text('settings')->nullable();
            $table->timestamp('initiated_at')->nullable();
            $table->date('initiated_at_date')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->date('finished_at_date')->nullable();
            $table->timestamp('step_changed_at')->nullable();
            $table->timestamps();

            $table->foreign('template_id')->references('id')->on('workflow_templates');
            $table->foreign('category_id')->references('term_id')->on('terms')->onDelete('set null');
            $table->foreign('initiator_branch')->references('id')->on('branches')->onDelete('set null');
            // Foreign keys to workflow_steps, workflow_step_data, and form_instances
            // will be added in a later migration
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('active_branch')->references('id')->on('branches')->onDelete('set null');
            $table->foreign('priority')->references('priority')->on('priorities')->onDelete('set null');
            $table->foreign('priority_changed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('workflow_instances');
    }
};
