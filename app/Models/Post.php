<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    Use HasFactory;
    Use HasUuids;
    // primary key
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $table = 'post';
    protected $fillable = ['title', 'body', 'author' ,'published'];
    protected $guarded = ['id'];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
