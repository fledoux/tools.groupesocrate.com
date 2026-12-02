<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupMembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_account_gets_the_user_group(): void
    {
        $user = User::factory()->create(['google_subject' => 'google-test-subject']);

        $this->assertTrue($user->belongsToGroup('utilisateur'));
        $this->assertFalse($user->belongsToGroup('admin'));
    }

    public function test_server_command_adds_a_group_and_preserves_existing_memberships(): void
    {
        $user = User::factory()->create(['google_subject' => 'google-test-subject']);
        $group = Group::factory()->create();

        $this->artisan('groupes:attribuer', ['email' => $user->email, 'groupe' => 'admin'])->assertSuccessful();
        $this->artisan('groupes:attribuer', ['email' => $user->email, 'groupe' => 'admin'])->assertSuccessful();
        $this->artisan('groupes:attribuer', ['email' => $user->email, 'groupe' => $group->slug])->assertSuccessful();

        $this->assertEqualsCanonicalizing(['utilisateur', 'admin', $group->slug], $user->groups()->pluck('groups.slug')->all());
    }

    public function test_server_command_rejects_an_account_without_a_google_identity(): void
    {
        $user = User::factory()->create();

        $this->artisan('groupes:attribuer', ['email' => $user->email, 'groupe' => 'admin'])->assertFailed();

        $this->assertFalse($user->belongsToGroup('admin'));
    }
}
