<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function rootImagePath(): string
    {
        $path = public_path('img');

        if (! is_dir($path)) {
            mkdir($path, 0777, true);
        }

        return $path;
    }
}
