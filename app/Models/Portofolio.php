<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'file_path',
        'file_type',
        'description',
    ];

    /**
     * Mendefinisikan hubungan (relationship) ke pengguna (User).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}