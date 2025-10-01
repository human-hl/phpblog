<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model {
    use SoftDeletes, Sluggable;
    protected $fillable = ['title','slug','description','image'];

    public function sluggable(): array {
        return ['slug' => ['source' => 'title']];
    }

    public function posts(){
        return $this->hasMany(Post::class);
    }
}
