<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('direction_items', function (Blueprint $table) {
            $table->id();
            $table->string('depot')->nullable()->comment('格納場所名');
            $table->string('name')->nullable()->comment('品名');
            $table->string('style_name')->nullable()->comment('荷姿');
            $table->string('num_name')->nullable()->comment('数量');
            $table->string('palette_name')->nullable()->comment('パレット数');
            $table->string('piece')->nullable()->comment('個数');
            $table->string('customer')->nullable()->comment('お客様名');
            $table->string('shipping')->nullable()->comment('便名');
            $table->unsignedTinyInteger('inspection_flag')->default(0)->comment('受入検査');
            $table->text('memo')->nullable()->comment('作業内容');
            $table->foreignId('direction_id')->comment('出荷指示書ID')->constrained('directions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->comment('検査員')->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direction_items');
    }
};
