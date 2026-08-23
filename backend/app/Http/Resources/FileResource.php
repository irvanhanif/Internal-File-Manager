<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'title' => $this->title,
            'size' => (int) $this->size,
            'mime_type' => $this->mime_type,
            'path' => $this->path,
            'folder' => new FolderResource($this->whenLoaded('folder')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'uploaded_by' => new UserResource($this->whenLoaded('uploadedBy')),
            'uploaded_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
