<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('terms', function (Blueprint $table) {
            $table->bigIncrements('term_id');
            $table->string('name')->nullable();
            $table->string('slug')->unique();
            $table->bigInteger('parent_id')->unsigned()->nullable();
            $table->bigInteger('vocabulary_id')->unsigned();
            $table->smallInteger('level')->nullable();
            $table->text('settings')->nullable();
            $table->integer('lft')->nullable();
            $table->integer('rgt')->nullable();
            $table->integer('depth')->nullable();
            $table->string('materialized_path')->nullable();
            $table->bigInteger('term_owner')->unsigned()->nullable();
            $table->boolean('is_check_list')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('parent_id')->references('term_id')->on('terms')->onDelete('set null');
            $table->foreign('vocabulary_id')->references('vocabulary_id')->on('vocabularies')->onDelete('cascade');
            $table->foreign('term_owner')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('terms');
    }
};
