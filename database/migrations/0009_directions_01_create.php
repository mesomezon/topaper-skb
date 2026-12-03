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
        Schema::create('directions', function (Blueprint $table) {
            $table->id();
            $table->date('name')->nullable()->comment('作成日');
            $table->date('work_date')->comment('作成日');
            $table->unsignedTinyInteger('type')->default(1)->comment('入出荷タイプ');
            $table->unsignedTinyInteger('issue_flag')->default(0)->comment('発行フラグ');
            $table->date('inout_date')->comment('出荷日');
            $table->unsignedTinyInteger('attachment_flag')->default(1)->comment('別紙');
            $table->unsignedTinyInteger('valid')->default(1)->comment('状態');
            $table->string('palette')->nullable()->comment('パレット数');
            $table->string('piece')->nullable()->comment('個数');
            $table->text('memo')->nullable()->comment('メモ');
            $table->unsignedTinyInteger('lock')->default(0)->comment('ロック状態');
            $table->foreignId('user_id')->nullable()->comment('作成者')->constrained('users')->nullOnDelete();
            $table->foreignId('result_id')->nullable()->comment('検査結果確認者')->constrained('users')->nullOnDelete();
            $table->foreignId('confirm_id')->nullable()->comment('確認者')->constrained('users')->nullOnDelete();
            $table->foreignId('issue_id')->nullable()->comment('発行者')->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('directions');
    }
};
