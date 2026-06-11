<?php

namespace App\Controllers;
class c_bgh extends BaseController{
    public function __construct()
    {
        $session = session();
        if (!$session->get('logged_in') || !in_array($session->get('role'), ['bgh', 'admin'])) {
            header("Location: " . base_url('/login')); // Redirect to login page
            exit();
        }
    }

    public function index()
    {
        return view('bgh/v_index');
    }
}