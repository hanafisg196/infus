<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }
    public function dashboard()
    {
        return view('pages.dashboard');
    }
    public function login()
    {
        return view('pages.login');
    }
    public function socialAcountSetup()
    {
        return view('pages.social-account-setup');
    }
}
