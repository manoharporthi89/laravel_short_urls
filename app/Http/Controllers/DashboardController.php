<?php

namespace App\Http\Controllers;


class DashboardController extends Controller
{


public function redirect(){


$user = auth()->user();

return match($user->role){

'SuperAdmin'=>redirect()->route('superadmin.dashboard'),

'Admin'=>redirect()->route('admin.dashboard'),

'Member'=>redirect()->route('member.dashboard'),

};


}


public function superAdmin(){
	
return view('dashboard.superadmin');
}



public function admin(){

return view('dashboard.admin');

}



public function member(){

return view('dashboard.member');

}



}