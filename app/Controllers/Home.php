<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function about(): string
    {
        return 'About Page: Learning CodeIgniter 4 step by step!';
    }
}
