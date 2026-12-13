<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 作品頁的「遊戲介紹頁」排法：專色＋一段一段的場景。有填的作品才換排法，內容由 ProjectSeeder 管理。
     * 跟 case_study 分開放：有 case_study 的作品會變首頁精選，這個欄位不影響首頁。
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->json('showcase')->nullable()->after('case_study');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('showcase');
        });
    }
};
