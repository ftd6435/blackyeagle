<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guest_is_redirected_from_home_page_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_chat_page(): void
    {
        $response = $this->get('/chat');

        $response->assertRedirect('/login');
    }
}
