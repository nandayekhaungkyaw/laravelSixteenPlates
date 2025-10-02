<?php

namespace App\Http\Controllers;

use App\Models\Curry;
use Illuminate\Http\Request;

class CurryController extends Controller
{

    public function home()
    {
        $curries=Curry::take(3)->get();
        return view('home',compact('curries'));
    }

    public function menu()
    {
     ;
        $query=Curry::query();
        if(request('query')){
            $query->where('name','like','%'.request('query').'%');
        }
        if(request('category')){
            $query->where('category',request('category'));
        }
        $curries=$query->paginate(9);
       return view('menu',compact('curries'));
    }


    public function contact()
    {
        return view('contact');
    }
}
