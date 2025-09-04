<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
    public function index()
    {
        return view('welcome');
    }

    public function index_aaa_bbb()
    {
        return view('test');
    }
}
