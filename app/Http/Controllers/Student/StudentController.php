<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        return view('student.dashboard',[
            'menus' => Menu::all(),
            'orders' => Order::whereUser_id(Auth::user()->id)->orderBy('id', 'desc')->limit(18)->get()
        ]);
    }

    public function foodMenu()
    {
        return view('student.food-menu',[
            'menus' => Menu::all()
        ]);
    }
}
