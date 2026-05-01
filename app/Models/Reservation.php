<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'room_type_id',
        'room_number_id',
        'reference_code',
        'status',
        'first_name',
        'last_name',
        'tc_identity',
        'phone',
        'email',
        'check_in',
        'check_out',
        'nights',
        'adults',
        'children',
        'accommodation_total',
        'tax_total',
        'total_amount',
        'notes',
        'paid_at',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'paid_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'nights' => 'integer',
            'adults' => 'integer',
            'children' => 'integer',
            'accommodation_total' => 'integer',
            'tax_total' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function roomNumber(): BelongsTo
    {
        return $this->belongsTo(RoomNumber::class);
    }

    public function guestName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function formattedTotal(): string
    {
        return '₺'.number_format($this->total_amount, 0, ',', '.');
    }
}
