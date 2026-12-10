<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryCreationTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_サイドバーに自分のカテゴリーだけが表示される(): void
    {
        $user = User::factory()->create();
        $user->categories()->create(['name' => '自分の学習']);
        User::factory()->create()->categories()->create(['name' => '別の人の仕事']);

        $this->withoutVite()->actingAs($user)->get(route('notes.index'))
            ->assertOk()
            ->assertSeeInOrder(['メモを作成', 'カテゴリー作成', 'すべて', '未分類', '自分の学習', 'ログアウト'])
            ->assertDontSee('別の人の仕事');
    }

    public function test_別のユーザーと同じ名前でも自分のカテゴリーを作成できる(): void
    {
        $user = User::factory()->create();
        User::factory()->create()->categories()->create(['name' => '学習']);

        $this->actingAs($user)->post(route('categories.store'), ['name' => '　学習 '])
            ->assertRedirect(route('notes.index'))
            ->assertSessionHas('status', 'カテゴリーを作成しました');

        $this->assertDatabaseHas('categories', ['user_id' => $user->id, 'name' => '学習']);
    }

    public function test_名前が重複すると作成フォームが開いたままエラーを表示する(): void
    {
        $user = User::factory()->create();
        $user->categories()->create(['name' => '学習']);

        $response = $this->withoutVite()->actingAs($user)->followingRedirects()
            ->from(route('notes.index'))
            ->post(route('categories.store'), ['name' => '学習'])
            ->assertOk()
            ->assertSee('value="学習"', false)
            ->assertSee('同じ名前のカテゴリーがすでにあります。');

        $this->assertMatchesRegularExpression('/<details\b[^>]*\sopen(?:\s|>)/', $response->getContent());
        $this->assertDatabaseCount('categories', 1);
    }
}
