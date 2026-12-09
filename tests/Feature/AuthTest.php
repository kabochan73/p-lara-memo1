<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        if ($connection->getDriverName() === 'mysql') {
            $this->assertSame('quick_memo_test', $connection->getDatabaseName());
        }
    }

    public function test_未ログインでメモ一覧を開くとログイン画面へ進む(): void
    {
        $this->get(route('notes.index'))->assertRedirect(route('login'));
    }

    public function test_登録画面とログイン画面を開ける(): void
    {
        $this->withoutVite();

        $this->get(route('register'))->assertOk()->assertSee('パスワード確認');
        $this->get(route('login'))->assertOk()->assertSee('アカウント登録へ');
    }

    public function test_登録するとパスワードがハッシュ化されて自動ログインする(): void
    {
        $this->post(route('register'), [
            'email' => 'memo@example.com',
            'password' => 'example-password',
            'password_confirmation' => 'example-password',
        ])->assertRedirect(route('notes.index'));

        $user = User::where('email', 'memo@example.com')->sole();

        $this->assertNotSame('example-password', $user->password);
        $this->assertTrue(Hash::check('example-password', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_登録の入力エラーではメールを保持しパスワードを保持しない(): void
    {
        $user = User::factory()->create();

        $this->from(route('register'))->post(route('register'), [
            'email' => $user->email,
            'password' => 'example-password',
            'password_confirmation' => 'different-password',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'password'])
            ->assertSessionHasInput('email', $user->email)
            ->assertSessionMissing('_old_input.password')
            ->assertSessionMissing('_old_input.password_confirmation');

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_ハッシュ化の上限を超えるパスワードでは登録できない(): void
    {
        $password = str_repeat('あ', 25);

        $this->from(route('register'))->post(route('register'), [
            'email' => 'memo@example.com',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect(route('register'))->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_正しい認証情報でログインするとメモ一覧へ進む(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('notes.index'));

        $this->assertAuthenticatedAs($user);
        $this->withoutVite()->get(route('notes.index'))->assertOk()->assertSee('ログアウト');
    }

    public function test_誤ったパスワードでログインするとエラーが表示される(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))->post(route('login'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'メールアドレスまたはパスワードが正しくありません。'])
            ->assertSessionHasInput('email', $user->email)
            ->assertSessionMissing('_old_input.password');

        $this->assertGuest();
    }

    public function test_ログアウトするとセッションが破棄されログイン画面へ戻る(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['test_value' => true])
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('test_value');

        $this->assertGuest();
        $this->get(route('notes.index'))->assertRedirect(route('login'));
    }
}
