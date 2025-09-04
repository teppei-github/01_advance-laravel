<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloHelloController extends Controller
{
    //
    public function index_top()
    {
        return view('test');
    }
    public function index_aaa()
    {
        return view('test');
    }
    public function index_bbb()
    {
        return view('test');
    }
    public function index_111()
    {
        $content = '吉田のコンタクト内容';
        return view('test111', compact('content'));
    }
}
