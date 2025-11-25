<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Đổi cột slug thành nullable
            $table->string('slug', 200)->nullable()->change();
        });

        // Kiểm tra nếu chưa có index unique thì mới thêm
        $indexExists = collect(DB::select("SHOW INDEX FROM articles WHERE Key_name = 'articles_slug_unique'"))->isNotEmpty();

        if (!$indexExists) {
            Schema::table('articles', function (Blueprint $table) {
                $table->unique('slug', 'articles_slug_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropUnique('articles_slug_unique');
            $table->string('slug', 200)->nullable(false)->change();
        });
    }
};