<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class roleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $roles = Role::whereNotIn('name', ['admin'])->get();
        // $roles = Role::all();
        $permissions = Permission::all();
        return view('admin.contents.permissions.all-role', compact('roles', 'permissions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.contents.roles.add-roles');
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

        $role = $request->validate(['name'=> 'required|min:4']);
      
        Role::create($role);

        return redirect('/all-roles')->with('Success', 'The role is Added Successfuly');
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
        $role = Role::findById($id);
        $permissions = Permission::all();

        return view('admin.contents.roles.edit-roles',compact('role', 'permissions'));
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
        $validated = $request->validate(['name'=>'required|min:4']);
        $role = Role::findById($id);
        $role->update($validated);

        return redirect('/all-roles')->with('Success', 'The role is Updated Successfully');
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
        $role = Role::find($id);
        $role->delete();

        return redirect()->back()->with('Success', 'The role is Deleted');
    }

    public function givePermission(Request $request, Role $role) 
    {
        if($role->hasPermissionTo($request->permission)) {
            return back()->with('Success', 'The role had permession');
        }
        $role->givePermissionTo($request->permission);
        return back()->with('Success', 'Permission is assingned to role');
    }

    public function revokePermission(Role $role, Permission $permission) 
    {
        if($role->hasPermissionTo($permission)) {
            $role->revokePermissionTo($permission);
            return back()->with('Success', 'Permission is revoked');
        }
        return back();
    }
}
