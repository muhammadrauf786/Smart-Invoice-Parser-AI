<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor',
        'date',
        'total',
        'line_items',
        'receipt_path'
    ];

    protected $casts = [
        'line_items' => 'array',
        'total' => 'decimal:2',
    ];
}
