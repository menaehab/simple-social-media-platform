<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $groups = Group::with('user')->latest()->paginate(10);
        return view('theme.pages.home',compact('groups'));
    }
}
