<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveNoteRequest extends FormRequest
{
    /** @return array<string, array> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'body' => ['nullable', 'string', 'max:5000'],
            'category_id' => [
                'bail',
                'nullable',
                'integer',
                'min:1',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'タイトルを入力してください。',
            'title.string' => 'タイトルは文字で入力してください。',
            'title.max' => 'タイトルは100文字以内で入力してください。',
            'body.string' => '本文は文字で入力してください。',
            'body.max' => '本文は5,000文字以内で入力してください。',
            'category_id.integer' => '選択できるカテゴリーを指定してください。',
            'category_id.min' => '選択できるカテゴリーを指定してください。',
            'category_id.exists' => '選択できるカテゴリーを指定してください。',
        ];
    }
}
