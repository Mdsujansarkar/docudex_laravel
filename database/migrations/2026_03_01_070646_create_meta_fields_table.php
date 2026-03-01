<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('meta_fields', function (Blueprint $table) {
            $table->bigIncrements('meta_field_id');
            $table->bigInteger('field_id')->unsigned()->unique();
            $table->bigInteger('department_id')->unsigned();
            $table->timestamps();

            // Foreign keys will be added in a later migration
            // after dependent tables are created
        });
    }

    public function down(): void {
        Schema::dropIfExists('meta_fields');
    }
};
