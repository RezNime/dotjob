<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id', 'name', 'logo', 'description', 'location', 'website', 'industry', // <-- Tambahkan industry
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ===============================================
    // ||     TAMBAHKAN METHOD INI DI BAWAH INI     ||
    // ===============================================
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}