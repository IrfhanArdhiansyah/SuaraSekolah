<?php

namespace Tests\Feature;

use Tests\TestCase;

class AspirasiDetailTest extends TestCase
{
    public function test_aspirasi_list_no_longer_links_to_detail_pages(): void
    {
        $this->get('/aspirasi-saya')
            ->assertOk()
            ->assertDontSee('/aspirasi-saya/lampu-sering-mati', false)
            ->assertSee('Jaringan sering lag');
    }

    public function test_aspirasi_detail_redirects_back_to_list(): void
    {
        $this->get('/aspirasi-saya/lampu-sering-mati')
            ->assertRedirect('/aspirasi-saya');
    }

    public function test_unknown_aspirasi_detail_also_redirects_to_list(): void
    {
        $this->get('/aspirasi-saya/not-found')->assertRedirect('/aspirasi-saya');
    }
}
