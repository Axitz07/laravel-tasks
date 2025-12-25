<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class Task extends Model

{
    use HasFactory;

    // Properti yang Anda miliki
    protected $fillable = ['name'];

    public function user()

    {
        return $this->belongsTo(User::class);
    }

    // 1. Menyembunyikan created_at dan updated_at dari output JSON
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    // 2. Mengubah nilai is_completed (1/0) menjadi tipe data boolean (true/false)
    protected $casts = [
        'is_completed' => 'boolean',
    ];
}
