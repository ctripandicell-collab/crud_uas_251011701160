<?php

namespace Tests\Feature;

use App\Models\Hewan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HewanAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_is_accessible_without_login(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Wahyudin');
        $response->assertSee('251011701160');
        $response->assertSee('Mimi');
    }

    public function test_hewan_routes_require_authentication(): void
    {
        $this->get('/hewan')->assertRedirect('/login');
        $this->get('/hewan/create')->assertRedirect('/login');
        $this->get('/hewan/export-pdf')->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_logout(): void
    {
        $this->seed();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/hewan');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_validation_rejects_empty_and_invalid_hewan_input(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/hewan', [
            'nama_hewan' => '',
            'jenis' => 'Dinosaurus',
            'usia' => -1,
            'pemilik' => '',
            'ras_spesies' => '',
        ]);

        $response->assertSessionHasErrors(['gambar', 'nama_hewan', 'jenis', 'usia', 'pemilik', 'ras_spesies']);
    }

    public function test_authenticated_user_can_perform_full_crud_and_export_pdf(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Create
        $file = UploadedFile::fake()->image('kucing.jpg', 300, 300);
        $createRes = $this->actingAs($user)->post('/hewan', [
            'gambar' => $file,
            'nama_hewan' => 'Oyen',
            'jenis' => 'Kucing',
            'usia' => 2,
            'pemilik' => 'Wahyudin',
            'ras_spesies' => 'Domestik',
        ]);
        $createRes->assertRedirect('/hewan');

        $hewan = Hewan::where('nama_hewan', 'Oyen')->firstOrFail();
        Storage::disk('public')->assertExists($hewan->gambar);

        // Read (index & show)
        $this->actingAs($user)->get('/hewan')->assertStatus(200)->assertSee('Oyen');
        $this->actingAs($user)->get("/hewan/{$hewan->id_hewan}")->assertStatus(200)->assertSee('Domestik');

        // Update
        $updateRes = $this->actingAs($user)->put("/hewan/{$hewan->id_hewan}", [
            'nama_hewan' => 'Oyen Junior',
            'jenis' => 'Kucing',
            'usia' => 3,
            'pemilik' => 'Wahyudin',
            'ras_spesies' => 'Persia Mix',
        ]);
        $updateRes->assertRedirect('/hewan');
        $this->assertDatabaseHas('hewan', [
            'id_hewan' => $hewan->id_hewan,
            'nama_hewan' => 'Oyen Junior',
            'usia' => 3,
        ]);

        // Export PDF
        $pdfRes = $this->actingAs($user)->get('/hewan/export-pdf');
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));

        // Delete
        $oldImage = $hewan->gambar;
        $deleteRes = $this->actingAs($user)->delete("/hewan/{$hewan->id_hewan}");
        $deleteRes->assertRedirect('/hewan');
        $this->assertDatabaseMissing('hewan', ['id_hewan' => $hewan->id_hewan]);
        Storage::disk('public')->assertMissing($oldImage);
    }
}
