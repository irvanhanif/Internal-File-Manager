<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'created_by',
    ];

    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public static function wouldCreateCircularReference($folderId, $proposedParentId): bool
    {
        if ($folderId == $proposedParentId) {
            return true;
        }

        $currentParentId = $proposedParentId;
        while ($currentParentId !== null) {
            $parent = self::find($currentParentId);
            if (!$parent) {
                break;
            }
            if ($parent->parent_id == $folderId) {
                return true;
            }
            $currentParentId = $parent->parent_id;
        }

        return false;
    }
}
