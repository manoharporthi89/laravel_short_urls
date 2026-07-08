<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;


class UserController extends Controller
{


public function index()
{

    $user = auth()->user();
    if($user->role=="SuperAdmin")
    {

        $users = User::with('company')->latest()->get();

    }

    elseif($user->role=="Admin")
    {
        $users = User::where('company_id',$user->company_id)->get();

    }
    else
    {
        abort(403);
    }

    return view('users.index',compact('users'));

}



public function create()
{

    $companies = Company::all();
    return view('users.create',compact('companies'));

}




public function store(Request $request)
{


$request->validate([

'name'=>'required',
'email'=>'required|email|unique:users',
'password'=>'required|min:6',
'role'=>'required',

]);



User::create([

'name'=>$request->name,
'email'=>$request->email,
'password'=>$request->password,
'company_id'=>$request->company_id,
'role'=>$request->role

]);


return redirect()->route('users.index')->with('success','User created');

}




public function edit(User $user)
{

$companies = Company::all();
return view('users.edit',compact('user','companies'));

}




public function update(Request $request,User $user)
{

$user->update([
'name'=>$request->name,
'company_id'=>$request->company_id,
'role'=>$request->role

]);

return redirect()->route('users.index');

}




public function destroy(User $user)
{

$user->delete();
return back();
}

}