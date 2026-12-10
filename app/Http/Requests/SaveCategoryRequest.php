<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCategoryRequest extends FormRequest
{
    protected $errorBag = 'categoryCreation';

    /** @return array<string, array> */
    public function rules(): array
    {
        return [
            'name' => [
                'bail',
                'required',
                'string',
                'max:30',
                Rule::unique('categories')->where('user_id', $this->user()->id),
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'カテゴリー名を入力してください。',
            'name.string' => 'カテゴリー名は文字で入力してください。',
            'name.max' => 'カテゴリー名は30文字以内で入力してください。',
            'name.unique' => '同じ名前のカテゴリーがすでにあります。',
        ];
    }
}
