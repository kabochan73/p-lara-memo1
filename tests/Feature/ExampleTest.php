<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_トップページからメモ一覧へ進む(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('notes.index'));
    }
}
