<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5)->default('');
            $table->string('product', 120)->default('');
            $table->string('volume', 20)->default('');
            $table->string('city', 120)->default('');
            $table->string('name', 80);
            $table->string('company', 120)->default('');
            $table->string('phone', 20);
            $table->boolean('regular')->default(false);
            $table->text('comment')->nullable();
            $table->string('page', 300)->default('');
            $table->string('ip', 45)->default('');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
