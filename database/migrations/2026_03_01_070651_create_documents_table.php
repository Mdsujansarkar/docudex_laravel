<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('documents', function (Blueprint $table) {
            $table->bigIncrements('document_id');
            $table->string('tracking_no', 16)->unique()->nullable();
            $table->string('local_id')->nullable();
            $table->bigInteger('latest_version_id')->unsigned()->nullable();
            $table->bigInteger('checked_out_by')->unsigned()->nullable();
            $table->smallInteger('category_depth')->nullable();
            $table->bigInteger('deepest_category')->unsigned()->nullable();
            $table->date('expire_date')->nullable();
            $table->date('create_date')->nullable();
            $table->boolean('status')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign key to versions will be added in a later migration
            // after versions table is created
            $table->foreign('checked_out_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deepest_category')->references('term_id')->on('terms')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('documents');
    }
};
