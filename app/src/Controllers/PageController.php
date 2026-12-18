<?php

namespace App\Controllers;

class PageController
{
    public function login($vars = [])
    {
        require __DIR__ . '/../Views/login.php';
    }

    public function register($vars = [])
    {
        require __DIR__ . '/../Views/register.php';
    }

    public function dashboard($vars = [])
    {
        require __DIR__ . '/../Views/dashboard.php';
    }

    public function profile($vars = [])
    {
        $profileUsername = $vars['username'] ?? 'sample-player';
        require __DIR__ . '/../Views/profile.php';
    }

    public function games($vars = [])
    {
        require __DIR__ . '/../Views/games.php';
    }
}
