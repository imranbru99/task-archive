<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archived_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->date('left_on')->nullable();
            $table->string('reason');
            $table->boolean('searchable')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archived_tasks');
    }
};
