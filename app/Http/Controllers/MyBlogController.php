<?php

namespace App\Http\Controllers;

use App\Models\MyBlog_User;
use App\Models\MyBlog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MyBlogController extends Controller
{

    public function addBlog(Request $request){
        DB::table('myblog')->insert([
            'user_id' => $request->input('author'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'body' => $request->input('body'),
            'created_at' => now(),
        ]);

        return redirect()->route('myblog.blogs.list')->with('success', 'Blog published');
    }

    public function getAllBlogs(){
        $blogs = MyBlog::with('user')->get();

        return view('myblog.mybloglist', compact('blogs'));
    }

    public function index(){
        $users = MyBlog_User::orderBy('name')->get();

        return view('myblog.addblog', compact('users'));
    }
}
