<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cách 1: An toàn nhất - Tạo cột mới trước, copy dữ liệu, rồi xóa cột cũ
        Schema::table('articles', function (Blueprint $table) {
            $table->string('status_temp')->default('draft')->after('status');
        });

        // Copy dữ liệu cũ sang cột mới (đảm bảo tương thích)
        DB::statement("
            UPDATE articles 
            SET status_temp = CASE 
                WHEN status = 'published' THEN 'published'
                WHEN status = 'archived' THEN 'archived'
                ELSE 'draft'
            END
        ");

        // Xóa cột cũ và đổi tên cột mới
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->renameColumn('status_temp', 'status');
        });

        // Tạo lại cột status với 4 giá trị mới
        Schema::table('articles', function (Blueprint $table) {
            $table->enum('status', ['draft', 'pending', 'published', 'archived'])
                  ->default('draft')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published', 'archived'])
                  ->default('draft')
                  ->change();
        });
    }
};