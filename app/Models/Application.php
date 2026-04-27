<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "course_id",
        "start_date",
        "payment_method",
        "status",
        "comment",
    ];

    protected function casts(): array
    {
        return [
            "start_date" => "date",
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function canAddComment(): bool
    {
        return $this->status === "completed" && !$this->comment;
    }
}
