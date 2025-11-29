<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id('id_task');
            $table->string('title');
            $table->string('description')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Foreign key ke group_tasks
            $table->unsignedBigInteger('id_group');
            $table->foreign('id_group')->references('id_group')->on('group_tasks')->onDelete('cascade');

            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();

            $table->tinyInteger('priority')->nullable();

            // status: success / on progress
            $table->enum('status', ['On Progress', 'Success'])->default('On Progress');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
