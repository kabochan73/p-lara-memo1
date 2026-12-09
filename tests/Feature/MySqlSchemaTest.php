<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('mysql')]
class MySqlSchemaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Requires the dedicated MySQL test database.');
        }

        $this->assertSame('quick_memo_test', DB::connection()->getDatabaseName());

        DB::beginTransaction();
        $this->beforeApplicationDestroyed(fn () => DB::rollBack());
    }

    public function test_同じメールアドレスは登録できない(): void
    {
        $user = User::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);

        User::factory()->create(['email' => $user->email]);
    }

    public function test_カテゴリー名は同じユーザー内で重複できない(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $owner->categories()->create(['name' => '学習']);
        $otherUser->categories()->create(['name' => '学習']);

        $this->expectException(UniqueConstraintViolationException::class);

        $owner->categories()->create(['name' => '学習']);
    }

    public function test_別のユーザーのカテゴリーを設定すると外部キー制約で拒否される(): void
    {
        $owner = User::factory()->create();
        $category = User::factory()->create()->categories()->create(['name' => '学習']);

        $this->expectException(QueryException::class);
        $this->expectExceptionCode('23000');
        $this->expectExceptionMessage('notes_user_id_category_id_foreign');

        DB::table('notes')->insert([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => '復習',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_カテゴリーを削除すると所属メモだけが削除される(): void
    {
        $owner = User::factory()->create();
        $category = $owner->categories()->create(['name' => '学習']);
        $otherCategory = $owner->categories()->create(['name' => '仕事']);
        $note = $owner->notes()->create(['title' => 'メモ', 'category_id' => $category->id]);
        $otherNote = $owner->notes()->create(['title' => 'メモ', 'category_id' => $otherCategory->id]);
        $uncategorized = $owner->notes()->create(['title' => 'メモ']);

        $this->assertTrue($note->user->is($owner));
        $this->assertTrue($category->user->is($owner));
        $this->assertTrue($note->category->is($category));
        $this->assertTrue($category->notes()->sole()->is($note));
        $this->assertNull($uncategorized->category);
        $this->assertNull($uncategorized->body);

        $category->delete();

        $this->assertModelMissing($category);
        $this->assertModelMissing($note);
        $this->assertModelExists($otherNote);
        $this->assertModelExists($uncategorized);
    }
}
