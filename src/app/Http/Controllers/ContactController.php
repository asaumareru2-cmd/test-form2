<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function confirm(ContactRequest $request)
    {
        $inputs = $request->all();
        $inputs['tel'] =
    ($inputs['tel1'] ?? '') .
    ($inputs['tel2'] ?? '') .
    ($inputs['tel3'] ?? '');

    $genderMap = [
    1 => '男性',
    2 => '女性',
    3 => 'その他',
];
$inputs['gender_label'] = $genderMap[$inputs['gender']] ?? '';

$categoryMap = [
    1 => '商品のお届けについて',
    2 => '商品の交換について',
    3 => '商品トラブル',
    4 =>'ショップへのお問い合わせ',
    5 =>'その他',
];
$inputs['category_label'] = $categoryMap[$inputs['category_id']] ?? '';


    return view('confirm', compact('inputs'));
    }

    public function store(ContactRequest $request)
    {
       Contact::create([
            'last_name'=>$request->last_name,
            'first_name'=>$request->first_name,
            'gender'=>$request->gender,
            'email'=>$request->email,
            'tel'=>$request->tel,
            'address'=>$request->address,
            'building'=>$request->building,
            'category_id'=>$request->category_id,
            'detail'=>$request->detail,
        ]);
        return view('thanks');

    }
}
