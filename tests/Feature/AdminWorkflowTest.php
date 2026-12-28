<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_redirect_guests_to_login_and_show_the_login_form(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Masuk ke dashboard');
    }

    public function test_valid_admin_credentials_open_the_dashboard_and_logout_clears_the_session(): void
    {
        $admin = User::factory()->create(['email' => 'owner@example.com', 'password' => 'correct-horse-battery-staple']);

        $this->post('/login', [
            'email' => 'owner@example.com',
            'password' => 'correct-horse-battery-staple',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Ringkasan');
        $this->post('/admin/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_create_edit_publish_and_delete_a_project(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post('/admin/projects', [
            'title' => 'Aplikasi Layanan',
            'summary' => 'Portal pelayanan warga.',
            'description' => 'Membangun alur pengajuan layanan dari awal sampai selesai.',
            'tech_stack' => 'Laravel, Bootstrap, Laravel',
            'sort_order' => 3,
            'is_featured' => '1',
            'is_published' => '1',
        ])->assertRedirect('/admin/projects');

        $project = Project::query()->where('slug', 'aplikasi-layanan')->firstOrFail();
        $this->assertSame(['Laravel', 'Bootstrap'], $project->tech_stack);
        $this->assertTrue($project->is_published);
        $this->get('/proyek/aplikasi-layanan')->assertOk()->assertSee('Aplikasi Layanan');

        $this->put('/admin/projects/'.$project->id, [
            'title' => 'Portal Layanan',
            'summary' => 'Portal warga versi terbaru.',
            'description' => 'Pembaruan implementasi layanan warga.',
            'tech_stack' => 'Laravel',
            'sort_order' => 1,
            'is_featured' => '0',
            'is_published' => '0',
        ])->assertRedirect('/admin/projects');

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Portal Layanan',
            'slug' => 'portal-layanan',
            'is_published' => false,
        ]);
        $this->get('/proyek/portal-layanan')->assertNotFound();

        $this->delete('/admin/projects/'.$project->id)->assertRedirect('/admin/projects');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_admin_can_manage_visible_experience_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/experiences', [
            'role' => 'Backend Developer',
            'organization' => 'Studio Digital',
            'started_on' => '2024-01-01',
            'ended_on' => '',
            'description' => 'Membangun aplikasi Laravel.',
            'sort_order' => 1,
            'is_visible' => '1',
        ])->assertRedirect('/admin/experiences');

        $experience = Experience::query()->firstOrFail();
        $this->get('/')->assertOk()->assertSee('Studio Digital');

        $this->put('/admin/experiences/'.$experience->id, [
            'role' => 'Senior Backend Developer',
            'organization' => 'Studio Digital',
            'started_on' => '2024-01-01',
            'ended_on' => '',
            'description' => 'Memimpin pengembangan backend.',
            'sort_order' => 1,
            'is_visible' => '0',
        ])->assertRedirect('/admin/experiences');

        $this->assertDatabaseHas('experiences', ['id' => $experience->id, 'is_visible' => false]);
        $this->get('/')->assertDontSee('Studio Digital');
        $this->delete('/admin/experiences/'.$experience->id)->assertRedirect('/admin/experiences');
        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
    }

    public function test_admin_can_update_profile_and_contact_messages_are_read_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/admin/profil', [
            'full_name' => 'Dewi Developer',
            'professional_title' => 'Laravel Developer',
            'tagline' => 'Membuat solusi yang bermanfaat.',
            'about' => 'Pengembang aplikasi web yang fokus pada kebutuhan pengguna.',
            'email' => 'dewi@example.com',
            'whatsapp_number' => '6281234567890',
            'location' => 'Denpasar',
        ])->assertRedirect('/admin/profil');

        $this->assertDatabaseHas('profile_settings', [
            'full_name' => 'Dewi Developer',
            'whatsapp_number' => '6281234567890',
        ]);

        $this->put('/admin/profil', [
            'full_name' => 'Dewi Developer',
            'professional_title' => 'Laravel Developer',
            'tagline' => 'Membuat solusi yang bermanfaat.',
            'about' => '<p>Saya <strong>mengembangkan aplikasi</strong>.</p><script>alert(1)</script><img src=x onerror=alert(1)>',
        ])->assertRedirect('/admin/profil');

        $this->assertDatabaseHas('profile_settings', [
            'full_name' => 'Dewi Developer',
            'about' => '<p>Saya <strong>mengembangkan aplikasi</strong>.</p>',
        ]);
        $this->get('/')->assertOk()->assertSee('Dewi Developer')->assertSee('wa.me/6281234567890')->assertSee('<p>Saya <strong>mengembangkan aplikasi</strong>.</p>', false);

        $this->put('/admin/profil', [
            'full_name' => 'Dewi Developer',
            'professional_title' => 'Laravel Developer',
            'about' => '<p onclick="alert(2)" style="color:red">Format aman</p><script>alert(1)</script>',
        ])->assertRedirect('/admin/profil');

        $this->assertDatabaseHas('profile_settings', [
            'full_name' => 'Dewi Developer',
            'about' => '<p>Format aman</p>',
        ]);

        $this->put('/admin/profil', [
            'full_name' => 'Dewi Developer',
            'professional_title' => 'Laravel Developer',
            'about' => 'Baris pertama'."\n".'Baris kedua',
        ])->assertRedirect('/admin/profil');

        $this->get('/')->assertOk()->assertSee('<p>Baris pertama<br>', false)->assertSee('Baris kedua</p>', false);

        $message = ContactMessage::create([
            'name' => 'Rina',
            'email' => 'rina@example.com',
            'subject' => 'Kerja sama',
            'message' => 'Mari berdiskusi mengenai peluang kerja sama.',
        ]);

        $this->get('/admin/pesan/'.$message->id)->assertOk()->assertSee('Mari berdiskusi');
        $this->assertNotNull($message->fresh()->read_at);
        $this->delete('/admin/pesan/'.$message->id)->assertRedirect('/admin/pesan');
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_admin_pages_render_their_real_content_for_an_authenticated_user(): void
    {
        $admin = User::factory()->create();
        $project = Project::create([
            'title' => 'Proyek Tes',
            'slug' => 'proyek-tes',
            'summary' => 'Ringkasan proyek.',
            'description' => 'Detail proyek untuk pemeriksaan tampilan.',
            'tech_stack' => ['Laravel'],
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => 1,
        ]);
        $experience = Experience::create([
            'role' => 'Developer',
            'organization' => 'Organisasi Tes',
            'started_on' => '2024-01-01',
            'description' => 'Pengalaman untuk pemeriksaan tampilan.',
            'sort_order' => 1,
            'is_visible' => true,
        ]);
        ContactMessage::create([
            'name' => 'Pengunjung Tes',
            'email' => 'visitor@example.com',
            'subject' => 'Pesan Tes',
            'message' => 'Konten pesan untuk pemeriksaan halaman admin.',
        ]);

        $this->actingAs($admin);
        $baselineOutputBufferLevel = ob_get_level();
        $assertPage = function (string $path, string $content) use ($baselineOutputBufferLevel): void {
            $this->get($path)->assertOk()->assertSee($content);
            $this->assertSame($baselineOutputBufferLevel, ob_get_level(), "Output buffer leaked while rendering {$path}");
        };

        $assertPage('/admin', 'Proyek terbaru');
        $this->get('/admin')
            ->assertSee('admin-topbar-actions')
            ->assertSee('admin-date')
            ->assertSee('admin-sidebar')
            ->assertSee('Proyek terbaru');
        $assertPage('/admin/projects', 'Proyek Tes');
        $assertPage('/admin/projects/create', 'Tambah proyek');
        $assertPage('/admin/projects/'.$project->id.'/edit', 'Proyek Tes');
        $assertPage('/admin/experiences', 'Organisasi Tes');
        $assertPage('/admin/experiences/create', 'Tambah pengalaman');
        $assertPage('/admin/experiences/'.$experience->id.'/edit', 'Organisasi Tes');
        $assertPage('/admin/profil', 'Profil & CV');
        $this->get('/admin/profil')->assertSee('about-editor')->assertSee('formatBlock')->assertSee('Tentang Saya');
        $assertPage('/admin/pesan', 'Pengunjung Tes');
    }

    public function test_admin_content_routes_are_protected_without_authentication(): void
    {
        foreach (['/admin/projects', '/admin/experiences', '/admin/profil', '/admin/pesan'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }
}
