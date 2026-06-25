<?php

use App\Http\Controllers\PostController;

// 投稿一覧画面の表示
Route::get('/posts', [PostController::class, 'index']);

// 新規投稿作成画面の表示
Route::get('/posts/create', [PostController::class, 'create']);

// 新規投稿の保存処理
Route::post('/posts', [PostController::class, 'store']);

// 投稿編集画面の表示
Route::get('/posts/{id}/edit', [PostController::class, 'edit']);

// 投稿の更新処理
Route::put('/posts/{id}', [PostController::class, 'update']);

// 投稿の削除処理
Route::delete('/posts/{id}', [PostController::class, 'delete']);
