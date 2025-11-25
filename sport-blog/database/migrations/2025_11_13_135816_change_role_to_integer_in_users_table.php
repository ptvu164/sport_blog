<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nếu cột role chưa phải là tinyInteger thì mới đổi
            // (tránh lỗi nếu đã là tinyInteger rồi)
            $table->tinyInteger('role')->default(3)->change();

            // Kiểm tra index có tồn tại chưa → mới tạo, tránh lỗi duplicate key name
            $indexExists = DB::select("SHOW INDEX FROM users WHERE Key_name = 'idx_role'");
            if (empty($indexExists)) {
                $table->index('role', 'idx_role');
            }
        });

        // Gán quyền admin cho user đầu tiên (nếu chưa phải admin)
        DB::table('users')
            ->where('id', 1)
            ->where('role', '!=', 1)
            ->update(['role' => 1]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Xóa index nếu tồn tại
            $table->dropIndex('idx_role');
            // Trở lại kiểu string nếu cần (tùy bạn không cần rollback thì bỏ qua cũng được)
        });
    }
};