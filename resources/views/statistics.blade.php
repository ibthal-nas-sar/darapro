@extends('layouts.app')
@section('title', __('messages.statistics'))

@section('content')
<style>
    .chart-container {
        max-width: 700px;
        max-height: 700px;
        margin: 0 auto;
        padding: 10px;
    }
    #statChart {
        width: 100% !important;
        height: 100% !important;
    }
</style>
<div class="container">
    <h1 class="mb-4" data-translate="damage_statistics">{{ __('messages.damage_statistics') }}</h1>

    <form id="statForm" method="POST" action="{{ route('statistics.filter') }}" class="row gy-3 align-items-end">
        @csrf
        <div class="col-md-3">
            <label for="sector_type" data-translate="sector_type">{{ __('messages.sector_type') }}</label>
            <select id="sector_type" name="sector_type" class="form-select" onchange="updateSubcategories()">
                <option value="" data-translate="choose">{{ __('messages.choose') }}</option>
                <option value="الخاص" data-translate="private">{{ __('messages.private') }}</option>
                <option value="الحكومي" data-translate="government">{{ __('messages.government') }}</option>
            </select>
        </div>

        <div class="col-md-3">
            <label for="subcategory" data-translate="subcategory">{{ __('messages.subcategory') }}</label>
            <select id="subcategory" name="subcategory" class="form-select" onchange="updateExtraSubcategory()">
                <option value="" data-translate="choose">{{ __('messages.choose') }}</option>
            </select>
        </div>

        <div class="col-md-3" id="extra_div" style="display: none;">
            <label for="extra_subcategory" data-translate="extra_subcategory">{{ __('messages.extra_subcategory') }}</label>
            <select id="extra_subcategory" name="extra_subcategory" class="form-select">
                <option value="" data-translate="choose">{{ __('messages.choose') }}</option>
            </select>
        </div>

        <div class="col-md-3" id="stat_type_div">
            <label for="stat_type" data-translate="stat_type">{{ __('messages.stat_type') }}</label>
            <select id="stat_type" name="stat_type" class="form-select">
                <option value="" data-translate="choose">{{ __('messages.choose') }}</option>
                <option value="damage" data-translate="by_damage_type">{{ __('messages.by_damage_type') }}</option>
                <option value="area" data-translate="by_area">{{ __('messages.by_area') }}</option>
            </select>
        </div>

        <div class="col-md-3" id="stat_mode_div" style="display: none;">
            <label for="stat_mode" data-translate="stat_mode">{{ __('messages.stat_mode') }}</label>
            <select id="stat_mode" name="stat_mode" class="form-select">
                <option value="count" data-translate="total_count">{{ __('messages.total_count') }}</option>
                <option value="age_group" data-translate="by_age_group">{{ __('messages.by_age_group') }}</option>
            </select>
        </div>

        <div class="col-md-3">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100" data-translate="search">{{ __('messages.search') }}</button>
        </div>

        <div class="col-md-3">
            <label>&nbsp;</label>
            <button type="button" id="exportCsv" class="btn btn-success w-100" data-translate="export_csv">{{ __('messages.export_csv') }}</button>
        </div>

        <div class="col-md-3">
            <label>&nbsp;</label>
            <button type="button" id="exportPdfBtn" class="btn btn-danger w-100" data-translate="export_pdf">{{ __('messages.export_pdf') }}</button>
        </div>
    </form>

    <div class="mt-4 d-flex justify-content-end">
        <select id="chartType" class="form-select w-auto">
            <option value="bar" data-translate="chart_bar">{{ __('messages.chart_bar') }} 📊</option>
            <option value="pie" data-translate="chart_pie">{{ __('messages.chart_pie') }} 🥧</option>
            <option value="line" data-translate="chart_line">{{ __('messages.chart_line') }} 📈</option>
        </select>
    </div>

    <div class="mt-4 chart-container">
        <canvas id="statChart"></canvas>
    </div>

    <div class="mt-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th data-translate="category">{{ __('messages.category') }}</th>
                    <th data-translate="count">{{ __('messages.count') }}</th>
                    <th data-translate="percent">{{ __('messages.percent') }} %</th>
                </tr>
            </thead>
            <tbody id="statTableBody"></tbody>
        </table>
    </div>
</div>

