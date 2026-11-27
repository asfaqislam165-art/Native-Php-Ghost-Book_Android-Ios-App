<?php

namespace Tests\Feature;

use Tests\TestCase;

class OfflineLibraryTest extends TestCase
{
    public function test_offline_library_page_is_available(): void
    {
        $response = $this->get(route('offline.library'));

        $response->assertOk();
        $response->assertSee('Offline Library');
    }
}
