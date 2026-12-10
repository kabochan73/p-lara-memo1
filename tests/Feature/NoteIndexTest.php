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

    public function test_カテゴリーを選ぶと該当するメモだけを更新順に表示する(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $otherCategory = $user->categories()->create(['name' => '仕事']);
        $user->notes()->create(['title' => '古い学習メモ', 'category_id' => $category->id])
            ->forceFill(['updated_at' => now()->subDay()])->save();
        $user->notes()->create(['title' => '新しい学習メモ', 'category_id' => $category->id]);
        $user->notes()->create(['title' => '仕事のメモ', 'category_id' => $otherCategory->id]);
        $user->notes()->create(['title' => '分類前のメモ']);

        $url = route('notes.index', ['category' => $category->id]);

        $this->withoutVite()->actingAs($user)->get($url)
            ->assertOk()
            ->assertSeeInOrder(['新しい学習メモ', '古い学習メモ'])
            ->assertDontSee('仕事のメモ')
            ->assertDontSee('分類前のメモ')
            ->assertSeeInOrder(['href="'.$url.'"', 'aria-current="page"'], false);
    }

    public function test_未分類だけに絞り込みすべての表示にも戻れる(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $user->notes()->create(['title' => '学習のメモ', 'category_id' => $category->id]);
        $user->notes()->create(['title' => '分類前のメモ']);
        $this->withoutVite()->actingAs($user);

        $this->get(route('notes.index', ['category' => 'uncategorized']))
            ->assertOk()->assertSee('分類前のメモ')->assertDontSee('学習のメモ');
        $this->get(route('notes.index'))
            ->assertOk()->assertSee('分類前のメモ')->assertSee('学習のメモ');
    }

    public function test_絞り込み結果が空の場合は専用の案内を表示する(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->create(['name' => '学習']);
        $user->notes()->create(['title' => '分類前のメモ']);

        $this->withoutVite()->actingAs($user)->get(route('notes.index', ['category' => $category->id]))
            ->assertOk()->assertSee('条件に合うメモがありません')->assertDontSee('まだメモがありません');
    }

    public function test_他人のカテゴリーや不正な絞り込み条件は404になる(): void
    {
        $category = User::factory()->create()->categories()->create(['name' => '学習']);
        $this->actingAs(User::factory()->create());

        $this->get(route('notes.index', ['category' => $category->id]))->assertNotFound();
        $this->get(route('notes.index', ['category' => [$category->id]]))->assertNotFound();
    }
}
