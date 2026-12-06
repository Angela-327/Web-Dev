<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{   
    //query builder
    public function addUser(Request $request){
        DB::table('users')->insert([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'username' => $request->input('username'),
            'city' => $request->input('city'),
            'zip' => $request->input('zip'),
            'status_id' => $request->input('status'),
        ]);

        return redirect()->route('users.list');
    }

    public function getAllUser(){
        //$users = DB::table('user')->get();
        $users = user::with('status')->get();

        return view('users.list', compact('users'));
    }

    public function index(){
        $statuses = DB::table('statuses')->get();
        return view('users.add', compact('statuses'));
    }
    
}
