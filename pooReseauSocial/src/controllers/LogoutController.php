<?php

class LogoutController extends Controller
{
    public function index()
    {
        session_start();
        session_destroy();

        header('Location: /');
        exit;
    }
}