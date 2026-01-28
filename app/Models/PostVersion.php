<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostVersion extends Model
{
    use HasFactory;
    protected $fillable = ['post_id','user_id','title','content','changes_summary'];

    public function post() { return $this->belongsTo(Post::class); }
}
