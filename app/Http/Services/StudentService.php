<?php

namespace App\Http\Services;

use App\Models\deposit;
use App\Models\papers;
use App\Models\student;

use App\Models\paymentData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class StudentService
{
    private $student;
    private $paymentData;
    private $papersData;
    private $depositToBank;

    public function __construct(student $student, paymentData $paymentData, papers $papersData, deposit $depositToBank)
    {
        $this->student = $student;
        $this->paymentData = $paymentData;
        $this->papersData = $papersData;
        $this->depositToBank = $depositToBank;
    }

    public function addStudent(array $data): Student
    {
        // Generate a random code
        $code = mt_rand(100000, 999999); // Generates a random 8-digit number 
        // Create and save the student record in the database
        return $this->student->create([
            'studentName' => $data['studentName'],
            'code' => $code,
            'phone' => $data['phone'] ?? null,
            'qualification' => $data['qualification'] ?? null,
            'placeOfResidence' => $data['placeOfResidence'] ?? null,
            'placeOfBrith' => $data['placeOfBrith'] ?? null,
            'dataOfBirth' => $data['dataOfBirth'] ?? null,
            'CountryToStudyIn' => $data['CountryToStudyIn'] ?? null,
            'Specialization' => $data['Specialization'] ?? null,
            'serviceName' => $data['serviceName'] ?? null,
            'servicePrice' => $data['servicePrice'] ?? null,
            'email' => $data['email'] ?? null,
            'statues' => $data['statues'] ?? 0,
            'serviceId' => $data['service'] ?? null,

            'nationality' => $data['nationality'] ?? null,
            'university' => $data['university'] ?? null,
            'passport_number' => $data['passport_number'] ?? null,
            'gpa' => $data['gpa'] ?? 0,
        ]);
    }

    public function paymentData(student $student, array $data)
    {
        DB::beginTransaction();

        try {
            $payment = $this->paymentData->create([
                'studentID' => $student->id,
                'total' => $data['total'] ?? null,
                'remaining' => $data['remaining'] ?? null,
                'deposit' => $data['deposit'] ?? null,
            ]);

            DB::commit(); // Commit the transaction after successful creation
            return $payment;
        } catch (\Exception $e) {
            DB::rollback(); // Rollback the transaction on error
            throw $e; // Rethrow the exception
        }
    }
    public function papersData(student $student, array $data)
    {
        DB::beginTransaction();

        try {
            $papersPath = null;

            if (isset($data['papers']) && $data['papers'] != null) {
                $file = $data['papers'];
                $extension = $file->getClientOriginalExtension();
                $fileName = uniqid() . '.' . $extension;
                $storagePath = 'papers';
                $file->move(public_path($storagePath), $fileName);
                $papersPath = $storagePath . '/' . $fileName;
            }

            $paperRecord = $this->papersData->create([
                'studentID' => $student->id,
                'file' => $papersPath,
            ]);

            DB::commit(); // Commit the transaction after successful creation
            return $paperRecord;
        } catch (\Exception $e) {
            DB::rollback(); // Rollback the transaction on error
            throw $e; // Rethrow the exception
        }
    }
    public function editeStudent(student $student, array $data)
    {
        return $student->update([
            'studentName' => $data['studentName'],
            'phone' => $data['phone'] ?? null,
            'qualification' => $data['qualification'] ?? null,
            'placeOfResidence' => $data['placeOfResidence'] ?? null,
            'placeOfBrith' => $data['placeOfBrith'] ?? null,
            'dataOfBirth' => $data['dataOfBirth'] ?? null,
            'CountryToStudyIn' => $data['CountryToStudyIn'] ?? null,
            'Specialization' => $data['Specialization'] ?? null,
            'serviceName' => $data['serviceName'] ?? null,
            'servicePrice' => $data['servicePrice'] ?? null,
            'email' => $data['email'] ?? null,
            'statues' => $data['statues'] ?? 0,
            'serviceId' => $data['service'] ?? null,

            'nationality' => $data['nationality'] ?? null,
            'university' => $data['university'] ?? null,
            'passport_number' => $data['passport_number'] ?? null,
            'gpa' => $data['gpa'] ?? 0,
        ]);
    }
    public function editePaymentData(array $data)
    {
        $payment = $this->paymentData->where('studentID', $data['id'])->first();
        if ($payment) {
            return $payment->update([
                'total' => $data['total'] ?? null,
                'remaining' => $data['remaining'] ?? null,
                'deposit' => $data['deposit'] ?? null,
            ]);
        }
        return null; // Optionally handle the case where no payment record is found
    }
    public function editePapersData(student $student, array $data)
    {
        if (isset($data['papers']) && $data['papers'] != null) {
            // Fetch the paper record for the student
            $papers = $this->papersData->where('studentID', $data['id'])->first();

            // Check if the papers record exists
            if ($papers) {
                // Get the full path of the old file
                $oldFile = public_path($papers->file);

                // Check if the old file exists before deleting it
                if (File::exists($oldFile)) {
                    File::delete($oldFile);
                }

                // Handle the new file upload
                $file = $data['papers'];
                $extension = $file->getClientOriginalExtension();
                $fileName = uniqid() . '.' . $extension;
                $storagePath = 'papers';
                $file->move(public_path($storagePath), $fileName);
                $papersPath = $storagePath . '/' . $fileName;

                // Update the database record
                return $papers->update([
                    'file' => $papersPath,
                ]);
            } else {
                Log::warning("No papers record found for student ID: " . $data['id']);
                return false; // Or handle as needed
            }
        }

        return false; // Or handle the case where papers are not provided
    }
    public function firstDeposite(student $student, array $data)
    {
        try {
            $user = Auth::user();
            $studentName = $student->studentName; // Assuming 'name' is the property holding the student's name
            $title = 'سداد نقدي طالب : ' . $studentName;
            $deposit = $this->depositToBank->create([
                'userName' => $user->name,
                'amount' => $data['deposit'],
                'title'=>$title,
                'studentId' => $student->id,
                'description'=>'العربون',	
            ]);
            return $deposit;
        } catch (\Exception $e) {
            DB::rollback(); // Rollback the transaction on error
            throw $e; // Rethrow the exception
        }
    }
    public function otherDeposite(Student $student, array $data)
    {
        try {
            $user = Auth::user();
            
            // Log the student ID
            Log::info("Looking for payment data for student ID: " . $student->id);
            
            // Fetch the old payment data for the student
            $oldPaymentData = paymentData::where('studentID', $student->id)->first();
    
            // Check if old payment data exists
            if (!$oldPaymentData) {
                Log::warning("No payment data found for student ID: " . $student->id);
                throw new \Exception("No payment data found for student ID: " . $student->id);
            }
    
            // Log the raw old payment data
            Log::info("Raw old payment data: ", $oldPaymentData->toArray());
            Log::info("Old deposit value: " . $oldPaymentData->deposit);
            
            // Get the new deposit value
            $newDepositValue = $data['deposit'];
            Log::info("New deposit value entered: " . $newDepositValue);
    
            // Ensure both values are floats for accurate comparison
            $oldDeposit = (float) $oldPaymentData->deposit;
            $newDepositValue = (float) $newDepositValue;
    
            // Check if the new deposit value is greater than the old deposit
            if ($newDepositValue > $oldDeposit) {
                // Calculate the additional deposit amount
                $additionalDeposit = $newDepositValue - $oldDeposit;
                $studentName = $student->studentName; // Assuming 'name' is the property holding the student's name
                $title = 'سداد نقدي طالب : ' . $studentName;
                // Create a new deposit record
                $deposit = $this->depositToBank->create([
                    'userName' => $user->name,
                    'amount' => $additionalDeposit,
                    'title' => $title,
                    'studentId' => $student->id,
                    'description'=>'دفعة',	
                ]);
                
                Log::info("New deposit created: " . $additionalDeposit);
                return $deposit; // Return the new deposit record
            } else {
                Log::info("New deposit value is not greater than old deposit; no deposit record created.");
                return null; // Or handle as needed
            }
    
        } catch (\Exception $e) {
            Log::error("Error in otherDeposite: " . $e->getMessage());
            throw $e; // Rethrow the exception
        }
    }
    
}
