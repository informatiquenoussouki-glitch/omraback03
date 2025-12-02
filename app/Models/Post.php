<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;
    
    use SoftDeletes;

    protected $fillable = [
        'title','slug','excerpt','content',
        'cover_path','category','status','published_at',
        'reading_time','seo_title','meta_description','canonical_url','og_image',
        'user_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

     protected $appends = [
        'cover_url',
    ];

    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            if (empty($post->slug) && $post->title) {
                $post->slug = static::uniqueSlug($post->title);
            }
            if (empty($post->reading_time) && $post->content) {
                $post->reading_time = static::estimateReadingTime($post->content);
            }
        });

        static::updating(function (Post $post) {
            if (empty($post->slug) && $post->title) {
                $post->slug = static::uniqueSlug($post->title, $post->id);
            }
            if (empty($post->reading_time) && $post->content) {
                $post->reading_time = static::estimateReadingTime($post->content);
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base; $i = 2;
        while (static::query()
                ->when($ignoreId, fn($q)=>$q->where('id','!=',$ignoreId))
                ->where('slug',$slug)->exists()) {
            $slug = $base.'-'.($i++);
        }
        return $slug;
    }

    public static function estimateReadingTime(string $htmlOrText): int
    {
        $words = str_word_count(strip_tags($htmlOrText));
        return max(1, (int) ceil($words / 200)); // 200 wpm
    }

    public function getCoverUrlAttribute()
    {
        if (!$this->cover_path) {
            return null;
        }

        if (str_starts_with($this->cover_path, 'http')) {
            return $this->cover_path;
        }

        return url('storage/' . $this->cover_path);
    }


    public function scopePublished(Builder $q): Builder { return $q->where('status','published'); }

    public function scopeCategory(Builder $q, ?string $cat): Builder
    {
        $valid = ['omra','economique','confort','ramadan'];
        return $cat && in_array($cat,$valid,true) ? $q->where('category',$cat) : $q;
    }

    public function author() { return $this->belongsTo(User::class, 'user_id'); }
}