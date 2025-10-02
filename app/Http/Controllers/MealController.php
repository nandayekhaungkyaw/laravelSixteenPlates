<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

class MealController extends Controller
{

    public function home()
    {
        $meals=Meal::take(8)->get();
        return view('home',compact('meals'));
    }

    public function index()
    {
     ;
        $query=Meal::query();
        if(request('query')){
            $query->where('name','like','%'.request('query').'%');
        }
          $category = request('category');
    if ($category && $category !== 'All') {
        $query->where('category', $category);
    }
    if (request('sort')) {
        $sortOption = request('sort');
        switch ($sortOption) {
            case 'asc_price':
                $query->orderBy('price', 'asc');
                break;
            case 'desc_price':
                $query->orderBy('price', 'desc');
                break;
            case 'asc_name':
                $query->orderBy('name', 'asc');
                break;
            case 'desc_name':
                $query->orderBy('name', 'desc');
                break;
            default:
                // Default sorting (if needed)
                break;
        }}

        $meals=$query->paginate(16);
       return view('meal',compact('meals'));
    }



}
