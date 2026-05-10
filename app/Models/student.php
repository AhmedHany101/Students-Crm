<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;
    protected $fillable = [
        'studentName',
        'code',
        'phone',
        'qualification',
        'placeOfResidence',
        'placeOfBrith',
        'dataOfBirth',
        'CountryToStudyIn',
        'Specialization',
        'serviceName',
        'servicePrice',
        'email',
        'statues',
        'serviceId',

        'gpa',
        'nationality',
        'university',
        'passport_number',
    ];

    public function payment()
    {
        return $this->hasOne(paymentData::class, 'studentID');
    }
    // Define the relationship with the Service model
    public function service()
    {
        return $this->belongsTo(Service::class, 'serviceId');
    }
   
    public function paper()
    {
        return $this->hasone(papers::class, 'studentID');
    }
}
