<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['income', 'expense']);
            $table->string('title');
            $table->string('category')->nullable();
            $table->decimal('amount', 15, 2);
            $table->date('date')->index();
            $table->text('note')->nullable();
            $table->string('attachment')->nullable(); // image path
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
        Schema::table('transactions', function (Blueprint $table) {
            $table->index(['user_id', 'type', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
