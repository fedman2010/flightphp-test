<?php

class HomePage
{
    public function index()
    {
        Flight::render(__DIR__ . '/../views/home.php');
    }
}