<script>
    let chartInstance = null;
    let chartData = [];

    function updateSubcategories() {
        const sectorType = document.getElementById('sector_type');
        const subcategory = document.getElementById('subcategory');
        const extraSubcategory = document.getElementById('extra_subcategory');
        const extraDiv = document.getElementById('extra_div');
        const statTypeDiv = document.getElementById('stat_type_div');
        const statModeDiv = document.getElementById('stat_mode_div');

        if (!sectorType || !subcategory || !extraSubcategory || !extraDiv || !statTypeDiv || !statModeDiv) return;

        const type = sectorType.value;
        if (!window.translations || !window.translations.choose || window.translations.choose === 'unifed') {
            console.warn('Translation for "choose" is invalid, using fallback');
            subcategory.innerHTML = `<option value="">اختر</option>`;
            extraSubcategory.innerHTML = `<option value="">اختر</option>`;
        } else {
            subcategory.innerHTML = `<option value="">${window.translations.choose}</option>`;
            extraSubcategory.innerHTML = `<option value="">${window.translations.choose}</option>`;
        }
        extraDiv.style.display = 'none';
        statTypeDiv.style.display = 'block';
        statModeDiv.style.display = 'none';

        let options = [];
        if (type === 'الخاص') {
            options = [
                { value: 'الإنساني', key: 'humanitarian' },
                { value: 'السكني', key: 'residential' },
                { value: 'الصناعي', key: 'industrial' }
            ];
        } else if (type === 'الحكومي') {
            options = [
                { value: 'تعليمي', key: 'educational' },
                { value: 'صحي', key: 'health' },
                { value: 'ترفيهي', key: 'recreational' },
                { value: 'ديني', key: 'religious' },
                { value: 'أمني', key: 'security' }
            ];
        }

        options.forEach(opt => {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = window.translations[opt.key] || opt.value;
            subcategory.appendChild(option);
        });
    }

    function updateExtraSubcategory() {
        const subcategory = document.getElementById('subcategory');
        const extraSubcategory = document.getElementById('extra_subcategory');
        const extraDiv = document.getElementById('extra_div');
        const statModeDiv = document.getElementById('stat_mode_div');
        const statTypeDiv = document.getElementById('stat_type_div');

        if (!subcategory || !extraSubcategory || !extraDiv || !statModeDiv || !statTypeDiv) return;

        const val = subcategory.value;
        if (!window.translations || !window.translations.all || window.translations.all === 'unifed') {
            console.warn('Translation for "all" is invalid, using fallback');
            extraSubcategory.innerHTML = `<option value="الكل">الكل</option>`;
        } else {
            extraSubcategory.innerHTML = `<option value="الكل">${window.translations.all}</option>`;
        }
        extraDiv.style.display = 'none';
        statModeDiv.style.display = 'none';
        statTypeDiv.style.display = 'block';

        if (val === 'الإنساني') {
            [
                { value: 'شهداء', key: 'martyrs' },
                { value: 'مفقودين', key: 'missing' },
                { value: 'نازحين', key: 'displaced' }
            ].forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.value;
                option.textContent = window.translations[opt.key] || opt.value;
                extraSubcategory.appendChild(option);
            });
            extraDiv.style.display = 'block';
            statModeDiv.style.display = 'block';
            statTypeDiv.style.display = 'none';
        } else if (val === 'ديني') {
            [
                { value: 'مساجد', key: 'mosques' },
                { value: 'كنائس', key: 'churches' },
                { value: 'مقابر', key: 'cemeteries' }
            ].forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.value;
                option.textContent = window.translations[opt.key] || opt.value;
                extraSubcategory.appendChild(option);
            });
            extraDiv.style.display = 'block';
        } else if (val === 'ترفيهي') {
            extraDiv.style.display = 'none';
        }
    }

    function fillTable() {
        const tbody = document.getElementById('statTableBody');
        tbody.innerHTML = '';

        if (!chartData || chartData.length === 0) {
            tbody.innerHTML = `<tr><td colspan="3" class="text-center">${window.translations.no_data_available || 'لا توجد بيانات متاحة'}</td></tr>`;
            return;
        }

        const total = chartData.reduce((sum, item) => sum + item.total, 0);

        chartData.forEach(item => {
            const row = document.createElement('tr');

            const labelCell = document.createElement('td');
            if (!item.label || item.label === 'unifed') {
                console.warn('Invalid label detected:', item.label);
                labelCell.textContent = window.translations.category || 'نوع القطاع';
            } else {
                labelCell.textContent = item.label;
            }
            row.appendChild(labelCell);

            const totalCell = document.createElement('td');
            totalCell.textContent = item.total;
            row.appendChild(totalCell);

            const percentCell = document.createElement('td');
            percentCell.textContent = total > 0 ? ((item.total / total) * 100).toFixed(2) + '%' : '0%';
            row.appendChild(percentCell);

            tbody.appendChild(row);
        });

        if (total > 0) {
            const totalRow = document.createElement('tr');
            totalRow.className = 'table-active';

            const totalLabelCell = document.createElement('td');
            totalLabelCell.textContent = window.translations.total_sum || 'المجموع الكلي';
            totalRow.appendChild(totalLabelCell);

            const totalValueCell = document.createElement('td');
            totalValueCell.textContent = total;
            totalRow.appendChild(totalValueCell);

            const totalPercentCell = document.createElement('td');
            totalPercentCell.textContent = '100%';
            totalRow.appendChild(totalPercentCell);

            tbody.appendChild(totalRow);
        }
    }

    function updateChart(labels, data) {
        if (chartInstance) chartInstance.destroy();
        const ctx = document.getElementById('statChart').getContext('2d');
        const chartType = document.getElementById('chartType').value;

        let options = {
            responsive: true,
            maintainAspectRatio: false
        };

        if (chartType === 'pie') {
            options = {
                ...options,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 10
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                },
                radius: '70%'
            };
        }

        chartInstance = new Chart(ctx, {
            type: chartType,
            data: {
                labels: labels.map(label => label === 'unifed' ? (window.translations.category || 'نوع القطاع') : label),
                datasets: [{
                    label: window.translations.number_of_cases || 'عدد الحالات',
                    data: data,
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#17a2b8', '#fd7e14']
                }]
            },
            options: options
        });
    }

    function updateTable(labels, data, percentages) {
    const tbody = document.getElementById('statTableBody');
    tbody.innerHTML = '';

    const total = data.reduce((sum, value) => sum + value, 0);

    // إضافة صف لكل عنصر
    labels.forEach((label, index) => {
        const row = document.createElement('tr');

        const labelCell = document.createElement('td');
        labelCell.textContent = label || 'غير محدد';
        row.appendChild(labelCell);

        const valueCell = document.createElement('td');
        valueCell.textContent = data[index] || 0;
        row.appendChild(valueCell);

        const percentCell = document.createElement('td');
        const percentValue = percentages && percentages[index] ?
            percentages[index] :
            (total > 0 ? ((data[index] / total) * 100).toFixed(2) : 0);
        percentCell.textContent = percentValue + '%';
        row.appendChild(percentCell);

        tbody.appendChild(row);
    });

    // إضافة صف المجموع الكلي
    if (total > 0 && labels.length > 0) {
        const totalRow = document.createElement('tr');
        totalRow.className = 'table-active fw-bold';

        const totalLabelCell = document.createElement('td');
        totalLabelCell.textContent = 'المجموع الكلي';
        totalRow.appendChild(totalLabelCell);

        const totalValueCell = document.createElement('td');
        totalValueCell.textContent = total;
        totalRow.appendChild(totalValueCell);

        const totalPercentCell = document.createElement('td');
        totalPercentCell.textContent = '100%';
        totalRow.appendChild(totalPercentCell);

        tbody.appendChild(totalRow);
    } else {
        // إذا لم توجد بيانات
        const noDataRow = document.createElement('tr');
        const noDataCell = document.createElement('td');
        noDataCell.colSpan = 3;
        noDataCell.className = 'text-center text-muted';
        noDataCell.textContent = 'لا توجد بيانات متاحة';
        noDataRow.appendChild(noDataCell);
        tbody.appendChild(noDataRow);
    }
}

    document.getElementById('statForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const postData = {
            stat_type: document.getElementById('stat_type').value,
            sector_type: document.getElementById('sector_type').value,
            subcategory: document.getElementById('subcategory').value,
            extra_subcategory: document.getElementById('extra_subcategory').value,
            stat_mode: document.getElementById('stat_mode').value
        };

        fetch("{{ route('statistics.filter') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(postData)
        })
        .then(response => {
            if (!response.ok) throw new Error(window.translations.network_error || 'خطأ في الشبكة');
            return response.json();
        })
        .then(data => {
            console.log('API Response:', data); // لتتبع البيانات
            if (!data.labels || !data.data) throw new Error(window.translations.invalid_data_format || 'تنسيق بيانات غير صالح');
            updateTable(data.labels, data.data);
            updateChart(data.labels, data.data);
        })
        .catch(error => {
            console.error('Error:', error);
            alert(`${window.translations.fetch_error || 'حدث خطأ أثناء جلب البيانات'}: ${error.message}`);
        });
    });

    document.getElementById('stat_type').addEventListener('change', function() {
        if (this.value === 'unifed' || !this.value) {
            console.warn('Invalid stat_type selected:', this.value);
            this.value = '';
        }
    });

    document.getElementById('exportCsv').addEventListener('click', function() {
        const form = document.getElementById('statForm');
        const formData = new FormData(form);

        const exportBtn = this;
        exportBtn.disabled = true;
        exportBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${window.translations.exporting || 'جاري التصدير...'}`;

        fetch("{{ route('statistics.export.csv') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(response => {
            if (!response.ok) return response.json().then(err => { throw err; });
            return response.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${window.translations.csv_report || 'إحصائيات_جدول_بيانات'}_${new Date().toLocaleDateString('ar-EG')}.csv`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();
        })
        .catch(error => {
            console.error('Error:', error);
            alert(error.message || window.translations.export_error || 'حدث خطأ أثناء التصدير');
        })
        .finally(() => {
            exportBtn.disabled = false;
            exportBtn.innerHTML = `<i class="fas fa-file-csv"></i> ${window.translations.export_csv || 'تصدير كـ CSV'}`;
        });
    });

   document.getElementById('exportPdfBtn').addEventListener('click', async function() {
    const btn = this;
    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = `<span class="btn-loading-content"><i class="fas fa-spinner fa-spin"></i> جاري التصدير...</span>`;
    btn.classList.add('loading');

    const overlay = document.createElement('div');
    overlay.className = 'pdf-export-overlay';
    overlay.innerHTML = `
        <div class="pdf-export-modal">
            <div class="pdf-icon"><i class="fas fa-file-pdf"></i></div>
            <h4>جاري إنشاء التقرير الإحصائي</h4>
            <p id="progressText">الرجاء الانتظار، هذه العملية قد تستغرق بعض الوقت...</p>
            <div class="progress-container"><div id="progressBar" class="progress-bar"></div></div>
            <p class="estimated-time">(الوقت المتوقع: 10-20 ثانية)</p>
        </div>
    `;
    document.body.appendChild(overlay);

    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += Math.random() * 10 + 5;
        if (progress > 85) progress = 85;
        updateProgress(progress);
    }, 500);

    try {
        const formData = new FormData(document.getElementById('statForm'));
        const response = await fetch("{{ route('statistics.export.pdf') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        });

        clearInterval(progressInterval);
        updateProgress(100);

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'حدث خطأ غير متوقع');
        }

        const blob = await response.blob();
        handleDownload(blob);

    } catch (error) {
        alert(error.message);
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
        btn.classList.remove('loading');
        overlay.remove();
    }
});



    function updateProgress(progress) {
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');

        progressBar.style.width = `${progress}%`;

        if (progress < 30) progressText.textContent = window.translations.preparing_data || 'جاري تجهيز البيانات...';
        else if (progress < 60) progressText.textContent = window.translations.creating_report_progress || 'جاري إنشاء التقرير...';
        else if (progress < 90) progressText.textContent = window.translations.loading_file || 'جاري تحميل الملف...';
        else progressText.textContent = window.translations.preparing_for_download || 'جاري إعداد التقرير للتحميل...';
    }

    function handleDownload(blob) {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;

        const hijriDate = new Intl.DateTimeFormat('ar-u-ca-islamic', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date());

        a.download = `${window.translations.pdf_report || 'التقرير_الإحصائي'}_${hijriDate.replace(/ /g, '_')}.pdf`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);

        showToast(window.translations.export_success || 'تم تصدير التقرير بنجاح', 'success');
    }

    function handleError(error) {
        console.error('Export Error:', error);

        const errorMessages = {
            'No data available': window.translations.no_data_available || 'لا توجد بيانات متاحة للتصدير حسب المعايير المحددة',
            'Server Error': window.translations.server_error || 'خطأ في الخادم، الرجاء المحاولة لاحقًا'
        };

        const userMessage = errorMessages[error.message] || `${window.translations.export_error || 'حدث خطأ أثناء تصدير التقرير'}: ${error.message}`;
        showToast(userMessage, 'error');
    }

    function cleanup(btn, originalText, overlay) {
        btn.disabled = false;
        btn.innerHTML = originalText;
        btn.classList.remove('loading');

        if (overlay && document.body.contains(overlay)) {
            setTimeout(() => {
                overlay.style.opacity = '0';
                setTimeout(() => {
                    document.body.removeChild(overlay);
                }, 300);
            }, 500);
        }
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `export-toast export-toast-${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }, 100);
    }

    document.getElementById('chartType').addEventListener('change', function() {
        if (chartInstance && chartData.length > 0) {
            updateChart(chartData.map(e => e.label), chartData.map(e => e.total));
        }
    });
</script>
@endsection
