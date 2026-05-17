<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
              // المفتاح الرئيسي (Primary Key) - رقم تلقائي
            $table->id();
            
            // رقم الدراسي (Student ID) - فريد ولا يمكن تكراره
            // مثال: 20240001, 20240002
            $table->string('student_id')->unique()->comment('رقم الدراسي للطالب');
            
            // اسم الطالب (Student Name)
            $table->string('name')->comment('اسم الطالب الكامل');
            
            // الكلية (College/Faculty)
            $table->string('college')->comment('الكلية التي يدرس بها الطالب');
            
            // تاريخ ووقت الإنشاء والتحديث
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
