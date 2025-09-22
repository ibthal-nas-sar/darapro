<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <title>{{ $title }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        /* تعريف خط XB Riyaz للعربية */
        @font-face {
            font-family: 'XB Riyaz';
            src: url('{{ $fontPath }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        /* إعدادات عامة للوثيقة */
        body {
            font-family: 'XB Riyaz', 'Traditional Arabic', Tahoma, sans-serif;
            direction: rtl;
            text-align: right;
            margin: 15mm 10mm 15mm 10mm;
            color: #000000;
            line-height: 1.6;
            font-size: 14px;
        }

        /* العناوين */
        h1 {
            font-size: 24px;
            color: #2B6CB0;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2B6CB0;
            padding-bottom: 10px;
        }

        h2 {
            font-size: 18px;
            color: #2D3748;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        /* معلومات التصدير */
        .export-info {
            font-size: 12px;
            color: #718096;
            text-align: left;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #F7FAFC;
            border-radius: 5px;
            border: 1px solid #E2E8F0;
        }

        /* قسم الفلاتر */
        .filters-section {
            background-color: #EDF2F7;
            padding: 15px;
            margin-bottom: 25px;
            border-left: 5px solid #2B6CB0;
            border-radius: 5px;
        }

        .filters-section h3 {
            font-size: 16px;
            color: #2B6CB0;
            margin-bottom: 10px;
        }

        .filters-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .filters-list li {
            margin-bottom: 8px;
            color: #4A5568;
            font-size: 14px;
        }

        /* الجدول */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
            page-break-inside: avoid;
        }

        .data-table th, .data-table td {
            border: 1px solid #CBD5E0;
            padding: 10px;
            text-align: right;
        }

        .data-table th {
            background-color: #2B6CB0;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 13px;
        }

        .data-table tr:nth-child(even) td {
            background-color: #F7FAFC;
        }

        /* التنسيق للأرقام */
        .number {
            text-align: center;
            font-family: DejaVu Sans, monospace;
        }

        /* الرسومات البيانية المصغرة */
        .percentage-bar {
            height: 18px;
            background-color: #E2E8F0;
            border-radius: 4px;
            margin-top: 5px;
            overflow: hidden;
        }

        /* إصلاح مشكلة النصوص العربية */
* {
    unicode-bidi: plaintext;
    font-feature-settings: "ss01", "ss02", "cv01", "cv02", "cv03";
    text-rendering: optimizeLegibility;
}

/* تأكد من أن المحارف العربية تعمل بشكل صحيح */
.arabic-text {
    font-family: 'XB Riyaz', 'Traditional Arabic', Tahoma, sans-serif;
    line-height: 1.8;
}

        .percentage-fill {
            height: 100%;
            background-color: #4299E1;
            border-radius: 4px;
        }

        /* التذييل */
        .footer {
            text-align: center;
            font-size: 11px;
            color: #718096;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #CBD5E0;
        }

        /* تجنب كسر الصفحات داخل الصفوف */
        tr {
            page-break-inside: avoid;
        }

        /* الطباعة */
        @media print {
            body {
                margin: 0;
                color: #000;
            }
            .filters-section {
                border: 1px solid #ccc;
            }
        }
    </style>
</head>
<body>
    <!-- رأس التقرير -->
    <h1>{{ $title }}</h1>
    
    <!-- معلومات التصدير -->
    <div class="export-info">
        تم إنشاء التقرير في: {{ $exportDate }}<br>
        نوع التقرير: {{ $tableName }}
    </div>

    <!-- الفلاتر المستخدمة -->
    <div class="filters-section">
        <h3>معايير التصفية المستخدمة</h3>
        <ul class="filters-list">
            @foreach ($filters as $key => $value)
                <li><strong>{{ $key }}:</strong> {{ $value }}</li>
            @endforeach
            
            @if(empty($filters))
                <li>لم يتم تطبيق أي filters</li>
            @endif
        </ul>
    </div>

    <!-- البيانات الإحصائية -->
    <h2>البيانات الإحصائية</h2>
    
    @if(!empty($data['rows']))
    <table class="data-table">
        <thead>
            <tr>
                @foreach ($data['headers'] as $header)
                    <th>{{ $header }}</th>
                @endforeach
                <th>التمثيل البياني</th>
            </tr>
        </thead>
        <tbody>
            @php
                $total = 0;
                foreach ($data['rows'] as $row) {
                    $numericValue = is_numeric($row[1]) ? $row[1] : (float) str_replace(',', '', $row[1]);
                    $total += $numericValue;
                }
            @endphp
            
            @foreach ($data['rows'] as $row)
            <tr>
                @foreach ($row as $index => $value)
                    <td @if($index === 1) class="number" @endif>
                        {{ $value }}
                    </td>
                @endforeach
                
                @php
                    $numericValue = is_numeric($row[1]) ? $row[1] : (float) str_replace(',', '', $row[1]);
                    $percentage = $total > 0 ? ($numericValue / $total) * 100 : 0;
                @endphp
                <td>
                    <div class="percentage-bar">
                        <div class="percentage-fill" style="width: {{ $percentage }}%;"></div>
                    </div>
                    <small>{{ number_format($percentage, 1) }}%</small>
                </td>
            </tr>
            @endforeach
            
            <!-- صف المجموع -->
            <tr style="font-weight: bold; background-color: #EBF4FF;">
                <td>المجموع</td>
                <td class="number">{{ number_format($total) }}</td>
                <td>100%</td>
                <td>
                    <div class="percentage-bar">
                        <div class="percentage-fill" style="width: 100%;"></div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    @else
    <div style="text-align: center; padding: 20px; color: #718096;">
        <p>لا توجد بيانات لعرضها</p>
    </div>
    @endif

    <!-- تذييل الصفحة -->
    <div class="footer">
        تم إعداد هذا التقرير بواسطة نظام DARA © {{ now()->format('Y') }}
    </div>
</body>
</html>