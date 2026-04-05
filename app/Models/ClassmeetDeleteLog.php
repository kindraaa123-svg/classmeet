<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassmeetDeleteLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'classmeet_id',
        'deleted_by',
        'deleted_by_name',
        'ip_address',
        'deleted_at',
        'classmeet_name',
        'start_date',
        'end_date',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function classmeet()
    {
        return $this->belongsTo(Classmeet::class);
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
