<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NoteIndexTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_自分のメモを更新順に並べて本文とカテゴリーを表示する(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $preview = str_repeat('あ', 100);

        $user->notes()->create([
            'title' => '古いメモ',
            'body' => '短い本文',
        ])->forceFill(['updated_at' => now()->subDay()])->save();

        $user->notes()->create([
            'title' => '新しいメモ',
            'body' => $preview.'この部分は表示しない',
            'category_id' => $category->id,
        ]);

        User::factory()->create()->notes()->create(['title' => '別ユーザーのメモ']);

        $this->withoutVite()->actingAs($user)->get(route('notes.index'))
            ->assertOk()
            ->assertSeeInOrder(['新しいメモ', '古いメモ'])
            ->assertSee($preview.'…')
            ->assertSee('短い本文')
            ->assertSee('学習')
            ->assertSee('未分類')
            ->assertDontSee('この部分は表示しない')
            ->assertDontSee('別ユーザーのメモ');
    }

    public function test_自分のメモがなければ空の案内を表示する(): void
    {
        $user = User::factory()->create();

        $this->withoutVite()->actingAs($user)->get(route('notes.index'))
            ->assertOk()
            ->assertSee('まだメモがありません');
    }
}
