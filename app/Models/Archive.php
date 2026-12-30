<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Archive extends Model
{
    use SoftDeletes;

    protected $fillable = ['letter_number', 'registration_number', 'letter_type_id', 'applicant_name', 'letter_date', 'description'];
    protected $casts = ['letter_date' => 'date'];

    // Petugas hanya melihat arsip yang ia unggah sendiri
    public function scopeVisibleTo($query, User $user)
    {
        return $user->isAdmin() ? $query : $query->where('uploaded_by', $user->id);
    }

    public function type() { return $this->belongsTo(LetterType::class, 'letter_type_id'); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}