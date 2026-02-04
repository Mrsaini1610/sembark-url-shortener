<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ShortUrlTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_admin_cannot_create_url() {
    $this->actingAs(User::factory()->create())
         ->post('/short-url',['url'=>'https://google.com'])
         ->assertStatus(403);
}
public function test_member_cannot_create_short_url()
{
    $member = User::factory()->create();
    $member->roles()->attach(Role::where('name', 'Member')->first());

    $this->actingAs($member)
        ->post('/short-urls', [
            'url' => 'https://google.com'
        ])
        ->assertStatus(403);
}
public function test_superadmin_cannot_create_short_url()
{
    $superAdmin = User::factory()->create();
    $superAdmin->roles()->attach(Role::where('name', 'SuperAdmin')->first());

    $this->actingAs($superAdmin)
        ->post('/short-urls', [
            'url' => 'https://google.com'
        ])
        ->assertStatus(403);
}
public function test_admin_can_only_see_other_company_urls()
{
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $admin = User::factory()->create(['company_id' => $companyA->id]);
    $admin->roles()->attach(Role::where('name', 'Admin')->first());

    ShortUrl::factory()->create(['company_id' => $companyB->id]);
    ShortUrl::factory()->create(['company_id' => $companyA->id]);

    $this->actingAs($admin)
        ->get('/short-urls')
        ->assertJsonCount(1);
}
public function test_member_can_only_see_other_users_urls()
{
    $member = User::factory()->create();
    $member->roles()->attach(Role::where('name', 'Member')->first());

    ShortUrl::factory()->create(['user_id' => $member->id]);
    ShortUrl::factory()->create(); // other user

    $this->actingAs($member)
        ->get('/short-urls')
        ->assertJsonCount(1);
}
public function test_short_url_is_not_publicly_accessible()
{
    $response = $this->get('/abc123');
    $response->assertStatus(404);
}


}