<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'About Us',
        ];
        return view('main/about', $data);
    }
}
