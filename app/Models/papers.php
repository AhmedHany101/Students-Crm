<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class papers extends Model
{
    use HasFactory;
    protected $fillable=[
        'studentID',
        'file',
        
    ];
}
