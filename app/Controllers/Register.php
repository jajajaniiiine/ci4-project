<?php

namespace App\Controllers;

class Register extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Register',
        ];
        return view('auth/register', $data);
    }
}
