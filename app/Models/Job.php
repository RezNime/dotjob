<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'location',
        'salary',
        'type',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function applicants()
{
    return $this->belongsToMany(User::class, 'job_user')->withPivot('status')->withTimestamps();
}
}