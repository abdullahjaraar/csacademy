<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Store\File\Paths;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class userController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::all();
        return view('admin.contents.users.users-index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.register');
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
        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = md5('$request->password');

        $user->save();

        return redirect(route('admin.all-user'));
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
        $user = User::find($id);
        $roles = Role::all();
        $permissions = Permission::all();

        return view('admin.contents.users.user-role', compact('user', 'roles', 'permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $user = User::find($id);
        // return view('admin.account-settings', compact('user'));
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
        //
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();

        return redirect()->back();
    }

    
    //  * Assign the specified role to user......
     
    public function assignRole(Request $request, User $user)
    {
        if($user->hasRole($request->role)){
            return back()->with('Success', 'The user has this role');
        }
        $user->assignRole($request->role);
        return back()->with('Success', 'The role is assigned to this User');
    }

    //  * Remove the specified role to user.....

    public function removeRole(User $user, Role $role)
    {
        if($user->hasRole($role)){
            $user->removeRole($role);
            return back()->with('Success', 'The role is revoked ');
        }
        return back()->with('Success', 'The role is revoked ');
    }

     //  * Assign the specified permission to user.....

    public function givePermission(Request $request, User $user)
    {
        if($user->hasPermissionTo($request->permission)) {
            return back();
        }
        $user->givePermissionTo($request->permission);
        return back();
    }

     //  * Assign the specified permission to user.....

    public function revokePermission(User $user, Permission $permission) 
    {
        if($user->hasPermissionTo($permission)) {
            $user->revokePermissionTo($permission);
            return back();
        }
        return back();
    }
}
