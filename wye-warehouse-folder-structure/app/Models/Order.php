<?php
        'order_status_id',
        'date_downloaded',
        'order_value',
        'customer_reference',
        'pdf_path',
        'notes',
        'paused_reason_id',
        'paused_notes',
        'paused_at',
        'paused_by_user_id',
        'cancelled_reason',
        'cancelled_at',
        'cancelled_by_user_id',
        'completed_at',
        'dispatched_at',
    ];

    protected function casts(): array
    {
        return [
            'date_downloaded' => 'date',
            'order_value' => 'decimal:2',
            'paused_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
            'dispatched_at' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Manager::class);
    }

    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderType::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, 'order_status_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function pausedReason(): BelongsTo
    {
        return $this->belongsTo(PauseReason::class, 'paused_reason_id');
    }

    public function pausedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paused_by_user_id');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by_user_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(OrderLog::class);
    }

    public function shipments(): BelongsToMany
    {
        return $this->belongsToMany(Shipment::class)->withTimestamps();
    }
}
