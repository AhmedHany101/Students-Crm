<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paymentData extends Model
{
    use HasFactory;
    protected $fillable=[
        'studentID',
        'total',
        'remaining',
        'deposit',
    ];
     // Define the relationship with the Service model
     public function student()
     {
         return $this->belongsTo(student::class, 'studentID');
     }
}
