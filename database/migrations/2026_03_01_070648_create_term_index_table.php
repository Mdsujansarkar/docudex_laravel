<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('term_index', function (Blueprint $table) {
            $table->bigInteger('document_id')->unsigned();
            $table->bigInteger('term_id')->unsigned();
            $table->timestamps();

            $table->primary(['document_id', 'term_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('term_index');
    }
};
