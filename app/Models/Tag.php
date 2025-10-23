<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    use HasUuids;
    //primary key
     protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
      protected $table = 'tag';
    protected $fillable = ['title'];
    protected $guarded = ['id'];


    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}
