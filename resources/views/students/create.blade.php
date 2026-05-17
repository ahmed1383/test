<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة طالب جديد</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .container { width: 400px; margin: auto; }
        input, button { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: green; color: white; cursor: pointer; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
<div class="container">
    <h1>إضافة طالب جديد</h1>
    
    {{-- رسالة النجاح --}}
    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    
    {{-- نموذج الإدخال --}}
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        
        <label>الرقم الدراسي:</label>
        <input type="text" name="student_id" required>
        @error('student_id') <div class="error">{{ $message }}</div> @enderror
        
        <label>اسم الطالب:</label>
        <input type="text" name="name" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
        
        <label>الكلية:</label>
        <input type="text" name="college" required>
        @error('college') <div class="error">{{ $message }}</div> @enderror
        
        <button type="submit">حفظ</button>
    </form>
    
    <br>
    <a href="{{ route('students.index') }}">← عرض جميع الطلاب</a>
</div>
</body>
</html>