<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserPageController extends Controller
{
    public function index(){
        return response()->json(['message' => 'Welcome User Page']);
    }
}
