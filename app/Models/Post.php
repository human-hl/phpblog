<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;
use Carbon\Carbon;

class Post extends Model {
    use SoftDeletes, Sluggable;

    protected $fillable = [
        'user_id','category_id','title','slug','excerpt','content','image','is_published','published_at'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function sluggable(): array {
        return ['slug' => ['source' => 'title']];
    }

    public function user(){ return $this->belongsTo(User::class); }
    public function category(){ return $this->belongsTo(Category::class); }
    public function tags(){ return $this->belongsToMany(Tag::class); }
    public function comments(){ return $this->hasMany(Comment::class); }
      public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished($q){
        return $q->where('is_published',true)->whereNotNull('published_at')->where('published_at','<=',now());
    }
}
