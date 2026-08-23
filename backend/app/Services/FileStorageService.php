<?php

namespace App\Services;

use App\Models\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FileStorageService
{
    /**
     * Store a new file record in database and save physical file in storage.
     *
     * @param array $data
     * @param UploadedFile $uploadedFile
     * @param int $userId
     * @return File
     * @throws \Exception
     */
    public function storeFile(array $data, UploadedFile $uploadedFile, int $userId): File
    {
        $fullPath = $this->storeUploadedFile($uploadedFile);

        try {
            return DB::transaction(function () use ($data, $uploadedFile, $fullPath, $userId) {
                return File::create([
                    'title' => $data['title'],
                    'folder_id' => $data['folder_id'],
                    'department_id' => $data['department_id'],
                    'uploaded_by' => $userId,
                    'name' => $uploadedFile->getClientOriginalName(),
                    'path' => $fullPath,
                    'mime_type' => $uploadedFile->getMimeType(),
                    'size' => $uploadedFile->getSize(),
                ]);
            });
        } catch (\Exception $e) {
            Storage::delete($fullPath);
            throw $e;
        }
    }

    /**
     * Update an existing file record and physically replace the file in storage if a new one is uploaded.
     *
     * @param File $file
     * @param array $data
     * @param UploadedFile|null $uploadedFile
     * @return File
     * @throws \Exception
     */
    public function updateFile(File $file, array $data, ?UploadedFile $uploadedFile): File
    {
        $oldPath = null;
        $newPath = null;

        if ($uploadedFile) {
            $newPath = $this->storeUploadedFile($uploadedFile);
            $oldPath = $file->path;
        }

        try {
            $updatedFile = DB::transaction(function () use ($file, $data, $newPath, $uploadedFile) {
                if ($newPath && $uploadedFile) {
                    $data['path'] = $newPath;
                    $data['name'] = $uploadedFile->getClientOriginalName();
                    $data['mime_type'] = $uploadedFile->getMimeType();
                    $data['size'] = $uploadedFile->getSize();
                }

                $file->update($data);
                return $file;
            });

            if ($oldPath) {
                Storage::delete($oldPath);
            }

            return $updatedFile;
        } catch (\Exception $e) {
            if ($newPath) {
                Storage::delete($newPath);
            }
            throw $e;
        }
    }

    /**
     * Delete file record from database and remove physical file from storage.
     *
     * @param File $file
     * @return void
     */
    public function deleteFile(File $file): void
    {
        $path = $file->path;

        DB::transaction(function () use ($file) {
            $file->delete();
        });

        Storage::delete($path);
    }

    /**
     * Upload physical file to a scalable subdirectory structure.
     *
     * @param UploadedFile $uploadedFile
     * @return string
     */
    private function storeUploadedFile(UploadedFile $uploadedFile): string
    {
        $year = date('Y');
        $month = date('m');
        $hash = md5(uniqid(microtime(), true));
        $subDir1 = substr($hash, 0, 2);
        $subDir2 = substr($hash, 2, 2);
        $filename = substr($hash, 4) . '.' . $uploadedFile->getClientOriginalExtension();
        $storagePath = "files/{$year}/{$month}/{$subDir1}/{$subDir2}";

        return $uploadedFile->storeAs($storagePath, $filename);
    }
}
