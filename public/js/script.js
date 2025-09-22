// Toggle Sidebar
document.querySelector('.sidebar').addEventListener('click', function(e) {
    if (window.innerWidth <= 768) {
        this.classList.toggle('open');
    }
});

// Toggle Notifications
document.querySelector('.notification-bell').addEventListener('click', function(e) {
    const dropdown = this.querySelector('.dropdown-menu');
    dropdown.classList.toggle('hidden');
    e.stopPropagation();
});

document.addEventListener('click', function(e) {
    const dropdown = document.querySelector('.dropdown-menu');
    if (!dropdown.contains(e.target) && !e.target.closest('.notification-bell')) {
        dropdown.classList.add('hidden');
    }
});

// Chart
const ctx = document.getElementById('reportsChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو'],
        datasets: [{
            label: 'عدد البلاغات',
            data: [65, 59, 80, 81, 56],
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});

// Search Functionality
document.getElementById('search').addEventListener('input', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#reports-table tr');
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
function setDashboardContent(role) {
    const content = document.querySelector('.content');
    content.innerHTML = ''; // مسح المحتوى الحالي
    let html = '';
    if (role === 'admin') {
        html = `
            <div class="row grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-blue-500"><i class="bi bi-file-earmark-text text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">1,248</div><div class="title text-gray-600">إجمالي البلاغات</div></div>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-green-500"><i class="bi bi-check-circle text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">856</div><div class="title text-gray-600">بلاغات معالجة</div></div>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-yellow-500"><i class="bi bi-clock text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">392</div><div class="title text-gray-600">بلاغات قيد الانتظار</div></div>
                </div>
            </div>
            <div class="card bg-white p-6 rounded-lg shadow-lg">
                <div class="card-header flex justify-between items-center"><h5 class="text-xl font-bold text-gray-800">أحدث البلاغات المعدلة</h5><input type="text" id="search" placeholder="ابحث..." class="border rounded-lg p-2"></div>
                <div class="card-body mt-4"><table class="table w-full table-hover"><thead><tr class="bg-gray-100"><th>رقم البلاغ</th><th>نوع الضرر</th><th>التاريخ</th><th>الحالة</th><th>الإجراءات</th></tr></thead><tbody id="reports-table"><tr><td>DR-2023-1056</td><td>سكني</td><td>15/10/2023</td><td><span class="badge bg-success px-2 py-1 rounded">مكتمل</span></td><td><button class="btn btn-sm btn-outline-primary">عرض</button></td></tr></tbody></table></div>
            </div>
            <div class="mt-6"><canvas id="reportsChart" height="100"></canvas></div>
        `;
    } else if (role === 'stakeholder') {
        html = `
            <div class="row grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-blue-500"><i class="bi bi-file-earmark-text text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">1,248</div><div class="title text-gray-600">إجمالي البلاغات</div></div>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-green-500"><i class="bi bi-check-circle text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">856</div><div class="title text-gray-600">بلاغات معالجة</div></div>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-yellow-500"><i class="bi bi-clock text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">392</div><div class="title text-gray-600">بلاغات قيد الانتظار</div></div>
                </div>
            </div>
            <div class="card bg-white p-6 rounded-lg shadow-lg">
                <div class="card-header flex justify-between items-center"><h5 class="text-xl font-bold text-gray-800">أحدث التقارير</h5><input type="text" id="search" placeholder="ابحث..." class="border rounded-lg p-2"></div>
                <div class="card-body mt-4"><table class="table w-full table-hover"><thead><tr class="bg-gray-100"><th>رقم التقرير</th><th>النوع</th><th>التاريخ</th><th>الحالة</th><th>الإجراءات</th></tr></thead><tbody id="reports-table"><tr><td>R-2023-1056</td><td>تحليل قطاعي</td><td>15/10/2023</td><td><span class="badge bg-success px-2 py-1 rounded">مكتمل</span></td><td><button class="btn btn-sm btn-outline-primary">عرض</button></td></tr></tbody></table></div>
            </div>
            <div class="mt-6"><canvas id="reportsChart" height="100"></canvas></div>
        `;
    } else if (role === 'user') {
        html = `
            <div class="row grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-blue-500"><i class="bi bi-file-earmark-text text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">1,248</div><div class="title text-gray-600">إجمالي البلاغات</div></div>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-green-500"><i class="bi bi-check-circle text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">856</div><div class="title text-gray-600">بلاغات معالجة</div></div>
                </div>
                <div class="stat-card bg-white p-6 rounded-lg shadow-lg flex items-center space-x-4">
                    <div class="icon text-yellow-500"><i class="bi bi-clock text-3xl"></i></div>
                    <div><div class="count text-2xl font-bold text-gray-800">392</div><div class="title text-gray-600">بلاغات قيد الانتظار</div></div>
                </div>
            </div>
            <div class="card bg-white p-6 rounded-lg shadow-lg">
                <div class="card-header flex justify-between items-center"><h5 class="text-xl font-bold text-gray-800">أحدث البلاغات</h5><input type="text" id="search" placeholder="ابحث..." class="border rounded-lg p-2"></div>
                <div class="card-body mt-4"><table class="table w-full table-hover"><thead><tr class="bg-gray-100"><th>رقم البلاغ</th><th>نوع الضرر</th><th>التاريخ</th><th>الحالة</th><th>الإجراءات</th></tr></thead><tbody id="reports-table"><tr><td>DR-2023-1056</td><td>سكني</td><td>15/10/2023</td><td><span class="badge bg-success px-2 py-1 rounded">مكتمل</span></td><td><button class="btn btn-sm btn-outline-primary">عرض</button></td></tr></tbody></table></div>
            </div>
            <div class="mt-6"><canvas id="reportsChart" height="100"></canvas></div>
        `;
    }
    content.innerHTML = html;
    // إعادة تهيئة الرسم البياني والبحث
    initChart();
    document.getElementById('search').addEventListener('input', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#reports-table tr');
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
}

function initChart() {
    const ctx = document.getElementById('reportsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو'],
            datasets: [{
                label: 'عدد البلاغات',
                data: [65, 59, 80, 81, 56],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
}

// تحديد الدور بشكل افتراضي (يمكن تغييره لاحقًا عبر الـ Backend)
setDashboardContent('admin');
