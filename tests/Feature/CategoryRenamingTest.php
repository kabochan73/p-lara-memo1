<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryRenamingTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_自分のカテゴリーをサイドバーから改名できる(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.index'))->assertOk()
            ->assertSee('学習の名前を変更')
            ->assertSee(route('categories.update', $category));

        $this->patch(route('categories.update', $category), ['name' => '　復習 '])
            ->assertRedirect(route('notes.index'))
            ->assertSessionHas('status', 'カテゴリー名を変更しました');
        $this->patch(route('categories.update', $category), ['name' => '復習'])
            ->assertRedirect(route('notes.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('復習', $category->refresh()->name);
    }

    public function test_改名で名前が重複すると対象の行にだけエラーが出る(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $otherCategory = $user->categories()->create(['name' => '仕事']);
        $this->withoutVite()->actingAs($user);

        $this->followingRedirects()->patch(route('categories.update', $category), ['name' => '仕事'])
            ->assertOk()
            ->assertSee('id="category-name-'.$category->id.'-error"', false)
            ->assertDontSee('id="category-name-'.$otherCategory->id.'-error"', false)
            ->assertDontSee('id="category-name-error"', false);

        $this->assertSame('学習', $category->refresh()->name);
    }

    public function test_別のユーザーのカテゴリーは改名できない(): void
    {
        $category = User::factory()->create()->categories()->create(['name' => '学習']);

        $this->actingAs(User::factory()->create())
            ->patch(route('categories.update', $category), ['name' => ''])
            ->assertNotFound();

        $this->assertSame('学習', $category->refresh()->name);
    }
}
