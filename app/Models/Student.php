<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // اسم الجدول المرتبط بهذا الـ Model
    protected $table = 'students';
    
    // المفتاح الرئيسي
    protected $primaryKey = 'id';
    
    // الحقول التي يمكن تعبئتها بشكل جماعي (Mass Assignment)
    protected $fillable = [
        'student_id',   // رقم الدراسي
        'name',         // الاسم
        'college'       // الكلية
    ];
    
    // الحقول التي يجب إخفاؤها عند التحويل إلى JSON أو Array
    protected $hidden = [];
    
    // تحويل أنواع البيانات
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}