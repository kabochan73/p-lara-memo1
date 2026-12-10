<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveNoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $categories = $user->categories()->orderBy('name')->get();
        $filter = $request->query('category');
        $notes = $user->notes()
            ->with('category')
            ->latest('updated_at')
            ->latest('id');

        if ($filter === 'uncategorized') {
            $notes->whereNull('category_id');
        } elseif ($filter !== null) {
            abort_unless($categories->contains(fn ($category) => (string) $category->id === $filter), 404);

            $notes->where('category_id', $filter);
        }

        return view('notes.index', [
            'notes' => $notes->get(),
            'categories' => $categories,
            'filter' => $filter,
        ]);
    }

    public function create(Request $request): View
    {
        return view('notes.create', [
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(SaveNoteRequest $request): RedirectResponse
    {
        $request->user()->notes()->create($request->validated());

        return to_route('notes.index')->with('status', 'メモを保存しました');
    }

    public function edit(Request $request, Note $note): View
    {
        return view('notes.edit', [
            'note' => $note,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(SaveNoteRequest $request, Note $note): RedirectResponse
    {
        $note->update($request->validated());

        return to_route('notes.index')->with('status', 'メモを保存しました');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return to_route('notes.index')->with('status', 'メモを削除しました');
    }
}
