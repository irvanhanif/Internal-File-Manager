<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $viewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->viewer = User::create([
            'name' => 'Viewer User',
            'email' => 'viewer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);
    }

    public function test_admin_can_list_users()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/users');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email', 'role']
                ],
                'links',
                'meta'
            ]);
    }

    public function test_viewer_cannot_list_users()
    {
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/users');

        $response->assertStatus(403);
    }

    public function test_admin_can_show_user()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/users/{$this->viewer->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $this->viewer->id,
                    'name' => 'Viewer User',
                    'email' => 'viewer@example.com',
                    'role' => 'viewer',
                ]
            ]);
    }

    public function test_viewer_cannot_show_user()
    {
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/users/{$this->admin->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_update_user_fields_and_role()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/users/{$this->viewer->id}", [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'admin',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Updated Name',
                    'email' => 'updated@example.com',
                    'role' => 'admin',
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $this->viewer->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_viewer_cannot_update_user()
    {
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/users/{$this->admin->id}", [
            'role' => 'viewer',
        ]);

        $response->assertStatus(403);
    }

    public function test_update_validation_errors()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/users/{$this->viewer->id}", [
            'email' => 'admin@example.com', // Duplicate email
            'role' => 'superadmin', // Invalid role
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'role']);
    }
}
