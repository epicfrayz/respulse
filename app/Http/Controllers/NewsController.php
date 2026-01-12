<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return view('pages.news.index', [
            'pageTitle' => 'Новости'
        ]);
    }

    public function show($id)
    {
        return view('pages.news.show');
    }
}
