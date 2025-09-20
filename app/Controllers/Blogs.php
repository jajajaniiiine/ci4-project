<?php

namespace App\Controllers;

class Blogs extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Blogs',
        ];
        return view('main/blogs', $data);
    }
}
