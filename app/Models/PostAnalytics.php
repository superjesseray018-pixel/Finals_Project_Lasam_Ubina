<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostAnalytics extends Model
{
    use HasFactory;
    protected $table = 'post_analytics';
    protected $fillable = ['post_id','views','likes','comments'];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
