<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('versions', function (Blueprint $table) {
            $table->bigIncrements('version_id');
            $table->bigInteger('document_id')->unsigned();
            $table->bigInteger('file_id')->unsigned()->nullable();
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->string('version_number', 20)->default('1.0');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('document_id')->references('document_id')->on('documents')->onDelete('cascade');
            $table->foreign('file_id')->references('file_id')->on('files')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('versions');
    }
};
