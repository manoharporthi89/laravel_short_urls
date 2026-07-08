<?php

namespace App\Http\Controllers;


use App\Models\Invitation;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class InvitationController extends Controller
{


    public function index()
    {

        $user = auth()->user();


        if($user->role == "SuperAdmin")
        {

            $invitations = Invitation::with(['company','invitedBy'])->latest()->get();

        }

        else
        {

            $invitations = Invitation::with(['company','invitedBy'])->where('company_id', $user->company_id )
            ->latest()->get();

        }


        return view('invitations.index',compact('invitations'));


    }






public function create()
{

$user = auth()->user();


if($user->role=="SuperAdmin"){


$users = User::where('role','Admin')->get();

$companies = Company::all();

}


else{


$users = User::whereIn('role',['Admin','Member'])->get();
$companies = Company::where('id',$user->company_id)->get();

}

return view('invitations.create',compact('users','companies'));

}







public function store(Request $request)
{

Invitation::create([
'user_id'=>$request->user_id,

'company_id'=>$request->company_id,

'invited_by'=>auth()->id()

]);



return redirect()->route('invitations.index');

}

}