<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller {
    public function index() {
        $student = auth()->user()->student;
        $internships = Internship::where('student_id', $student->id)->get();
        return view('student.dashboard', compact('student', 'internships'));
    }

    public function storeRequest(Request $request) {
        $student = auth()->user()->student;
        Internship::create([
            'student_id' => $student->id,
            'company_name' => $request->company_name,
            'request_type' => $request->request_type,
            'theme' => $request->theme,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'status' => 'pending'
        ]);
        return redirect()->back()->with('success', 'تم إرسال طلبك بنجاح إلى مصلحة التربصات بالكلية');
    }
}
