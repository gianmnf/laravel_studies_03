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
            'John' => [
                'Portuguese',
                'English'
            ],
            'Mary' => [
                'Portuguese',
                'Spanish'
            ],
            'Anna' => [
                'Portuguese',
                'English',
                'French'
            ],
        ];

        return view('home', ['person_languages' => $data]);
    }
}
