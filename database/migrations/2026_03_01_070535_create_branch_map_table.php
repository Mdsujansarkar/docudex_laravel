<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_map', function (Blueprint $table) {
            $table->bigInteger('branch_id')->unsigned();
            $table->bigInteger('receiver_branch_id')->unsigned();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('receiver_branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->primary(['branch_id', 'receiver_branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_map');
    }
};
