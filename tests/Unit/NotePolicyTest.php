<?php

namespace Tests\Unit;

use App\Models\Note;
use App\Models\User;
use App\Policies\NotePolicy;
use PHPUnit\Framework\TestCase;

class NotePolicyTest extends TestCase
{
    public function test_持ち主はメモを編集と削除できる(): void
    {
        $user = new User;
        $user->id = 1;
        $note = new Note;
        $note->user_id = 1;
        $policy = new NotePolicy;

        $this->assertTrue($policy->update($user, $note)->allowed());
        $this->assertTrue($policy->delete($user, $note)->allowed());
    }

    public function test_別のユーザーによる編集と削除は404で拒否される(): void
    {
        $user = new User;
        $user->id = 2;
        $note = new Note;
        $note->user_id = 1;
        $policy = new NotePolicy;

        $update = $policy->update($user, $note);
        $delete = $policy->delete($user, $note);

        $this->assertTrue($update->denied());
        $this->assertSame(404, $update->status());
        $this->assertTrue($delete->denied());
        $this->assertSame(404, $delete->status());
    }
}
