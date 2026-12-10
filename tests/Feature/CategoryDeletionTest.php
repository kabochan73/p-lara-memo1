<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryDeletionTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_確認後にカテゴリーと所属メモだけを削除できる(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $otherCategory = $user->categories()->create(['name' => '仕事']);
        $note = $user->notes()->create(['title' => '消すメモ', 'category_id' => $category->id]);
        $otherNote = $user->notes()->create(['title' => '仕事のメモ', 'category_id' => $otherCategory->id]);
        $uncategorizedNote = $user->notes()->create(['title' => '未分類のメモ']);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.index', ['category' => $category->id]))->assertOk()
            ->assertSee('学習を削除しますか？')
            ->assertSee('所属するメモをすべて完全に削除します')
            ->assertSee('command="close" commandfor="delete-category-'.$category->id.'"', false)
            ->assertSee(route('categories.destroy', $category));
        $this->assertModelExists($category);
        $this->assertModelExists($note);

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('notes.index'))
            ->assertSessionHas('status', 'カテゴリーを削除しました');

        $this->assertModelMissing($category);
        $this->assertModelMissing($note);
        $this->assertModelExists($otherCategory);
        $this->assertModelExists($otherNote);
        $this->assertModelExists($uncategorizedNote);
    }

    public function test_別のユーザーのカテゴリーと所属メモは削除できない(): void
    {
        $owner = User::factory()->create();
        $category = $owner->categories()->create(['name' => '学習']);
        $note = $owner->notes()->create(['title' => '個人メモ', 'category_id' => $category->id]);

        $this->actingAs(User::factory()->create())
            ->delete(route('categories.destroy', $category))->assertNotFound();

        $this->assertModelExists($category);
        $this->assertModelExists($note);
    }
}
