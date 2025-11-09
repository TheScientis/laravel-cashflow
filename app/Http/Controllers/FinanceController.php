<?php

namespace App\Http\Controllers;

class FinanceController extends Controller
{
    public function index()
    {
        return view('pages.app.finances.index');
    }

    public function stats()
    {
        return view('pages.app.finances.stats');
    }

    public function detail()
    {
        return view('pages.app.finances.detail');
    }
}
