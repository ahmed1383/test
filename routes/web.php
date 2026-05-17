<?php
use App\Http\Controllers\StudentController;
// مسار عرض جميع الطلاب
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
// مسار عرض صفحة إضافة طالب جديد
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
// مسار حفظ الطالب الجديد في قاعدة البيانات
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
