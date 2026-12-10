<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCategoryRequest;
use App\Models\Category;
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

    public function update(SaveCategoryRequest $request, Category $category): RedirectResponse
    {
        try {
            $category->update($request->validated());
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => '同じ名前のカテゴリーがすでにあります。'])
                ->errorBag($request->categoryErrorBag());
        }

        return to_route('notes.index')->with('status', 'カテゴリー名を変更しました');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return to_route('notes.index')->with('status', 'カテゴリーを削除しました');
    }
}
