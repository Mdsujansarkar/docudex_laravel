<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('form_data', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('form_instance_id')->unsigned();
            $table->bigInteger('field_id')->unsigned();
            $table->text('value');
            $table->timestamp('created_at')->useCurrent();

            // Foreign key to form_instances will be added in a later migration
            $table->foreign('field_id')->references('id')->on('fields')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('form_data');
    }
};
