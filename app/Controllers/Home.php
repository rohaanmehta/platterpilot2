<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index($id = null): string
    {
        echo $id;
        exit;
        return view('welcome_message');
    }

    public function test(): string
    {
        echo 'test';exit;
    }
}
