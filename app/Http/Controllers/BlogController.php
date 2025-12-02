<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // GET /api/blog?category=&q=&page=
    public function index(Request $req)
    {
        $q = Post::query()
            ->published()
            ->select('*')
            ->category($req->get('category'))
            ->when($req->get('q'), function ($query, $search) {
                $query->where(function($w) use ($search) {
                    $w->where('title','like',"%{$search}%")
                      ->orWhere('excerpt','like',"%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return response()->json($q);
    }

    // GET /api/blog/{slug}
    public function show($slug)
    {
        $post = Post::published()->where('slug',$slug)->firstOrFail();
        $post->append('cover_url');
        //$post->setRelation('author', $post->author()->select('id','name')->first());
        return response()->json($post);
    }

    // GET /api/blog/categorie/{category}
    public function byCategory($category)
    {
        abort_unless(in_array($category, ['omra','economique','confort','ramadan']), 404);
        $q = Post::published()->where('category',$category)
            ->orderByDesc('published_at')->paginate(12);
        return response()->json($q);
    }
}
