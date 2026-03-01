<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('metas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('document_id')->unsigned();
            $table->bigInteger('meta_field_id')->unsigned();
            $table->text('meta_value');
            $table->timestamps();

            // Foreign key to documents will be added in a later migration
            $table->foreign('meta_field_id')->references('meta_field_id')->on('meta_fields')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('metas');
    }
};
