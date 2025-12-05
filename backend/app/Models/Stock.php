<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Stock extends Model
{
    use HasUuids;

    protected $connection = 'tenant';
    protected $table      = 'inventory.stocks';
    protected $guarded    = [];
    protected $keyType    = 'string';
    public $incrementing  = false;

    // Column names must match migration
    protected $fillable = [
        'product_id',
        'quantity',       // ← you used 'quantity' in migration
        'batch_code',     // ← you used 'batch_code' in migration
        'received_at'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}