<?php

namespace Tests\Feature;

use Tests\TestCase;

class PengaduanRedirectTest extends TestCase
{
    public function test_pengaduan_redirects_to_external_lapor_portal(): void
    {
        $response = $this->get('/pengaduan');

        $response->assertRedirect('https://lapor.konawekab.go.id/lapor?kategori_id=10');
    }

    public function test_local_cek_pengaduan_page_is_hidden(): void
    {
        $response = $this->get('/cek-pengaduan');

        $response->assertNotFound();
    }
}
