<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class accountSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        // $login = Auth::login();
        // $userid = Auth::id();
        $user = User::find( Auth::user()->id );
        return view('admin.settings.account-settings', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        // $userid = Auth::id();
        $user = User::find( Auth::id() );
        return view('admin.settings.account-settings', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
       echo "from store method";
       echo "<pre>";
       print_r($request->input());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.settings.account-settings', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
       
            $request->validate([
                'username' => 'required|min:5',
                'name' => 'required|min:5',
                'email' => 'required|email',
                'occupation' => 'required',
                'degree' => 'required',
                'contact' => "required",
                'bio' => 'required',
                'gender' => 'required|min:3',
                'user_image' => 'image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    
           ]);
            
            if($request->hasFile('user_image')){
                $nameWithExt = $request->file('user_image')->getClientOriginalName();
                $filename = pathinfo($nameWithExt, PATHINFO_FILENAME); 
                $extinsion = $request->file('user_image')->getClientOriginalExtension(); 
                $imageName = 'users_image_'.time().'_users.'.$extinsion; 
                $image = $request->file('user_image')->storeAs('public/users', $imageName); 
                $imageNameToStore = '/storage/users/'.$imageName;    
            } else {
                $imageNameToStore = User::find($id)->user_image;
            }

        $user->name = $request->name;
        $user->occupation = $request->occupation;
        $user->country = $request->country;
        $user->degree = $request->degree;
        $user->bio = $request->bio;
        $user->gender = $request->gender;
        $user->contact = $request->contact;
        $user->dob = $request->dob;
        $user->user_image = $imageNameToStore;

        // return $user;
        $user->save();
        return redirect(route('dashboard'))->with('success', 'You have successfuly update acount');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


}
