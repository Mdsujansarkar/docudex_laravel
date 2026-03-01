<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('widgets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('widget_type', 50);
            $table->text('description')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('widgets');
    }
};
