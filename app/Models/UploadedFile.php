<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class UploadedFile extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'original_name',
        'path',
        'type',
        'description',
        'department',
        'user_id',
         'ocr_text',           // AJOUTEZ CETTE LIGNE
        'ocr_processed_at'    // AJOUTEZ CETTE LIGN
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     protected $casts = [
        'ocr_processed_at' => 'datetime',
    ];

    // Ajoutez ces méthodes utiles
    public function hasOcrText()
    {
        return !empty($this->ocr_text);
    }

    public function isOcrProcessed()
    {
        return !is_null($this->ocr_processed_at);
    }

//     public function department()
//     {
//         return $this->belongsTo(Department::class, 'department', 'name');
//     }
 }
