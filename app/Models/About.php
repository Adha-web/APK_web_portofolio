<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $table = 'abouts';

    protected $fillable = [
        'user_id',
        'description',
        'professional_vision',
        'mission',
        'location',
        'date_of_birth',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Relationship: About belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}