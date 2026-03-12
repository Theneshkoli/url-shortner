<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\ShortUrl;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ShortUrlFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
        $this->artisan('migrate');
        // seed roles and grants
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndGrantsSeeder']);
    }

    protected function makeUserWithRole(string $roleName, $companyId = null)
    {
        $roleId = DB::table('roles')->where('name', $roleName)->value('id');
        if ($companyId) {
            $exists = DB::table('companies')->where('id', $companyId)->exists();
            if (! $exists) {
                DB::table('companies')->insert(['id' => $companyId, 'name' => 'Company '.$companyId, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        return User::factory()->create(['role_id' => $roleId, 'company_id' => $companyId]);
    }

    public function test_admin_cannot_create_short_url()
    {
        $admin = $this->makeUserWithRole('Admin', 1);

        $resp = $this->actingAs($admin)->postJson('/short-urls', ['original_url' => 'https://example.com']);

        $resp->assertStatus(403);
    }

    public function test_member_cannot_create_short_url()
    {
        $member = $this->makeUserWithRole('Member', 1);

        $resp = $this->actingAs($member)->postJson('/short-urls', ['original_url' => 'https://example.com']);

        $resp->assertStatus(403);
    }

    public function test_superadmin_cannot_create_short_url()
    {
        $super = $this->makeUserWithRole('SuperAdmin', null);

        $resp = $this->actingAs($super)->postJson('/short-urls', ['original_url' => 'https://example.com']);

        $resp->assertStatus(403);
    }

    public function test_admin_sees_only_short_urls_not_in_own_company()
    {
        $admin = $this->makeUserWithRole('Admin', 10);

        // create two urls: one in admin's company, one in other company
        ShortUrl::factory()->create(['company_id' => 10, 'created_by' => null]);
        ShortUrl::factory()->create(['company_id' => 20, 'created_by' => null]);

        $resp = $this->actingAs($admin)->getJson('/short-urls');

        $resp->assertStatus(200);
        $data = $resp->json('data');
        $this->assertCount(1, $data);
    }

    public function test_member_sees_only_short_urls_not_created_by_self()
    {
        $member = $this->makeUserWithRole('Member', 5);

        // create two urls: one by member, one by others
        ShortUrl::factory()->create(['created_by' => $member->id]);
        ShortUrl::factory()->create(['created_by' => null]);

        $resp = $this->actingAs($member)->getJson('/short-urls');

        $resp->assertStatus(200);
        $data = $resp->json('data');
        $this->assertCount(1, $data);
    }

    public function test_short_urls_not_publicly_resolvable_and_redirect_for_authenticated()
    {
        $user = $this->makeUserWithRole('Member', 1);

        $short = ShortUrl::factory()->create(['original_url' => 'https://laravel.test', 'code' => 'abc123']);

        // guest cannot resolve
        $this->get('/r/abc123')->assertStatus(302)->assertRedirect('/login');

        // authenticated can resolve and redirect to original
        $this->actingAs($user)->get('/r/abc123')->assertStatus(302)->assertRedirect('https://laravel.test');
    }
}
