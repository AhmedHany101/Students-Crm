<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\deposit;
use App\Models\service;
use App\Models\student;
use App\Models\withdraw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Services\StudentService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use App\Models\paymentData;

use Carbon\Carbon;
use App\Http\Controllers\Validator\StudentDataValidator;

class AdminCtrl extends Controller
{
    //return login page
    public function loginPage()
    {
        return view('AdminViews.index');
    }
    //create account 
    public function createUser(Request $req)
    {
        try {
            $validatedData = $req->validate([
                'name' => 'required',
                'username' => 'required|unique:users',
                'password' => 'required',
                'userType' => 'required|in:admin,staff',
            ], [
                'name.required' => 'الاسم مطلوب',
                'username.unique' => 'أسم المستخدم مسجل مسبقًا',
                'password.required' => 'كلمة المرور مطلوبة',
                'user_type.required' => 'نوع المستخدم مطلوب',
            ]);

            $user = new User();
            $StaffType = env('Stafftype');
            $AdminType = env('Admintype');
            $user->name = $validatedData['name'];
            $user->username = $validatedData['username'];
            $user->password = Hash::make($validatedData['password']);
            if ($req->userType === "admin") {
                $user->role_as = $AdminType;
            } elseif ($req->userType === "staff") {
                $user->role_as = $StaffType;
            } else {
                $user->role_as = 0;
            }
            // else{
            //     return redirect()->back()->with('errorMesg', 'رقم الهاتف أو كلمة المرور غير صالحة.');
            // }
            $user->save();

            return redirect()->back()->with('success', 'تم انشاء المستخدم البينات بنجاح');
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //check user data
    public function checkUser(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required',
                'password' => 'required',
            ], [
                'username.required' => 'رقم الهاتف مطلوب',
                'password.required' => 'كلمة المرور مطلوبة',
            ]);

            $credentials = $request->only('username', 'password');

            if (Auth::attempt($credentials)) {
                if (Auth::user()) {
                    $Admintype = env('Admintype');
                    $Stafftype = env('Stafftype');

                    if (Auth::user()->role_as == $Admintype || Auth::user()->role_as == $Stafftype) {
                        $request->session()->regenerate();
                        return redirect('/admin/dashboard');
                    } else {
                        return redirect()->back()->with('errorMesg', 'فشلت المصادقة');
                    }
                }
            } else {

                return redirect()->back()->with('errorMesg', 'اسم المستخدم  أو كلمة المرور غير صالحة.');
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //logout
    public function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect('/');
    }
    //return main dashboard page
    public function dashboard()
    {
        // Fetch all students
        $allStudents = student::with('payment')->where('statues', 0)->get(); // Eager load the payment relationship

        // Filter students with payment remaining equal to 0
        $students = $allStudents->filter(function ($student) {
            return $student->payment && $student->payment->remaining != 0; // Ensure payment exists before checking
        });

        return view('AdminViews.dashboard', compact('students'));
    }
    //return service  page
    public function ServicesPage()
    {
        $services = service::all();
        return view('AdminViews.ServicesPage', compact('services'));
    }
    //return add student data  page
    public function addStudent()
    {
        $services = service::all();
        return view('AdminViews.addStudentDataPage', compact('services'));
    }
    //add new service
    public function addService(Request $req)
    {
        try {
            $validatedData = $req->validate([
                'name' => 'required|unique:services',
            ], [
                'name.required' => 'الاسم مطلوب',
            ]);
            $service = new service();
            $service->name = $req->name;
            $service->description = $req->description;
            $service->cost = $req->cost;
            $service->save();
            return redirect()->back()->with('success', 'تم اضافة الخدمة');
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //add new service
    public function editeService(Request $req)
    {
        try {
            $validatedData = $req->validate([
                'name' => 'required',
            ], [
                'name.required' => 'الاسم مطلوب',
            ]);
            $service = service::find($req->id);
            if ($service) {
                $service->name = $req->name;
                $service->description = $req->description;
                $service->cost = $req->cost;
                $service->save();
                return redirect()->back()->with('success', 'تم تعديل الخدمة');
            } else {
                return redirect()->back()->with('errorMesg', 'لا يوجد بيانات');
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //delete service
    public function deleteService($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $service = service::find($id);
            if ($service) {
                $service->delete();
                return redirect()->back()->with('success', 'تم حذف الخدمة');
            } else {
                return redirect()->back()->with('errorMesg', 'لا يوجد بيانات');
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //save student data
    public function saveStudent(Request $request, StudentDataValidator $validator, StudentService $studentService)
    {
        try {
            $studentData = $request->all();
            $validator = Validator::make($studentData, $validator->rules(), $validator->messages());
            if ($validator->fails()) {
                $errorMessages = $validator->errors()->all();
                return redirect()->back()->withErrors($errorMessages);
            } else {

                $student = $studentService->addStudent($studentData);
                $studentService->paymentData($student, $studentData);
                $studentService->papersData($student, $studentData);
                $studentService->firstDeposite($student, $studentData);
                return redirect()->back()->with('success', 'تم اضافة البيانات بنجاح');
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //edite student data page
    public function editStudentData($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $student = student::find($id);
            $services = service::all();

            if ($student) {
                return view('AdminViews.studentInfo', compact('student', 'services'));
            } else {
                return redirect()->back()->with('errorMesg', 'لا يوجد بيانات');
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //saveEditeStudent
    public function saveEditeStudent(Request $request, StudentDataValidator $validator, StudentService $studentService)
    {
        try {
            $studentData = $request->all();
            $student = Student::find($studentData['id']); // Retrieve the Student model instance

            if ($student) {
                $validator = Validator::make($studentData, $validator->rules(), $validator->messages());
                if ($validator->fails()) {
                    $errorMessages = $validator->errors()->all();
                    return redirect()->back()->withErrors($errorMessages);
                } else {
                    // Pass the Student model instance and data array
                    $studentService->editeStudent($student, $studentData);
                    // $studentService->otherDeposite($student, $studentData);

                    // $studentService->editePaymentData($studentData); // Pass only the data array
                    // $patment = $studentService->editePapersData($student, $studentData);

                    return redirect()->back()->with('success', 'تم تعديل البيانات بنجاح');
                }
            } else {
                return redirect()->back()->with('errorMesg', 'لا يوجد بيانات');
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //mony report page 
    public function monyReports()
    {
        $withdrawRecords = withdraw::select(
            'id',
            'amount',
            'title',
            'description',
            'created_at',
            'userName',
            'studentId',
            DB::raw('NULL as studentId')
        )->get();
        $depositRecords = deposit::select(
            'id',
            'amount',
            'title',
            'description',
            'created_at',
            'userName',
            'studentId',
        )->get();
        $all_transactions = collect();
        $all_transactions = $all_transactions->merge($withdrawRecords);
        $all_transactions = $all_transactions->merge($depositRecords);
        $all_transactions = $all_transactions->sortByDesc('created_at')->values()->all();
        $deposit = deposit::sum('amount');
        $withdraw = withdraw::sum('amount');
        $Remaining = paymentData::whereHas('student', function ($query) {
            $query->where('statues', 0); // Check if statues is 0
        })
        ->sum('remaining');
        $total = $deposit - $withdraw;

        return view('AdminViews.monyReports', compact('all_transactions', 'total', 'deposit', 'withdraw', 'Remaining'));
    }
    //make an withdraw 
    public function makeWithdraw(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric|min:1', // Ensure amount is a number and greater than 0
                'description' => 'required|max:255', // Ensure title is a string with a max length
            ], [
                'amount.required' => ' القيمة مطلوبة',
                'amount.numeric' => ' يجب أن تكون القيمة رقمًا',
                'amount.min' => ' يجب أن تكون القيمة أكبر من 0',
                'description.required' => ' البند مطلوبة',
                'description.max' => ' يجب ألا يتجاوز البند 255 حرفًا',
            ]);
            $user = Auth::user();
            $withdraw = new withdraw();
            $withdraw->amount = $request->amount;
            $withdraw->title = $request->title;
            $withdraw->description = $request->description;
            $withdraw->userName = $user->name;
            $withdraw->save();
            return redirect()->back()->with('success', 'تم أضافة البيانات بنجاح');
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return back()->with('errorMesg', $errorMessage);
        }
    }
    //students page
    public function students()
    {
        $students = student::where('statues', 0)->get();
        return view('AdminViews.students', compact('students'));
    }
    //users page
    public function usersPage()
    {
        $users = User::where('id', '!=', auth()->id())->get(); // Fetch all users except the authenticated user
        return view('AdminViews.users', compact('users'));
    }
    public function editeuser(Request $req)
    {
        try {
            // Validate the request data
            $validatedData = $req->validate([
                'name' => 'required',
                'username' => 'required|unique:users,username,' . $req->id, // Allow the current username
            ], [
                'name.required' => 'الاسم مطلوب',
                'username.unique' => 'أسم المستخدم مسجل مسبقًا',
            ]);

            // Find the user by ID
            $user = User::find($req->id);
            if ($user) {
                // Update the user's name
                $user->name = $validatedData['name'];

                // Only update the username if it's different
                if ($user->username !== $validatedData['username']) {
                    $user->username = $validatedData['username'];
                }

                // Update password if provided
                if (!empty($validatedData['password'])) {
                    $user->password = Hash::make($validatedData['password']);
                }

                // Save the user
                $user->save();

                return redirect()->back()->with('success', 'تم تحديث بيانات المستخدم بنجاح');
            } else {
                return redirect()->back()->with('errorMesg', 'لم يتم العثور على المستخدم');
            }
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //deleteUser
    public function deleteUser($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $user = User::find($id);
            if ($user) {
                $user->delete();
                return redirect()->back()->with('success', 'تم حذف المستخدم بنجاح');
            } else {
                return redirect()->back()->with('errorMesg', 'لم يتم العثور على المست');
            }
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //change status student statues
    public function changeStudentStatus($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $student = Student::find($id);
            
            if ($student) {
                // Log the current status before updating
                Log::info('Current status: ' . $student->statues);
                
                $student->statues = 1;// Change this as needed
                $student->created_at = date('Y-m-d H:i:s'); // Set created_at to the current timestamp
                $student->save(); // This line is unnecessary, see below
                
                $deposit = deposit::where('studentId', $id)->get();
                
                if ($deposit->count() != 0) { // Use count() instead of number()
                    foreach ($deposit as $key => $value) {
                        $value->delete();
                    }
                }
                
                return redirect()->back()->with('success', 'تم تغيير حالة الطالب بنجاح');
            } else {
                return redirect()->back()->with('errorMesg', 'لم يتم العثور على الطالب ');
            }
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //filter the mony reports
    public function monyReportsFilter(Request $request)
    {
        // Validate the incoming request for date range
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        // Adjust the toDate to the end of the day
        if ($toDate) {
            $toDate = Carbon::parse($toDate)->endOfDay(); // Use Carbon to set to end of day
        }

        // Query for withdrawal records
        $withdrawRecords = withdraw::select(
            'id',
            'amount',
            'title',
            'description',
            'created_at',
            'userName',
            'studentId',
            DB::raw('NULL as studentId')
        )
            ->when($fromDate, function ($query) use ($fromDate) {
                return $query->where('created_at', '>=', $fromDate);
            })
            ->when($toDate, function ($query) use ($toDate) {
                return $query->where('created_at', '<=', $toDate);
            })
            ->get();

        // Query for deposit records
        $depositRecords = deposit::select(
            'id',
            'amount',
            'title',
            'description',
            'created_at',
            'userName',
            'studentId',
        )
            ->when($fromDate, function ($query) use ($fromDate) {
                return $query->where('created_at', '>=', $fromDate);
            })
            ->when($toDate, function ($query) use ($toDate) {
                return $query->where('created_at', '<=', $toDate);
            })
            ->get();

        // Merge and sort all transactions
        $all_transactions = collect();
        $all_transactions = $all_transactions->merge($withdrawRecords);
        $all_transactions = $all_transactions->merge($depositRecords);
        $all_transactions = $all_transactions->sortByDesc('created_at')->values()->all();

        // Calculate totals
        $deposit = deposit::when($fromDate, function ($query) use ($fromDate) {
            return $query->where('created_at', '>=', $fromDate);
        })
            ->when($toDate, function ($query) use ($toDate) {
                return $query->where('created_at', '<=', $toDate);
            })
            ->sum('amount');

        $withdraw = withdraw::when($fromDate, function ($query) use ($fromDate) {
            return $query->where('created_at', '>=', $fromDate);
        })

            ->when($toDate, function ($query) use ($toDate) {
                return $query->where('created_at', '<=', $toDate);
            })
            ->sum('amount');

        $total = $deposit - $withdraw;
        $Remaining = paymentData::when($fromDate, function ($query) use ($fromDate) {
            return $query->where('created_at', '>=', $fromDate);
        })
        ->when($toDate, function ($query) use ($toDate) {
            return $query->where('created_at', '<=', $toDate);
        })
        ->whereHas('student', function ($query) {
            $query->where('statues', 0); // Filter students where statues is 0
        })
        ->sum('remaining');
        return view('AdminViews.monyReports', compact('all_transactions', 'total', 'deposit', 'withdraw', 'Remaining'));
    }
    //create invice to student
    public function generateInvoice($encryptedId)
    {
        // Decrypt the ID
        $id = Crypt::decryptString($encryptedId);
        // Find the invoice
        $invoice = Student::findOrFail($id); // Ensure the model name is correct

        // Load the view and pass the invoice data

        // Stream the PDF to the browser
        return view('AdminViews.invoice', compact('invoice'));
    }
    public function changeInvoiceStatus($encryptedId)
    {
        try {
            // Decrypt the ID
            $id = Crypt::decryptString($encryptedId);
            // Find the invoice
            $invoice = student::findOrFail($id); // Ensure the model name is correct
            // Change the status
            $invoice->invoiceStatus = 1;
            $invoice->save();
            return redirect()->back();
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //getServicePrice
    public function getServicePrice(Request $request)
    {
        $serviceId = $request->input('service_id');
        $service = service::find($serviceId); // Assuming you have a Service model

        if ($service) {
            return response()->json(['price' => $service->cost]);
        }

        return response()->json(['price' => 0]); // Fallback if service not found
    }
    //admin make deposite
    public function makeDeposit(Request $request)
    {
        try {
            $this->validate($request, [
                'amount' => 'required|numeric|min:1', // Ensure positive deposit
            ]);

            $amount = (int) $request->input('amount'); // Cast to int for safety

            // Ensure you are querying the correct payment record
            $studentPayment = paymentData::where('studentID', $request->input('id'))->first();

            if (!$studentPayment) {
                return redirect()->back()->with('errorMesg', 'لم يتم العثور على سجل الدفع.');
            }

            // Debugging output
            Log::info('Remaining balance: ' . $studentPayment->remaining);
            Log::info('Deposit amount: ' . $amount);

            // Check if the amount is greater than the remaining balance
            if ($amount > $studentPayment->remaining) {
                return redirect()->back()->with('errorMesg', 'مبلغ الإيداع يتجاوز الرصيد المتبقي.');
            }

            // Update the remaining and deposit amounts
            $studentPayment->remaining -= $amount;
            $studentPayment->deposit += $amount;
            $studentPayment->save();
            $student = student::find($request->id);
            $title = 'سداد نقدي طالب : ' . $student->studentName;

            $deposit = new deposit();
            $user = Auth::user();
            $deposit->create([
                'userName' => $user->name,
                'amount' => $amount,
                'title' => $title,
                'studentId' => $student->id,
                'description' => 'دفعة',
            ]);

            return redirect()->back()->with('success', 'تمت العملية بناح');
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //student trush 
    public function studentTrash()
    {
        $students = student::where('statues', 1)->get();
        return view('AdminViews.studentTrush', compact('students'));
    }
    public function deleteWithdraw($transactionId)
    {
        try {
            $id = Crypt::decryptString($transactionId);
            $withdraw = withdraw::find($id);
            if ($withdraw) {
                $withdraw->delete();
                return redirect()->back()->with('success', 'تمت العملية بنجاح');
            }
            return redirect()->back()->with('errorMesg', 'هذه العملية غير موجودة');
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
    //studentPayment
    public function studentPayment($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $studentPayment = deposit::where('studentId', $id)->get();
            $student = student::find($id);

            return view('AdminViews.studentPayment', compact('studentPayment', 'student'));
        } catch (\Exception $e) {
            $err = $e->getMessage();
            return redirect()->back()->with('errorMesg', $err);
        }
    }
}
