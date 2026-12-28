<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillsCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_visible_skills_grouped_by_visible_category_in_order(): void
    {
        $frontend = SkillCategory::create([
            'name' => 'Frontend',
            'sort_order' => 1,
            'is_visible' => true,
        ]);
        $backend = SkillCategory::create([
            'name' => 'Backend',
            'sort_order' => 2,
            'is_visible' => true,
        ]);
        $hiddenCategory = SkillCategory::create([
            'name' => 'Rahasia',
            'sort_order' => 3,
            'is_visible' => false,
        ]);

        Skill::create([
            'skill_category_id' => $frontend->id,
            'name' => 'CSS',
            'proficiency' => 80,
            'sort_order' => 2,
            'is_visible' => true,
        ]);
        Skill::create([
            'skill_category_id' => $frontend->id,
            'name' => 'JavaScript',
            'proficiency' => 90,
            'sort_order' => 1,
            'is_visible' => true,
        ]);
        Skill::create([
            'skill_category_id' => $backend->id,
            'name' => 'Laravel',
            'proficiency' => 85,
            'sort_order' => 1,
            'is_visible' => true,
        ]);
        Skill::create([
            'skill_category_id' => $hiddenCategory->id,
            'name' => 'Hidden Skill',
            'proficiency' => 99,
            'sort_order' => 1,
            'is_visible' => true,
        ]);
        Skill::create([
            'skill_category_id' => $frontend->id,
            'name' => 'Draft Skill',
            'proficiency' => 50,
            'sort_order' => 3,
            'is_visible' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Skills')
            ->assertSee('href="'.route('home').'#keahlian"', false)
            ->assertSee('Frontend')
            ->assertSee('JavaScript')
            ->assertSee('CSS')
            ->assertSee('Backend')
            ->assertSee('Laravel')
            ->assertDontSee('Rahasia')
            ->assertDontSee('Hidden Skill')
            ->assertDontSee('Draft Skill')
            ->assertSeeInOrder(['JavaScript', 'CSS', 'Backend', 'Laravel']);
    }

    public function test_guest_cannot_access_skill_or_skill_category_management(): void
    {
        $this->get('/admin/skills')->assertRedirect('/login');
        $this->get('/admin/kategori-keahlian')->assertRedirect('/login');
    }

    public function test_admin_can_create_update_and_delete_skill_categories_without_deleting_skills(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/kategori-keahlian', [
            'name' => 'Bahasa Pemrograman',
            'sort_order' => 1,
            'is_visible' => '1',
        ])->assertRedirect('/admin/kategori-keahlian');

        $category = SkillCategory::query()->firstOrFail();
        $this->assertTrue($category->is_visible);
        $this->get('/admin/kategori-keahlian')->assertOk()->assertSee('Bahasa Pemrograman');
        $this->get('/admin/kategori-keahlian/create')->assertOk()->assertSee('Tambah kategori keahlian');

        $skill = Skill::create([
            'skill_category_id' => $category->id,
            'name' => 'PHP',
            'proficiency' => 90,
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        $this->put('/admin/kategori-keahlian/'.$category->id, [
            'name' => 'Programming',
            'sort_order' => 2,
            'is_visible' => '0',
        ])->assertRedirect('/admin/kategori-keahlian');

        $this->assertDatabaseHas('skill_categories', [
            'id' => $category->id,
            'name' => 'Programming',
            'is_visible' => false,
        ]);
        $this->get('/admin/kategori-keahlian/'.$category->id.'/edit')->assertOk()->assertSee('Programming');

        $this->delete('/admin/kategori-keahlian/'.$category->id)
            ->assertRedirect('/admin/kategori-keahlian');

        $this->assertDatabaseMissing('skill_categories', ['id' => $category->id]);
        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'skill_category_id' => null]);
    }

    public function test_admin_can_create_update_hide_and_delete_skills(): void
    {
        $this->actingAs(User::factory()->create());
        $category = SkillCategory::create([
            'name' => 'Tools',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        $this->get('/admin/skills')->assertOk()->assertSee('Keahlian');
        $this->get('/admin/skills/create')->assertOk()->assertSee('Tambah keahlian');

        $this->post('/admin/skills', [
            'skill_category_id' => $category->id,
            'name' => 'Docker',
            'proficiency' => 75,
            'sort_order' => 1,
            'is_visible' => '1',
        ])->assertRedirect('/admin/skills');

        $skill = Skill::query()->where('name', 'Docker')->firstOrFail();
        $this->assertSame(75, $skill->proficiency);
        $this->get('/')->assertOk()->assertSee('Docker');

        $this->put('/admin/skills/'.$skill->id, [
            'skill_category_id' => $category->id,
            'name' => 'Docker Compose',
            'proficiency' => 80,
            'sort_order' => 2,
            'is_visible' => '0',
        ])->assertRedirect('/admin/skills');

        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'name' => 'Docker Compose',
            'proficiency' => 80,
            'is_visible' => false,
        ]);
        $this->get('/')->assertDontSee('Docker Compose');
        $this->get('/admin/skills/'.$skill->id.'/edit')->assertOk()->assertSee('Docker Compose');

        $this->delete('/admin/skills/'.$skill->id)->assertRedirect('/admin/skills');
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_skill_validation_rejects_an_invalid_proficiency_and_unknown_category(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from('/admin/skills/create')->post('/admin/skills', [
            'skill_category_id' => 999,
            'name' => 'Laravel',
            'proficiency' => 101,
            'sort_order' => 0,
            'is_visible' => '1',
        ])->assertSessionHasErrors(['skill_category_id', 'proficiency']);

        $this->assertDatabaseCount('skills', 0);
    }
}
