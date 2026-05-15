<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Fields allowed for mass assignment.
     */
    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    /**
     * Cast status to string for consistency.
     */
    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Available task statuses.
     */
    public const STATUSES = [
        'pending'     => 'Pendente',
        'in_progress' => 'Em andamento',
        'completed'   => 'Concluída',
    ];

    /**
     * Check if the task is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
