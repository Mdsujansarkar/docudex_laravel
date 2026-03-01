<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('priorities', function (Blueprint $table) {
            $table->string('priority', 50)->primary();
            $table->string('name', 50);
            $table->string('color', 7)->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('priorities');
    }
};
