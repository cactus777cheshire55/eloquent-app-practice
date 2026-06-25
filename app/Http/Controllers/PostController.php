<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * 投稿一覧画面の表示
     */
    public function index()
    {
        // 最新順（created_atの降順）で全件取得
        $posts = Post::latest()->get();
        
        return view('posts.index', [
            'posts' => $posts
        ]);
    }

    /**
     * 新規投稿作成画面の表示
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * 新規投稿の保存処理
     */
    public function store(Request $request)
    {
        // Eloquentのcreateメソッドでデータを保存（published_atには現在日時をセット）
        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'published_at' => now(),
        ]);

        return redirect('/posts');
    }

    /**
     * 投稿編集画面の表示
     */
    public function edit($id)
    {
        // 指定されたIDのデータを取得（見つからない場合は404エラー）
        $post = Post::findOrFail($id);
        
        return view('posts.edit', [
            'post' => $post
        ]);
    }

    /**
     * 投稿の更新処理
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        
        // Eloquentのupdateメソッドでデータを更新
        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect('/posts');
    }

    /**
     * 投稿の削除処理
     */
    public function delete($id)
    {
        // 指定されたIDのデータを取得して削除
        Post::findOrFail($id)->delete();

        return redirect('/posts');
    }
}