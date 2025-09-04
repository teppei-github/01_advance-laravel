<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class HelloController extends Controller
{
    //
    public function index()
    {
        return view('index');
    }
    public function index_top()
    {
        return view('test');
    }

    public function users()
    {

        return view('users');
    }

    public function employees()
    {
        $employees = Employee::all();
        return view('employees', ['employees' => $employees]);
    }
}
