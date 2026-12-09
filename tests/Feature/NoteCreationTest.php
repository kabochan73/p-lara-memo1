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
