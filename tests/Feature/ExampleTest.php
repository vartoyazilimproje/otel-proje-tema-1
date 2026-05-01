<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_successful_responses(): void
    {
        $this->seed();

        $home = $this->get('/');
        $rooms = $this->get('/odalar');
        $detail = $this->get('/odalar/zirve-suit');
        $about = $this->get('/hakkimizda-iletisim');

        $home->assertOk()->assertSee('Konforun Yeni Adresi');
        $rooms->assertOk()->assertSee('Süitler ve Odalar');
        $detail->assertOk()->assertSee('Zirve Süit');
        $about->assertOk()->assertSee('Hikayemiz');
    }
}
