<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('comments', function (Blueprint $table) {
            // XÓA 3 cột cũ không dùng nữa (nếu có)
            if (Schema::hasColumn('comments', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('comments', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('comments', 'status')) {
                $table->dropColumn('status');
            }

            // Thêm cột parent_id (cho reply)
            if (!Schema::hasColumn('comments', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('user_id');
                $table->foreign('parent_id')->references('id')->on('comments')->onDelete('cascade');
                $table->index('parent_id');
            }

            // Thay status cũ bằng is_approved (boolean)
            if (!Schema::hasColumn('comments', 'is_approved')) {
                $table->boolean('is_approved')->default(false)->after('content');
                $table->index('is_approved');
            }

            // Đảm bảo user_id là foreign key đúng chuẩn (nếu chưa có)
            if (!Schema::hasColumn('comments', 'user_id')) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            }
        });
    }

    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'is_approved']);
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        });
    }
};