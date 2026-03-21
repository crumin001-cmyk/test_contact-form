<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class Test_ContactController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function confirm(Request $request)
    {
        $request->validate(Contact::$rules, Contact::messages());

        $contact = $request->only([
            'last_name',
            'first_name',
            'gender',
            'email',
            'address',
            'front_tel',
            'middle_tel',
            'back_tel',
            'building',
            'category_id',
            'detail'
    ]);
    $entireTel = $contact['front_tel'] . $contact['middle_tel'] . $contact['back_tel'];
    $fullName = $contact['last_name'] . ' ' . $contact['first_name'];

    $categories = [
        1 => '商品のお届けについて',
        2 => '返品・交換について',
        3 => 'お問い合わせについて',
        4 => '会員登録について',
        5 => 'その他',
    ];
    
    return view('confirm', compact('contact', 'fullName', 'entireTel','categories'));
    }
    public function store(Request $request)
    {
        if ($request->input('action') === 'modify') {
        return redirect('/')->withInput($request->all());
        }
        $contact = $request->only([
            'first_name',
            'last_name',
            'gender',
            'email',
            'address',
            'building',
            'category_id',
            'detail',
        ]);
        $contact['tel'] =
        $request->input('front_tel') .
        $request->input('middle_tel') .
        $request->input('back_tel');

        Contact::create($contact);

        return view('thanks');
    }
    public function admin()
{
    $contacts = \App\Models\Contact::with('category')
    ->orderBy('created_at', 'desc') 
    ->take(35) 
    ->paginate(7); 

    return view('admin', compact('contacts'));
}
}
