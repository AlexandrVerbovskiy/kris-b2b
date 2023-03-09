<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    public function welcome(){
        return $this->view('welcome');
    }

    public function admin(){
        return $this->view('admin');
    }

    public function login(){
        return $this->view('auth.login');
    }

    public function registration(){
        return $this->view('auth.registration');
    }
}
