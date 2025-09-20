<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Contact Us',
        ];
        return view('main/contact', $data);
    }
}
