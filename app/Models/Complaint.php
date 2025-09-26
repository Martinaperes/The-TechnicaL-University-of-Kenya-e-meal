<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'description',
        'category',
        'status',
        'admin_notes'
    ];

    protected $casts = [
        'resolved_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        $statuses = [
            'pending' => 'warning',
            'in_progress' => 'info',
            'resolved' => 'success'
        ];

        return $statuses[$this->status] ?? 'secondary';
    }

    public function getCategoryBadgeAttribute(): string
    {
        $categories = [
            'food_quality' => 'danger',
            'service' => 'primary',
            'delivery' => 'info',
            'payment' => 'warning',
            'other' => 'secondary'
        ];

        return $categories[$this->category] ?? 'secondary';
    }
}