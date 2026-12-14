<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_card_page_displays_the_submitted_details(): void
    {
        $response = $this->get(route('card.show', [
            'to' => 'Maya',
            'from' => 'Nina',
            'wish' => 'Have a wonderful day',
        ]));

        $response->assertOk();
        $response->assertSee('การ์ดถึง Maya');
        $response->assertSee('จาก Nina');
        $response->assertSee('Have a wonderful day');
    }
}
