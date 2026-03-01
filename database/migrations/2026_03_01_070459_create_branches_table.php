<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('code', 10)->nullable();
            $table->string('type');
            $table->string('ad_code', 10)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('type')->references('name')->on('branch_types');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
