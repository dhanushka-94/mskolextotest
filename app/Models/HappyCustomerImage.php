<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HappyCustomerImage extends Model
{
    protected $fillable = [
        'title',
        'alt_text',
        'image_path',
        'storage_disk',
        'file_size',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'file_size' => 'integer',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        if ($this->storage_disk === 'legacy') {
            return asset($this->image_path);
        }

        if (!Storage::disk('public')->exists($this->image_path)) {
            return null;
        }

        return asset('storage/' . $this->image_path);
    }

    public function hasImage(): bool
    {
        if (!$this->image_path) {
            return false;
        }

        if ($this->storage_disk === 'legacy') {
            return is_file(public_path($this->image_path));
        }

        return Storage::disk('public')->exists($this->image_path);
    }

    public function deleteImageFile(): void
    {
        if (!$this->image_path) {
            return;
        }

        if ($this->storage_disk === 'legacy') {
            $full = public_path($this->image_path);
            if (is_file($full)) {
                @unlink($full);
            }
            return;
        }

        if (Storage::disk('public')->exists($this->image_path)) {
            Storage::disk('public')->delete($this->image_path);
        }
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('id', 'asc');
    }
}
