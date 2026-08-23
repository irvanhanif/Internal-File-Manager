<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DepartmentTest extends TestCase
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

    public function test_admin_can_create_department()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/departments', [
            'name' => 'Engineering',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Engineering',
                ]
            ]);

        $this->assertDatabaseHas('departments', [
            'name' => 'Engineering',
        ]);
    }

    public function test_viewer_cannot_create_department()
    {
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/departments', [
            'name' => 'Engineering',
        ]);

        $response->assertStatus(403)
            ->assertJson(['message' => 'This action is unauthorized.']);
    }

    public function test_admin_can_update_department()
    {
        $department = Department::create(['name' => 'Old Name']);
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/departments/{$department->id}", [
            'name' => 'New Name',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'New Name',
                ]
            ]);

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'New Name',
        ]);
    }

    public function test_viewer_cannot_update_department()
    {
        $department = Department::create(['name' => 'Old Name']);
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/departments/{$department->id}", [
            'name' => 'New Name',
        ]);

        $response->assertStatus(403)
            ->assertJson(['message' => 'This action is unauthorized.']);
    }

    public function test_admin_can_delete_department()
    {
        $department = Department::create(['name' => 'Delete Me']);
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/departments/{$department->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_viewer_cannot_delete_department()
    {
        $department = Department::create(['name' => 'Delete Me']);
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/departments/{$department->id}");

        $response->assertStatus(403)
            ->assertJson(['message' => 'This action is unauthorized.']);
    }

    public function test_both_admin_and_viewer_can_list_departments()
    {
        Department::create(['name' => 'Finance']);
        Department::create(['name' => 'HR']);

        $adminToken = $this->admin->createToken('admin-token')->plainTextToken;
        $viewerToken = $this->viewer->createToken('viewer-token')->plainTextToken;

        $adminResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $adminToken,
        ])->getJson('/api/departments');

        $adminResponse->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $viewerResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $viewerToken,
        ])->getJson('/api/departments');

        $viewerResponse->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_both_admin_and_viewer_can_show_department()
    {
        $department = Department::create(['name' => 'Finance']);

        $adminToken = $this->admin->createToken('admin-token')->plainTextToken;
        $viewerToken = $this->viewer->createToken('viewer-token')->plainTextToken;

        $adminResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $adminToken,
        ])->getJson("/api/departments/{$department->id}");

        $adminResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Finance'
                ]
            ]);

        $viewerResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $viewerToken,
        ])->getJson("/api/departments/{$department->id}");

        $viewerResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Finance'
                ]
            ]);
    }
}
