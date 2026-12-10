<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCategoryRequest;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function store(SaveCategoryRequest $request): RedirectResponse
    {
        try {
            $request->user()->categories()->create($request->validated());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => '同じ名前のカテゴリーがすでにあります。'])
                ->errorBag('categoryCreation');
        }

        return to_route('notes.index')->with('status', 'カテゴリーを作成しました');
    }
}
