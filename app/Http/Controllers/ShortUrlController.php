<?php

namespace App\Http\Controllers;


use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ShortUrlController extends Controller
{


    
public function index(){


$user = auth()->user();

if($user->role=="SuperAdmin")
{

$urls = ShortUrl::with('company')->get();
}

elseif($user->role=="Admin"){

$urls = ShortUrl::where('company_id',$user->company_id)->get();

}
else{

$urls = ShortUrl::where('user_id',$user->id)->get();
}

return view('urls.index',compact('urls'));

}







    public function create()
    {

        if(auth()->user()->role=="SuperAdmin")
        {
         abort(403);

        }

        return view('urls.create');
    }


    public function store(Request $request)
    {

        $user = auth()->user();

        if($user->role=="SuperAdmin")
        {

            abort(403);

        }

        $request->validate([
            'original_url'=>'required|url'


        ]);

        ShortUrl::create([

            'company_id'=>$user->company_id,
            'user_id'=>$user->id,
            'original_url'=>$request->original_url,
            'short_code'=>Str::random(6)

        ]);


        return redirect() ->route('urls.index')->with( 'success', 'Short URL created');

    }









    public function redirectUrl($code)
    {
        $url = ShortUrl::where(
            'short_code',
            $code
        ) ->firstOrFail();


        $url->increment('visits');

        return redirect($url->original_url);

    }





}