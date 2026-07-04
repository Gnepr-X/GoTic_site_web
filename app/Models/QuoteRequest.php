<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = [
        'full_name', 'email', 'phone', 'company', 'service_id', 'message', 'status', 'whatsapp_sent',
    ];

    protected $casts = ['whatsapp_sent' => 'boolean'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}