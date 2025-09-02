<?php

namespace App\Http\Controllers\frontview;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class langController extends Controller
{
    //
    public function index(Request $request){
       
        $data = $request->input();
        $request->session()->put('lan', $data['lang']);

        // $value = session('lan');
        
        return redirect()->back();
    }
}
