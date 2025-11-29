<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_tasks', function (Blueprint $table) {
            $table->id('id_group');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title_group');
            $table->string('description')->nullable();
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();

            // status: On progress / Pending / Success
            $table->enum('status', ['Pending', 'On Progress', 'Success'])->default('Pending');

            $table->tinyInteger('priority')->nullable(); // 1–5 misalnya
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_tasks');
    }
};
