<?php

namespace App\Http\Controllers\Validator;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class StudentDataValidator extends Validator
{
    public function rules()
    {
        return [
            'studentName' => 'required',
            'qualification' => 'required',
            'placeOfResidence' => 'required',
            'placeOfBrith' => 'required',
            'dataOfBirth' => 'required',
            'CountryToStudyIn' => 'required',
            'Specialization' => 'required',
            'service' => 'required',

            'gpa' => 'nullable',
            'nationality' => 'nullable',
            'university' => 'nullable',
            'passport_number' => 'nullable',
            'phone' => 'nullable',
            'email' => 'nullable',

            'papers' => 'nullable|file|mimes:pdf', // Validation rule for the file
        ];
    }
    public function messages()
    {
        return [
            'studentName.required' => 'الرجاء إدخال اسم الطالب',
            'qualification.required' => 'الرجاء إدخال المؤهل',
            'placeOfResidence.required' => 'الرجاء إدخال مكان الإقامة',
            'placeOfBrith.required' => 'الرجاء إدخال مكان الميلاد',
            'dataOfBirth.required' => 'الرجاء إدخال تاريخ الميلاد',
            'CountryToStudyIn.required' => 'الرجاء إدخال الدولة المراد الدراسة فيها',
            'Specialization.required' => 'الرجاء إدخال التخصص',
            'service.required' => 'الرجاء إدخال الخدمة',
            'papers.file' => 'يجب أن يكون الملف مرفقًا',
            'papers.mimes' => 'يجب أن يكون الملف بصيغة PDF',
        ];
    }
}
