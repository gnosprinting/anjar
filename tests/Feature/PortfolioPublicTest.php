<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Support\AboutHtml;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_profile_published_projects_and_visible_experience(): void
    {
        ProfileSetting::create([
            'full_name' => 'Dewi Developer',
            'professional_title' => 'Laravel Developer',
            'tagline' => 'Membangun produk digital.',
            'location' => 'Banjarbaru',
            'avatar_path' => 'profiles/dewi.png',
            'whatsapp_number' => '082211334545',
        ]);

        Project::create([
            'title' => 'Sistem Publik',
            'slug' => 'sistem-publik',
            'summary' => 'Aplikasi layanan warga.',
            'description' => 'Rincian proyek yang sudah terbit.',
            'tech_stack' => ['Laravel', 'Bootstrap'],
            'is_published' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        Project::create([
            'title' => 'Konsep Rahasia',
            'slug' => 'konsep-rahasia',
            'summary' => 'Jangan tampilkan.',
            'description' => 'Draft privat.',
            'tech_stack' => [],
            'is_published' => false,
            'is_featured' => false,
            'sort_order' => 2,
        ]);

        Experience::create([
            'role' => 'Web Developer',
            'organization' => 'Studio Digital',
            'started_on' => '2024-01-01',
            'description' => 'Membangun aplikasi web.',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Dewi Developer')
            ->assertSee('About Me')
            ->assertSee('WhatsApp')
            ->assertSee('https://wa.me/6282211334545')
            ->assertSee('location-pin')
            ->assertSee('portrait-frame', false)
            ->assertDontSee('Dashboard')
            ->assertDontSee('John Doe')
            ->assertSee('Sistem Publik')
            ->assertDontSee('Konsep Rahasia')
            ->assertSee('Studio Digital');
    }

    public function test_project_detail_is_only_available_for_published_projects(): void
    {
        $project = Project::create([
            'title' => 'Proyek Terbit',
            'slug' => 'proyek-terbit',
            'summary' => 'Ringkasan.',
            'description' => 'Cerita detail proyek.',
            'tech_stack' => ['PHP'],
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => 1,
        ]);

        $this->get('/proyek/'.$project->slug)->assertOk()->assertSee('Cerita detail proyek.');
        $this->get('/proyek/belum-ada')->assertNotFound();
    }

    public function test_contact_form_stores_a_valid_message_and_redirects_with_confirmation(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Rina Pengunjung',
            'email' => 'rina@example.com',
            'subject' => 'Kolaborasi',
            'message' => 'Saya ingin membahas sebuah proyek bersama.',
        ]);

        $response->assertRedirect('/#kontak')->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Rina Pengunjung',
            'email' => 'rina@example.com',
            'subject' => 'Kolaborasi',
        ]);
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_contact_form_rejects_invalid_email_and_short_message(): void
    {
        $this->from('/')->post('/kontak', [
            'name' => 'Rina',
            'email' => 'bukan-email',
            'message' => 'Pendek',
        ])->assertRedirect('/#kontak')->assertSessionHasErrors(['email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_about_section_renders_inline_markdown_bold_safely(): void
    {
        ProfileSetting::create([
            'full_name' => 'Anjar',
            'professional_title' => 'Digital Product Manager',
            'about' => 'Saya adalah **Digital Product Manager** & <script>alert(1)</script> pembelajar.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('<strong>Digital Product Manager</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $fallback = AboutHtml::sanitizeWithoutDom('<p onclick="alert(1)">Saya <strong>COO</strong>.</p><script>alert(2)</script><img src=x onerror=alert(3)>');
        $this->assertSame('<p>Saya <strong>COO</strong>.</p>', $fallback);
    }
}
