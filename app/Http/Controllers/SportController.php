<?php

namespace App\Http\Controllers;

use App\Models\Sport;


class SportController extends Controller
{
    public function index()
    {
        $sport = Sport::all();
        return view('sport.index', compact('sport'));
    }
}
