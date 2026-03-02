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
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:1000'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'is_active' => ['boolean'],
        ];
    }
    public function messages()
    {
        return [
            'name.required' => '名前を入力してください',
            'name.string' => '名前を文字列で入力してください',
            'name.max' => '名前を255文字以下で入力してください',
            'bio.required' => 'bioを入力してください',
            'bio.string' => 'bioを文字列で入力してください',
            'bio.max' => 'bioを1000文字以下で入力してください',
            'age.integer' => '年齢を整数で入力してください',
            'age.min' => '年齢を0以上で入力してください',
            'age.max' => '年齢を120以内で入力してください',
        ];
    }
}
