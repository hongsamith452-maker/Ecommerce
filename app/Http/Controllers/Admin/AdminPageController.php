<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminPageController extends Controller
{
    public function index(){
        return response()->json(['message' => 'Welcome Admin Page']);
    }
}
