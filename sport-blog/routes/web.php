<?php

use Illuminate\Support\Facades\Route;

// === CONTROLLERS ===
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController as PublicCategoryController;
use App\Http\Controllers\TagController as PublicTagController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Author\ArticleController as AuthorArticleController;
use App\Http\Controllers\CommentController; // THÊM DÒNG NÀY

// ========= 1. ROUTE CÔNG KHAI =========
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/bai-viet/{slug}', [ArticleController::class, 'show'])
    ->name('article.show');

Route::get('/danh-muc/{slug}', [PublicCategoryController::class, 'show'])
    ->name('category.show');

Route::get('/tag/{slug}', [PublicTagController::class, 'show'])
    ->name('tag.show');

Route::get('/tim-kiem', [App\Http\Controllers\SearchController::class, 'index'])
     ->name('search');


// ========= 2. REDIRECT SAU ĐĂNG NHẬP =========
Route::get('/redirect', function () {
    $user = auth()->user();
    return match ((int) $user->role) {
        1 => redirect()->route('admin.dashboard'),
        2 => redirect()->route('author.articles.index'),
        default => redirect()->route('home'),
    };
})->middleware('auth')->name('redirect');


// ========= 3. BÌNH LUẬN (bắt buộc đăng nhập) =========
Route::middleware('auth')->group(function () {
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
         ->name('comments.store');

    // Chỉ Admin được duyệt/xóa bình luận
    Route::patch('/comments/{comment}/approve', [CommentController::class, 'approve'])
         ->name('comments.approve')
         ->middleware('role:1');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
         ->name('comments.destroy')
         ->middleware('role:1');
});


// ========= 4. ADMIN ROUTES (role = 1) =========
Route::middleware(['auth', 'role:1'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('articles', AdminArticleController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('tags', TagController::class);
        Route::resource('games', GameController::class);
        Route::resource('users', UserController::class);
        
        Route::patch('articles/{article}/publish', [AdminArticleController::class, 'publish'])
            ->name('articles.publish');

        // QUẢN LÝ BÌNH LUẬN 
        Route::get('/comments', [App\Http\Controllers\Admin\CommentController::class, 'index'])
             ->name('comments.index');
        Route::patch('/comments/{comment}/approve', [App\Http\Controllers\Admin\CommentController::class, 'approve'])
             ->name('comments.approve');
        Route::delete('/comments/{comment}', [App\Http\Controllers\Admin\CommentController::class, 'destroy'])
             ->name('comments.destroy');
    });


// ========= 5. AUTHOR ROUTES (role = 2) =========
Route::middleware(['auth', 'role:2'])
    ->prefix('author')
    ->name('author.')
    ->group(function () {
        Route::resource('articles', AuthorArticleController::class);
    });


// ========= 6. HỒ SƠ NGƯỜI DÙNG =========
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/gui-bai-viet', [App\Http\Controllers\ArticleController::class, 'create'])->name('articles.create');
    Route::post('/gui-bai-viet', [App\Http\Controllers\ArticleController::class, 'store'])->name('articles.store');

});

require __DIR__.'/auth.php';