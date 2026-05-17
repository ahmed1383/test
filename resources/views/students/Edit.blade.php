<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تعديل بيانات الطالب - {{ $student->name }}</title>
</head>
<body>

    <h1>✏️ تعديل بيانات الطالب</h1>
    
    <p><strong>الرقم الدراسي: {{ $student->student_id }}</strong></p>
    
    {{-- عرض أخطاء التحقق --}}
    @if($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin: 10px 0;">
            <strong>⚠️ يوجد أخطاء:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    {{-- ========================================== --}}
    {{-- نموذج تعديل البيانات --}}
    {{-- ========================================== --}}
    <form action="{{ route('students.update', $student) }}" method="POST">
        
        @csrf
        @method('PUT')
        
        {{-- حقل الرقم الدراسي (عرض فقط - غير قابل للتعديل) --}}
        <div>
            <label><strong>📚 الرقم الدراسي:</strong></label>
            <div>{{ $student->student_id }}</div>
            <small style="color: red;">⚠️ الرقم الدراسي غير قابل للتعديل</small>
        </div>
        
        <br>
        
        {{-- حقل اسم الطالب --}}
        <div>
            <label for="name"><strong>👤 اسم الطالب:</strong></label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name', $student->name) }}" 
                required
                size="50"
            >
        </div>
        
        <br>
        
        {{-- حقل الكلية (text input) --}}
        <div>
            <label for="college"><strong>🏛️ الكلية:</strong></label>
            <input 
                type="text" 
                id="college" 
                name="college" 
                value="{{ old('college', $student->college) }}" 
                required
                size="50"
                placeholder="مثال: كلية الهندسة"
            >
        </div>
        
        <br>
        <hr>
        <br>
        
        {{-- أزرار التحكم --}}
        <div>
            <button type="submit" style="background-color: green; color: white; padding: 8px 15px; cursor: pointer;">
                💾 حفظ التعديلات
            </button>
            
            <a href="{{ route('students.index') }}" style="background-color: gray; color: white; padding: 8px 15px; text-decoration: none;">
                ↩️ العودة إلى القائمة
            </a>
        </div>
        
    </form>
    
    <br>
    <hr>
    <br>
    
    {{-- ========================================== --}}
    {{-- نموذج حذف الطالب --}}
    {{-- ========================================== --}}
    
    <div style="border: 1px solid red; padding: 10px; background-color: #ffeeee;">
        <strong>⚠️ منطقة الحذف:</strong> عملية الحذف نهائية ولا يمكن التراجع عنها
    </div>
    
    <br>
    
    <form 
        action="{{ route('students.destroy', $student) }}" 
        method="POST" 
        onsubmit="return confirm('هل أنت متأكد من حذف الطالب: {{ $student->name }} ({{ $student->student_id }})؟')"
    >
        @csrf
        @method('DELETE')
        
        <button type="submit" style="background-color: red; color: white; padding: 8px 15px; cursor: pointer;">
            🗑️ حذف الطالب نهائياً
        </button>
    </form>

</body>
</html>