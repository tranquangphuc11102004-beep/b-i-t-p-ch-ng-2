<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('home'); // Trả về trang chủ
    }

    public function projects()
    {
        return view('projects'); // Trả về trang dự án
    }

    public function contact()
    {
        return view('contact'); // Trả về trang liên hệ
    }
}
