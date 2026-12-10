<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCategoryRequest extends FormRequest
{
    protected $redirectRoute = 'notes.index';

    protected function prepareForValidation(): void
    {
        $this->errorBag = $this->categoryErrorBag();
    }

    public function categoryErrorBag(): string
    {
        $category = $this->route('category');

        return $category instanceof Category ? 'categoryRename'.$category->id : 'categoryCreation';
    }

    /** @return array<string, array> */
    public function rules(): array
    {
        $uniqueName = Rule::unique('categories')->where('user_id', $this->user()->id);
        $category = $this->route('category');

        if ($category instanceof Category) {
            $uniqueName->ignore($category);
        }

        return [
            'name' => [
                'bail',
                'required',
                'string',
                'max:30',
                $uniqueName,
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
