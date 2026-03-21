<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'front_tel',
        'middle_tel',
        'back_tel',
        'tel', 
        'address',
        'building',
        'detail',
    ];

    public static $rules = array(
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'gender' => 'required|integer|min:1|max:3',
        'email' => 'required|email',
        'front_tel' => 'required|numeric|digits_between:1,5',
        'middle_tel' => 'required|numeric|digits_between:1,5',
        'back_tel' => 'required|numeric|digits_between:1,5',
        'category_id' => 'required|integer|min:1|max:5',
        'address' => 'required|string',
        'detail' => 'required|string',
    );
public static function messages()
    {
        return [
            'last_name.required' => '姓を入力してください',
            'first_name.required' => '名を入力してください',
            'gender.required' => '性別を選択してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスはメール形式で入力してください',
            'front_tel.required' => '電話番号を入力してください',
            'front_tel.numeric' => '電話番号は 半角英数字で入力してください',
            'front_tel.digits_between' => '電話番号は 5桁まで数字で入力してください',
            'middle_tel.required' => '電話番号を入力してください',
            'middle_tel.numeric' => '電話番号は 半角英数字で入力してください',
            'middle_tel.digits_between' => '電話番号は 5桁まで数字で入力してください',
            'back_tel.required' => '電話番号を入力してください',
            'back_tel.numeric' => '電話番号は 半角英数字で入力してください',
            'back_tel.digits_between' => '電話番号は 5桁まで数字で入力してください',
            'address.required' => '住所を入力してください',
            'category_id.required' => 'お問い合わせの種類を選択してください',
            'detail.required' => 'お問い合わせ内容を入力してください',
            'detail.max' => 'お問い合わせ内容は120文字以内で入力してください',
        ];
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }
}
