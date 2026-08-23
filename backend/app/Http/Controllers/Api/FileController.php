<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\File;
use App\Http\Requests\StoreFileRequest;
use App\Http\Requests\UpdateFileRequest;
use App\Http\Resources\FileResource;
use App\Services\FileStorageService;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = File::with(['folder', 'department', 'uploadedBy']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->has('folder_id')) {
            $folderId = $request->query('folder_id');
            if ($folderId === 'null' || $folderId === '') {
                $query->whereNull('folder_id');
            } else {
                $query->where('folder_id', $folderId);
            }
        }

        $files = $query->paginate(15);
        return FileResource::collection($files);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFileRequest $request, FileStorageService $storageService)
    {
        $file = $storageService->storeFile(
            $request->validated(),
            $request->file('file'),
            $request->user()->id
        );

        return new FileResource($file->load(['folder', 'department', 'uploadedBy']));
    }

    /**
     * Display the specified resource.
     */
    public function show(File $file)
    {
        return new FileResource($file->load(['folder', 'department', 'uploadedBy']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFileRequest $request, File $file, FileStorageService $storageService)
    {
        $updatedFile = $storageService->updateFile(
            $file,
            $request->validated(),
            $request->file('file')
        );

        return new FileResource($updatedFile->load(['folder', 'department', 'uploadedBy']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(File $file, FileStorageService $storageService)
    {
        $storageService->deleteFile($file);
        return response()->json(null, 204);
    }

    /**
     * Download the specified file.
     */
    public function download(File $file)
    {
        if (!Storage::exists($file->path)) {
            return response()->json(['message' => 'File not found on storage.'], 404);
        }

        return Storage::download($file->path, $file->name);
    }
}
