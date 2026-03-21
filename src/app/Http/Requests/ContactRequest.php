<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "last_name" => ['required','string', 'max:8'],
            "first_name" => ['required','string', 'max:8'],
            "gender" => ['required','integer','in:1,2,3'],
            "email" => ['required', 'email'],
            "front_tel" => ['required','numeric','digits_between:1,5'],
            "middle_tel" => ['required','numeric','digits_between:1,5'],
            "back_tel" => ['required','numeric','digits_between:1,5'],
            "address" => ['required'],
            "category_id" => ['required'],
            "detail" => ['required', "max:120"],
        ];
    }

    public static function messages()
    {
        return [
            "last_name.required" => "姓を入力してください",
            "first_name.required" => "名を入力してください",
            "gender.required" => "性別を選択してください",
            "email.required" => "メールアドレスを入力してください",
            "email.email" => "メールアドレスはメール形式で入力してください",
            "front_tel.required" => "電話番号を入力してください",
            "front_tel.numeric" => "電話番号は 半角英数字で入力してください",
            'front_tel.digits_between' => "電話番号は 5桁まで数字で入力してください",
            "middle_tel.required" => "電話番号を入力してください",
            "middle_tel.numeric" => "電話番号は 半角英数字で入力してください",
            'middle_tel.digits_between' => "電話番号は 5桁まで数字で入力してください",
            "back_tel.required" => "電話番号を入力してください",
            "back_tel.numeric" => "電話番号は 半角英数字で入力してください",
            'back_tel.digits_between' => "電話番号は 5桁まで数字で入力してください",
            "address.required" => "住所を入力してください",
            "category_id.required" => "お問い合わせの種類を選択してください",
            "detail.required" => "お問い合わせ内容を入力してください",
            "detail.max" => "お問い合わせ内容は120文字以内で入力してください",
        ];
    }
}
