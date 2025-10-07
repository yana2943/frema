<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:20'],
            'postal_code' => ['required', 'string', 'size:8', 'regex:/^\d{3}-\d{4}$/'],
            'address' => ['required', 'string'],
            'building' => ['nullable', 'string'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'お名前を入力してください',
            'name.max' => 'お名前を20字以内で入力してください',
            'postal_code.required' => '郵便番号を入力してください',
            'postal_code.size'     => '郵便番号は8文字で入力してください',
            'postal_code.regex'    => '郵便番号の形式が正しくありません',
            'address.required'     => '住所を入力してください',
        ];
    }
}
