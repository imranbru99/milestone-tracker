<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('life_milestones', function (Blueprint $table) {
            $table->id();
            $table->string('milestone');
            $table->date('hit_on')->nullable();
            $table->string('witness');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('life_milestones');
    }
};
