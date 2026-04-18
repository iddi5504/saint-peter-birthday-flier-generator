<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'title', 'date_of_birth', 'year_of_completion', 'place_of_work', 'image_path', 'user_id'])]
class BirthdaySubmission extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Get the attributes that should be appended to arrays.
     *
     * @return array<string>
     */
    protected $appends = ['image_url'];

    /**
     * Get the image URL for the submission.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        // Use AWS_URL for public endpoint if configured (Cloudflare R2 public domain)
        if (config('filesystems.disks.r2.url')) {
            return config('filesystems.disks.r2.url') . '/' . $this->image_path;
        }

        // Fallback to asset path
        return asset('storage/' . $this->image_path);
    }

    /**
     * Get the user that submitted this birthday information.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
