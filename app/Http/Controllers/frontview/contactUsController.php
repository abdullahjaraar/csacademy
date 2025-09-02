<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class contactUsController extends Controller
{
    //
    public function index() {
        return view('frontEnd.contact-us');
    }
}
