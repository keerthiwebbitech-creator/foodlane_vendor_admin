<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminRoutesTest extends TestCase
{
    public function test_landing_and_admin_pages_return_ok(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/orders')->assertStatus(200);
        $this->get('/admin/menu')->assertStatus(200);
    }
}
