<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostAdminController extends Controller
{
    // GET /api/admin/posts?status=&category=&q=&page=
    public function index(Request $req)
    {
        $q = Post::query()
            ->when($req->get('status'), fn($w,$s)=>$w->where('status',$s))
            ->when($req->get('category'), fn($w,$c)=>$w->where('category',$c))
            ->when($req->get('q'), function($w,$search){
                $w->where(function($x) use ($search) {
                    $x->where('title','like',"%{$search}%")
                      ->orWhere('excerpt','like',"%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($req->integer('per_page', 10));

        return response()->json($q);
    }

    // POST /api/admin/posts
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $post = new Post($data);
        $post->user_id = $request->user()->id;

        if ($request->hasFile('cover')) {
            $post->cover_path = $request->file('cover')->store('blog', 'public');
        }
        if (($data['status'] ?? 'draft') === 'published' && empty($data['published_at'])) {
            $post->published_at = now();
        }
        $post->save();

        $post->append('cover_url');
        return response()->json($post, 201);
    }

    // GET /api/admin/posts/{id}
    public function show($id)
    {
        $post = Post::findOrFail($id);
        $post->append('cover_url');
        return response()->json($post);
    }

    // PUT /api/admin/posts/{id}
    public function update(UpdatePostRequest $request, $id)
    {
        $post = Post::findOrFail($id);
        $data = $request->validated();

        $post->fill($data);

        if ($request->hasFile('cover')) {
            if ($post->cover_path) Storage::disk('public')->delete($post->cover_path);
            $post->cover_path = $request->file('cover')->store('blog', 'public');
        }

        if (($data['status'] ?? $post->status) === 'published' && empty($post->published_at)) {
            $post->published_at = now();
        }
        $post->save();

        $post->append('cover_url');
        return response()->json($post);
    }

    // DELETE /api/admin/posts/{id}
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        if ($post->cover_path) Storage::disk('public')->delete($post->cover_path);
        $post->delete();
        return response()->json(['ok' => true]);
    }

    // PUT /api/admin/posts/{id}/publish
    public function publish($id, Request $request)
    {
        $post = Post::findOrFail($id);
        $status = $request->input('status'); // 'published' ou 'draft'
        abort_unless(in_array($status,['draft','published']), 422);

        $post->status = $status;
        $post->published_at = $status === 'published' ? now() : null;
        $post->save();

        return response()->json($post);
    }
}
