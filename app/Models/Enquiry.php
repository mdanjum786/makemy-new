<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'contact_no', // Primary column name (from original migration)
        'phone', // Alternative column name
        'subject',
        'msg', // Primary column name (from original migration)
        'message', // Alternative column name
        'enquiry_type',
        'priority',
        'course_interest',
        'contact_time',
        'issue_type',
        'device_info',
        'follow_up',
        'status',
        'admin_response',
        'response_date'
    ];

    protected $casts = [
        'follow_up' => 'boolean',
        'response_date' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeResponded($query)
    {
        return $query->where('status', 'responded');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('enquiry_type', $type);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }
}
