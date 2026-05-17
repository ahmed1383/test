<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطلاب</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f0f2f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        h1 {
            font-size: 28px;
        }
        
        .btn-add {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s;
            display: inline-block;
        }
        
        .btn-add:hover {
            background-color: #45a049;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin: 20px 30px;
            border-radius: 8px;
            border-right: 4px solid #155724;
        }
        
        .table-container {
            padding: 20px 30px 30px 30px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background-color: #667eea;
            color: white;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid #ddd;
        }
        
        tbody tr:hover {
            background-color: #f5f5f5;
            transition: background-color 0.3s;
        }
        
        .empty-row {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .badge {
            background-color: #e7f3ff;
            color: #0066cc;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* ===== التعديل الجديد: تنسيق رابط رقم الطالب ===== */
        .student-id-link {
            font-family: monospace;
            font-size: 14px;
            font-weight: bold;
            color: #764ba2;
            text-decoration: none;
            display: inline-block;
            padding: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .student-id-link:hover {
            background-color: #667eea;
            color: white;
            transform: scale(1.05);
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            th, td {
                padding: 8px 10px;
                font-size: 14px;
            }
            
            .student-id-link {
                font-size: 12px;
                padding: 3px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 قائمة الطلاب</h1>
            <a href="{{ route('students.create') }}" class="btn-add">➕ إضافة طالب جديد</a>
        </div>
        
        {{-- عرض رسالة النجاح --}}
        @if(session('success'))
            <div class="success">
                ✅ {{ session('success') }}
            </div>
        @endif
        
        <div class="table-container">
            @if($students->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الرقم الدراسي</th>
                            <th>اسم الطالب</th>
                            <th>الكلية</th>
                            <th>تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                
                                {{-- ========== التعديل هنا ========== --}}
                                {{-- جعل الرقم الدراسي رابطاً ينقل إلى صفحة edit --}}
                                <td>
                                    <a href="{{ route('students.edit', $student) }}" 
                                       class="student-id-link" 
                                       title="انقر لتعديل أو حذف بيانات الطالب">
                                        {{ $student->student_id }}
                                    </a>
                                </td>
                                {{-- ================================= --}}
                                
                                <td>{{ $student->name }}</td>
                                <td><span class="badge">{{ $student->college }}</span></td>
                                <td>{{ $student->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-row">
                    <p>📭 لا يوجد طلاب مسجلين حتى الآن</p>
                    <a href="{{ route('students.create') }}" style="color: #667eea;">اضغط هنا لإضافة أول طالب</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>