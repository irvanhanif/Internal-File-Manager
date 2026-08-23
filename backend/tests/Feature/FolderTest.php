<?php

namespace Tests\Feature;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FolderTest extends TestCase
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

    public function test_admin_can_create_root_folder()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/folders', [
            'name' => 'Finance',
            'parent_id' => null,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => 'Finance',
                    'parent_id' => null,
                    'created_by' => $this->admin->id,
                ]
            ]);

        $this->assertDatabaseHas('folders', [
            'name' => 'Finance',
            'parent_id' => null,
        ]);
    }

    public function test_admin_can_create_nested_folder()
    {
        $parent = Folder::create([
            'name' => 'Finance',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/folders', [
            'name' => '2026',
            'parent_id' => $parent->id,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'name' => '2026',
                    'parent_id' => $parent->id,
                ]
            ]);

        $this->assertDatabaseHas('folders', [
            'name' => '2026',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_viewer_cannot_create_folder()
    {
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/folders', [
            'name' => 'Finance',
            'parent_id' => null,
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_folder()
    {
        $folder = Folder::create([
            'name' => 'Finance',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/folders/{$folder->id}", [
            'name' => 'Finance Dept',
            'parent_id' => null,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Finance Dept',
                ]
            ]);

        $this->assertDatabaseHas('folders', [
            'id' => $folder->id,
            'name' => 'Finance Dept',
        ]);
    }

    public function test_prevent_self_parenting_circular_reference()
    {
        $folder = Folder::create([
            'name' => 'Finance',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/folders/{$folder->id}", [
            'name' => 'Finance',
            'parent_id' => $folder->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);
    }

    public function test_prevent_descendant_circular_reference()
    {
        $folderA = Folder::create([
            'name' => 'Folder A',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $folderB = Folder::create([
            'name' => 'Folder B',
            'parent_id' => $folderA->id,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/folders/{$folderA->id}", [
            'name' => 'Folder A',
            'parent_id' => $folderB->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);
    }

    public function test_admin_can_delete_empty_folder()
    {
        $folder = Folder::create([
            'name' => 'Empty Folder',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/folders/{$folder->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('folders', ['id' => $folder->id]);
    }

    public function test_admin_cannot_delete_folder_with_children()
    {
        $parent = Folder::create([
            'name' => 'Parent Folder',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        Folder::create([
            'name' => 'Child Folder',
            'parent_id' => $parent->id,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/folders/{$parent->id}");

        $response->assertStatus(400)
            ->assertJson([
                'message' => 'Folder cannot be deleted because it still contains files or child folders.'
            ]);
    }

    public function test_both_admin_and_viewer_can_list_root_folders()
    {
        Folder::create([
            'name' => 'Folder A',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $adminToken = $this->admin->createToken('admin-token')->plainTextToken;
        $viewerToken = $this->viewer->createToken('viewer-token')->plainTextToken;

        $adminResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $adminToken,
        ])->getJson('/api/folders');

        $adminResponse->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $viewerResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $viewerToken,
        ])->getJson('/api/folders');

        $viewerResponse->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_both_admin_and_viewer_can_show_folder()
    {
        $folder = Folder::create([
            'name' => 'Folder A',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        $adminToken = $this->admin->createToken('admin-token')->plainTextToken;
        $viewerToken = $this->viewer->createToken('viewer-token')->plainTextToken;

        $adminResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $adminToken,
        ])->getJson("/api/folders/{$folder->id}");

        $adminResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Folder A'
                ]
            ]);

        $viewerResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $viewerToken,
        ])->getJson("/api/folders/{$folder->id}");

        $viewerResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'Folder A'
                ]
            ]);
    }

    public function test_can_list_all_folders_when_all_param_is_true()
    {
        $parent = Folder::create([
            'name' => 'Folder A',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);

        Folder::create([
            'name' => 'Folder B',
            'parent_id' => $parent->id,
            'created_by' => $this->admin->id,
        ]);

        $token = $this->admin->createToken('admin-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/folders?all=true');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }
}
