<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyBlog extends Model
{
    protected $table = 'myblog';
    protected $primaryKey = 'myblog_id';
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(){
        return $this->belongsTo(MyBlog_User::class, 'user_id', 'user_id');
    }
}