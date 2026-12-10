<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NoteCreationTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_メモ一覧から作成画面を開ける(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create());

        $this->get(route('notes.index'))->assertOk()->assertSee(route('notes.create'));
        $this->get(route('notes.create'))->assertOk()->assertSee('タイトル（必須）');
    }

    public function test_タイトルだけで自分の未分類メモを保存できる(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)->post(route('notes.store'), [
            'title' => '　Laravelの復習 ',
            'user_id' => $otherUser->id,
        ])->assertRedirect(route('notes.index'))
            ->assertSessionHas('status', 'メモを保存しました');

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Laravelの復習',
            'body' => null,
            'category_id' => null,
        ]);
    }

    public function test_作成画面で自分のカテゴリーだけを選んで保存できる(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        User::factory()->create()->categories()->create(['name' => '別の人の仕事']);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.create'))->assertOk()
            ->assertSee('学習')->assertDontSee('別の人の仕事');
        $this->post(route('notes.store'), ['title' => '復習', 'category_id' => $category->id])
            ->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => '復習',
            'category_id' => $category->id,
        ]);
    }

    public function test_別のユーザーのカテゴリーではメモを作成できない(): void
    {
        $category = User::factory()->create()->categories()->create(['name' => '学習']);

        $this->actingAs(User::factory()->create())->from(route('notes.create'))
            ->post(route('notes.store'), ['title' => '復習', 'category_id' => $category->id])
            ->assertRedirect(route('notes.create'))
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('notes', 0);
    }

    public function test_タイトルが空白だけならエラーと入力済みの本文を表示する(): void
    {
        $this->withoutVite()->actingAs(User::factory()->create());

        $this->followingRedirects()->from(route('notes.create'))->post(route('notes.store'), [
            'title' => '　 ',
            'body' => "本文の1行目\n本文の2行目",
        ])->assertOk()
            ->assertSee('タイトルを入力してください。')
            ->assertSee("本文の1行目\n本文の2行目");

        $this->assertDatabaseCount('notes', 0);
    }
}
