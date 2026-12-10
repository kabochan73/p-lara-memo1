<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NoteEditingTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_カードから詳細を開いて保存済みの内容を確認できる(): void
    {
        $user = User::factory()->create();
        $note = $user->notes()->create(['title' => '復習', 'body' => '保存済みの本文']);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.index'))->assertOk()->assertSee(route('notes.edit', $note));
        $this->get(route('notes.edit', $note))
            ->assertOk()
            ->assertSee('value="復習"', false)
            ->assertSee('保存済みの本文');
    }

    public function test_自分のメモを編集して本文を空にできる(): void
    {
        $user = User::factory()->create();
        $note = $user->notes()->create(['title' => '復習', 'body' => '保存済みの本文']);

        $this->actingAs($user)->patch(route('notes.update', $note), [
            'title' => '　復習メモ ',
            'body' => '',
        ])->assertRedirect(route('notes.index'))
            ->assertSessionHas('status', 'メモを保存しました');

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => '復習メモ', 'body' => null]);
    }

    public function test_編集時もタイトルが空なら保存せず入力した本文を保持する(): void
    {
        $user = User::factory()->create();
        $note = $user->notes()->create(['title' => '復習', 'body' => '保存済みの本文']);

        $this->actingAs($user)->from(route('notes.edit', $note))
            ->patch(route('notes.update', $note), ['title' => '', 'body' => '入力中の本文'])
            ->assertRedirect(route('notes.edit', $note))
            ->assertSessionHasErrors('title')
            ->assertSessionHasInput('body', '入力中の本文');

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => '復習', 'body' => '保存済みの本文']);
    }

    public function test_メモのカテゴリーを確認して変更し未分類に戻せる(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $otherCategory = $user->categories()->create(['name' => '仕事']);
        $note = $user->notes()->create(['title' => '復習', 'category_id' => $category->id]);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.edit', $note))->assertOk()
            ->assertSee('value="'.$category->id.'" selected', false);
        $this->patch(route('notes.update', $note), ['title' => '復習', 'category_id' => $otherCategory->id])
            ->assertRedirect(route('notes.index'));
        $this->assertDatabaseHas('notes', ['id' => $note->id, 'category_id' => $otherCategory->id]);

        $this->patch(route('notes.update', $note), ['title' => '復習', 'category_id' => ''])
            ->assertRedirect(route('notes.index'));
        $this->assertDatabaseHas('notes', ['id' => $note->id, 'category_id' => null]);
    }

    public function test_別のユーザーのカテゴリーに変更できない(): void
    {
        $user = User::factory()->create();
        $note = $user->notes()->create(['title' => '復習']);
        $category = User::factory()->create()->categories()->create(['name' => '学習']);

        $this->actingAs($user)->from(route('notes.edit', $note))
            ->patch(route('notes.update', $note), ['title' => '更新案', 'category_id' => $category->id])
            ->assertRedirect(route('notes.edit', $note))
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => '復習', 'category_id' => null]);
    }

    public function test_別のユーザーのメモと存在しないメモは編集できない(): void
    {
        $owner = User::factory()->create();
        $note = $owner->notes()->create(['title' => '個人メモ']);
        $missingNoteId = $note->id + 1;
        $this->actingAs(User::factory()->create());

        $this->get(route('notes.edit', $note))->assertNotFound();
        $this->patch(route('notes.update', $note), ['title' => ''])->assertNotFound();
        $this->get(route('notes.edit', $missingNoteId))->assertNotFound();
        $this->patch(route('notes.update', $missingNoteId), ['title' => ''])->assertNotFound();

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => '個人メモ']);
    }

    public function test_詳細画面から削除の確認を開き自分のメモだけを削除できる(): void
    {
        $user = User::factory()->create();
        $note = $user->notes()->create(['title' => '削除するメモ']);
        $otherNote = $user->notes()->create(['title' => '残すメモ']);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.edit', $note))->assertOk()
            ->assertSee('メモを削除しますか？')
            ->assertSee('キャンセル')
            ->assertSee(route('notes.destroy', $note));
        $this->assertModelExists($note);

        $this->delete(route('notes.destroy', $note))
            ->assertRedirect(route('notes.index'))
            ->assertSessionHas('status', 'メモを削除しました');

        $this->assertModelMissing($note);
        $this->assertModelExists($otherNote);
    }

    public function test_別のユーザーのメモと存在しないメモは削除できない(): void
    {
        $owner = User::factory()->create();
        $note = $owner->notes()->create(['title' => '個人メモ']);
        $this->actingAs(User::factory()->create());

        $this->delete(route('notes.destroy', $note))->assertNotFound();
        $this->delete(route('notes.destroy', $note->id + 1))->assertNotFound();

        $this->assertModelExists($note);
    }
}
