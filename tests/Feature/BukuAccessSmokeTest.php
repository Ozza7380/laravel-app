<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuAccessSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function buku(): Buku
    {
        return Buku::create([
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'url' => 'https://example.com/buku',
        ]);
    }

    public function test_guest_can_view_list_and_detail_but_not_manage(): void
    {
        $buku = $this->buku();

        $this->get('/buku')->assertOk();
        $this->get(route('buku.show', $buku->id))->assertOk();
        $this->get(route('buku.create'))->assertRedirect(route('login'));
        $this->get(route('buku.edit', $buku->id))->assertRedirect(route('login'));
        $this->post('/buku', [])->assertRedirect(route('login'));
        $this->put(route('buku.update', $buku->id), [])->assertRedirect(route('login'));
        $this->delete(route('buku.destroy', $buku->id))->assertRedirect(route('login'));
    }

    public function test_non_admin_user_cannot_manage_buku(): void
    {
        $user = User::factory()->create(['role' => 'user', 'email' => 'user@example.com']);
        $buku = $this->buku();

        $this->actingAs($user)->get('/buku')->assertOk();
        $this->actingAs($user)->get(route('buku.show', $buku->id))->assertOk();
        $this->actingAs($user)->get(route('buku.create'))->assertForbidden();
        $this->actingAs($user)->get(route('buku.edit', $buku->id))->assertForbidden();
        $this->actingAs($user)->post('/buku', [])->assertForbidden();
        $this->actingAs($user)->put(route('buku.update', $buku->id), [])->assertForbidden();
        $this->actingAs($user)->delete(route('buku.destroy', $buku->id))->assertForbidden();
    }

    public function test_admin_can_access_manage_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);
        $buku = $this->buku();

        $this->actingAs($admin)->get(route('buku.create'))->assertOk();
        $this->actingAs($admin)->get(route('buku.edit', $buku->id))->assertOk();
    }
}
