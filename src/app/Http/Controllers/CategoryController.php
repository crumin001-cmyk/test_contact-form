<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index()

    {
        $categories = Category::all();
        return view('category', compact('categories'));
    }

    public function admin()
{
    
$allContacts = \App\Models\Contact::with('category')
        ->orderBy('created_at', 'desc')
        ->limit(35)
        ->get(); 

        $page = request()->get('page', 1);
        $perPage = 7;

         $contacts = new LengthAwarePaginator(
        $allContacts->forPage($page, $perPage), 
        $allContacts->count(),                  
        $perPage,
        $page,
        ['path' => request()->url(), 'query' => request()->query()]
    );


    return view('admin', compact('contacts'));
}

}
