<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'service_interest',
        'budget_range',
        'message',
        'ip_address',
        'status',
        'admin_notes',
    ];

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }
}
