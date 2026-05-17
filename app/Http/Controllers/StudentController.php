<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // 🟢 عرض جميع الطلاب (صفحة index)
    public function index()
    {
        // جلب جميع الطلاب من قاعدة البيانات (ترتيب تنازلي حسب تاريخ الإنشاء)
        $students = Student::orderBy('created_at', 'desc')->get();
        
        // إرسال البيانات إلى صفحة العرض
        return view('students.index', compact('students'));
    }

    // 🟢 عرض صفحة إدخال البيانات (صفحة الإضافة)
    public function create()
    {
        return view('students.create');
    }

    // 🟢 تخزين البيانات في قاعدة البيانات (عملية الإضافة)
    public function store(Request $request)
    {
        // 1. التحقق من صحة البيانات
        $validated = $request->validate([
            'student_id' => 'required|string|unique:students,student_id|max:20',
            'name' => 'required|string|max:255',
            'college' => 'required|string|max:255',
        ]);

        // 2. تخزين البيانات
        Student::create([
            'student_id' => $validated['student_id'],
            'name' => $validated['name'],
            'college' => $validated['college'],
        ]);

        // 3. توجيه إلى صفحة عرض جميع الطلاب مع رسالة نجاح
        return redirect()->route('students.index')->with('success', 'تم إضافة الطالب بنجاح!');
    }

    // ========== 🔵 الدوال المضافة (للتعديل والحذف) ==========

    /**
     * 🟡 عرض صفحة تعديل بيانات طالب معين
     * 
     * هذه الدالة يتم استدعاؤها عند النقر على رقم الطالب في صفحة القائمة
     * 
     * @param Student $student - يتم جلب بيانات الطالب تلقائياً
     * @return \Illuminate\View\View
     */
    public function edit(Student $student)
    {
        // عرض صفحة edit.blade.php مع إرسال بيانات الطالب
        return view('students.edit', compact('student'));
    }

    /**
     * 🟢 تحديث بيانات طالب في قاعدة البيانات (عملية التعديل)
     * 
     * @param Request $request - البيانات الجديدة من النموذج
     * @param Student $student - الطالب المراد تعديله
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Student $student)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'college' => 'required|string|max:255',
        ]);

        // تحديث بيانات الطالب
        $student->update([
            'name' => $validated['name'],
            'college' => $validated['college'],
        ]);

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('students.index')
            ->with('success', 'تم تعديل بيانات الطالب بنجاح!');
    }

    /**
     * 🔴 حذف طالب من قاعدة البيانات (عملية الحذف)
     * 
     * @param Student $student - الطالب المراد حذفه
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Student $student)
    {
        // حذف الطالب
        $student->delete();

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('students.index')
            ->with('success', 'تم حذف الطالب بنجاح!');
    }
}