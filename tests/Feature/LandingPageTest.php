<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    /**
     * Test that the frontsite landing page renders successfully.
     */
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SIL-PPD');
        $response->assertSee('Politeknik Pariwisata Lombok');
        $response->assertSee('8 Tahapan Alur Layanan');
        $response->assertSee('Lacak Status Berkas');
    }

    /**
     * Test tracking API with sample keyword.
     */
    public function test_tracking_api_returns_demo_data(): void
    {
        $response = $this->postJson('/api/track', [
            'keyword' => 'DEMO',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'type' => 'demo',
        ]);
        $response->assertJsonStructure([
            'success',
            'type',
            'data' => [
                'tracking_code',
                'title',
                'category',
                'current_phase',
                'timeline',
            ],
        ]);
    }

    /**
     * Test tracking API with empty keyword returns validation error.
     */
    public function test_tracking_api_validates_empty_keyword(): void
    {
        $response = $this->postJson('/api/track', [
            'keyword' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
    }
}
