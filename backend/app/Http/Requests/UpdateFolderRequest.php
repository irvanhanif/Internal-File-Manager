<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFolderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:folders,id',
                function ($attribute, $value, $fail) {
                    $folder = $this->route('folder');
                    $folderId = $folder instanceof \App\Models\Folder ? $folder->id : $folder;
                    if ($folderId && \App\Models\Folder::wouldCreateCircularReference($folderId, $value)) {
                        $fail('Circular relationship detected.');
                    }
                }
            ],
        ];
    }
}
