<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Http\Requests\StoreFolderRequest;
use App\Http\Requests\UpdateFolderRequest;
use App\Http\Resources\FolderResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Folder::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if (!$request->boolean('all')) {
            $query->whereNull('parent_id');
        }

        $folders = $query->paginate(10);
        return FolderResource::collection($folders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFolderRequest $request)
    {
        $folder = Folder::create(array_merge(
            $request->validated(),
            ['created_by' => $request->user()->id]
        ));

        return new FolderResource($folder);
    }

    /**
     * Display the specified resource.
     */
    public function show(Folder $folder)
    {
        $folder->load(['children', 'files']);
        return new FolderResource($folder);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFolderRequest $request, Folder $folder)
    {
        $folder->update($request->validated());
        return new FolderResource($folder);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Folder $folder)
    {
        if ($folder->children()->exists() || $folder->files()->exists()) {
            return response()->json([
                'message' => 'Folder cannot be deleted because it still contains files or child folders.'
            ], 400);
        }

        $folder->delete();
        return response()->json(null, 204);
    }
}
