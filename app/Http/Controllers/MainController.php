<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function showPage(): View
    {
        // Spoken Languages
        $data = [
            'Carlos' => [
                'Portuguese',
                'English'
            ],
            'Mario' => [
                'Portuguese',
                'Spanish'
            ],
            'Caroline' => [
                'Portuguese',
                'English',
                'French'
            ],
        ];

        return view('home', ['person_languages' => $data]);
    }
}
