<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class aboutUsController extends Controller
{
    //
    public function index() {
        return view('frontEnd.about-us');
    }
}
