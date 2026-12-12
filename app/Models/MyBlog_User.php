<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyBlog_User extends Model
{
    protected $table = 'myblog_users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    public function blogs(){
        return $this->hasMany(MyBlog::class, 'user_id', 'user_id');
    }
}