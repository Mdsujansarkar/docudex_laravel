<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('threads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('permalink')->unique();
            $table->string('commentable_type');
            $table->bigInteger('commentable_id')->unsigned();
            $table->integer('num_comments')->default(0);
            $table->timestamp('last_comment_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('threads');
    }
};
