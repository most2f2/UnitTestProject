<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController
{
    public function index()
    {
        return response()->json([
            'data' => Post::get()
        ], 200);
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);
        $post = Post::create($request->all());
        return response()->json([
            'created' => true
        ], 201);

    }
    public function show($id)
    {
        return response()->json([
            'data' => Post::find($id) ?? null
        ], 200 );
    }
    public function update(Request $request , $id)
    {
        $request->validate([
            'title' => 'string',
            'content' => 'string',
        ]);
        $post = Post::find($id);
        $post->update($request->all());
        return response()->json([
            'updated' => true
        ], 201);
    }
    public function destroy($id)
    {
        Post::find($id)->delete();
        return response()->json([
            'data' => true
        ], 200);
    }



}
