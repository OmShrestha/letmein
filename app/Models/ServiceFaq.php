<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ServiceFaq extends Model
{
    protected $table = 'service_faqs';

    protected $fillable = [
        'service_id',
        'question',
        'answer',
        'status',
        'serial'
    ];

    public $timestamps = true;

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
