<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use Illuminate\Http\Request;

class AdminInternshipController extends Controller {
    public function index(Request $request) {
        $query = Internship::with('student');
        if ($request->filled('specialite')) {
            $query->whereHas('student', function($q) {
                $q->where('specialite', request('specialite'));
            });
        }
        $internships = $query->latest()->paginate(15);
        return view('admin.internships.index', compact('internships'));
    }

    public function approve($id) {
        $internship = Internship::findOrFail($id);
        $internship->update(['status' => 'approved_by_dept']);
        return redirect()->back()->with('success', 'تم قبول ملف الطالب وتوليد الترخيص بنجاح');
    }

    public function reject(Request $request, $id) {
        $internship = Internship::findOrFail($id);
        $internship->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        return redirect()->back()->with('error', 'تم رفض طلب الطالب وإخطاره بالسبب');
    }
}
