<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExhibitionRequest extends FormRequest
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
            'image' => ['required', 'image', 'mimes:jpeg,png'],
            'name' => ['required', 'string'],
            'brand_name' => ['nullable', 'string'],
            'item_description' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1'],
            'categories' => ['required', 'array'],
            'condition' => ['required', 'string', 'in:良好,目立った傷や汚れなし,やや傷や汚れあり,状態が悪い'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => '画像を選択してください',
            'image.mimes' => '画像はjpegかpngを選択してください',
            'name.required' => 'お名前を入力してください',
            'item_description.required' => '商品説明を入力してください',
            'item_description.max' => '商品説明は255文字以内で入力してください',
            'price.required' => '値段を入力してください',
            'categories.required' => 'カテゴリを選択してください',
            'condition.required'  => '状態を選択してください',
        ];
    }
}
