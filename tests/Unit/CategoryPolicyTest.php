<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\User;
use App\Policies\CategoryPolicy;
use PHPUnit\Framework\TestCase;

class CategoryPolicyTest extends TestCase
{
    public function test_持ち主はカテゴリーを改名と削除できる(): void
    {
        $user = new User;
        $user->id = 1;
        $category = new Category;
        $category->user_id = 1;
        $policy = new CategoryPolicy;

        $this->assertTrue($policy->update($user, $category)->allowed());
        $this->assertTrue($policy->delete($user, $category)->allowed());
    }

    public function test_別のユーザーによる改名と削除は404で拒否される(): void
    {
        $user = new User;
        $user->id = 2;
        $category = new Category;
        $category->user_id = 1;
        $policy = new CategoryPolicy;

        $update = $policy->update($user, $category);
        $delete = $policy->delete($user, $category);

        $this->assertTrue($update->denied());
        $this->assertSame(404, $update->status());
        $this->assertTrue($delete->denied());
        $this->assertSame(404, $delete->status());
    }
}
