<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cviebrock\EloquentSluggable\Sluggable;

class Tag extends Model {
    use SoftDeletes, Sluggable;
    protected $fillable = ['name','slug'];

    public function sluggable(): array {
        return ['slug' => ['source' => 'name']];
    }

    public function posts(){
        return $this->belongsToMany(Post::class);
    }
}
