<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternshipEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'internship_enrollments';

    protected $fillable = [
        'user_id',
        'internship_program_id',
        'enquiry_id',
        'fee_paid',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'payment_status',
        'payment_at',
        'status',
        'start_date',
        'end_date',
        'completed_at',
        'admin_notes',
    ];

    protected $casts = [
        'fee_paid'      => 'decimal:2',
        'payment_at'    => 'datetime',
        'completed_at'  => 'datetime',
        'start_date'    => 'date',
        'end_date'      => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(InternshipProgram::class, 'internship_program_id');
    }

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function certificate()
    {
        return $this->hasOne(InternshipCertificate::class, 'enrollment_id');
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
