<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Folder;
use App\Models\User;
use App\Models\File as FileModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $viewer;
    private Department $department;
    private Folder $folder;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();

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

        $this->department = Department::create(['name' => 'Finance']);
        
        $this->folder = Folder::create([
            'name' => 'Root Folder',
            'parent_id' => null,
            'created_by' => $this->admin->id,
        ]);
    }

    public function test_admin_can_upload_file()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;
        $fakeFile = UploadedFile::fake()->create('document.pdf', 500);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/files', [
            'title' => 'Monthly Report',
            'department_id' => $this->department->id,
            'folder_id' => $this->folder->id,
            'file' => $fakeFile,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'title',
                    'folder',
                    'department',
                    'uploaded_by',
                    'uploaded_at',
                ]
            ]);

        $fileRecord = FileModel::first();
        $this->assertNotNull($fileRecord);
        $this->assertEquals('document.pdf', $fileRecord->name);
        $this->assertEquals('Monthly Report', $fileRecord->title);

        Storage::assertExists($fileRecord->path);

        $expectedSubdir = 'files/' . date('Y') . '/' . date('m') . '/';
        $this->assertStringStartsWith($expectedSubdir, $fileRecord->path);
    }

    public function test_viewer_cannot_upload_file()
    {
        $token = $this->viewer->createToken('viewer-token')->plainTextToken;
        $fakeFile = UploadedFile::fake()->create('document.pdf', 500);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/files', [
            'title' => 'Monthly Report',
            'department_id' => $this->department->id,
            'folder_id' => $this->folder->id,
            'file' => $fakeFile,
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_file_metadata_only()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;
        $fakeFile = UploadedFile::fake()->create('document.pdf', 500);
        $path = $fakeFile->store('files');

        $file = FileModel::create([
            'title' => 'Old Title',
            'folder_id' => $this->folder->id,
            'department_id' => $this->department->id,
            'uploaded_by' => $this->admin->id,
            'name' => 'document.pdf',
            'path' => $path,
            'mime_type' => 'application/pdf',
            'size' => 500000,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/files/{$file->id}", [
            'title' => 'New Title',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('files', [
            'id' => $file->id,
            'title' => 'New Title',
            'path' => $path,
        ]);
    }

    public function test_admin_can_replace_file_securely()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;
        $fakeFileOld = UploadedFile::fake()->create('old.pdf', 500);
        $oldPath = $fakeFileOld->store('files');

        $file = FileModel::create([
            'title' => 'Report',
            'folder_id' => $this->folder->id,
            'department_id' => $this->department->id,
            'uploaded_by' => $this->admin->id,
            'name' => 'old.pdf',
            'path' => $oldPath,
            'mime_type' => 'application/pdf',
            'size' => 500000,
        ]);

        Storage::assertExists($oldPath);

        $fakeFileNew = UploadedFile::fake()->create('new.pdf', 800);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/api/files/{$file->id}", [
            'title' => 'Report Updated',
            'file' => $fakeFileNew,
        ]);

        $response->assertStatus(200);

        Storage::assertMissing($oldPath);

        $file->refresh();
        Storage::assertExists($file->path);
        $this->assertEquals('new.pdf', $file->name);
        $this->assertEquals(800 * 1024, $file->size);
    }

    public function test_admin_can_delete_file()
    {
        $token = $this->admin->createToken('admin-token')->plainTextToken;
        $fakeFile = UploadedFile::fake()->create('document.pdf', 500);
        $path = $fakeFile->store('files');

        $file = FileModel::create([
            'title' => 'Delete Me',
            'folder_id' => $this->folder->id,
            'department_id' => $this->department->id,
            'uploaded_by' => $this->admin->id,
            'name' => 'document.pdf',
            'path' => $path,
            'mime_type' => 'application/pdf',
            'size' => 500000,
        ]);

        Storage::assertExists($path);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/files/{$file->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('files', ['id' => $file->id]);
        Storage::assertMissing($path);
    }

    public function test_both_can_download_file()
    {
        $fakeFile = UploadedFile::fake()->create('document.pdf', 500);
        $path = $fakeFile->store('files');

        $file = FileModel::create([
            'title' => 'Download Me',
            'folder_id' => $this->folder->id,
            'department_id' => $this->department->id,
            'uploaded_by' => $this->admin->id,
            'name' => 'document.pdf',
            'path' => $path,
            'mime_type' => 'application/pdf',
            'size' => 500000,
        ]);

        $adminToken = $this->admin->createToken('admin-token')->plainTextToken;
        $viewerToken = $this->viewer->createToken('viewer-token')->plainTextToken;

        $adminResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $adminToken,
        ])->get("/api/files/{$file->id}/download");

        $adminResponse->assertStatus(200);

        $viewerResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $viewerToken,
        ])->get("/api/files/{$file->id}/download");

        $viewerResponse->assertStatus(200);
    }
}
