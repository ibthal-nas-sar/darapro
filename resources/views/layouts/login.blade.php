<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DARA - تسجيل الدخول</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2E86AB;ه
            --secondary-color: #F18F01;
            --background-color: #F5F5F5;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--background-color);
        }

        .login-container {
            max-width: 500px;
            margin: 5% auto;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header img {
            height: 80px;
            margin-bottom: 15px;
        }

        .login-header h2 {
            color: var(--primary-color);
            font-weight: 700;
        }

        .form-control {
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .btn-login {
            background-color: var(--primary-color);
            color: white;
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #236B8E;
            transform: translateY(-2px);
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .role-selector {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .role-btn {
            padding: 10px 20px;
            border-radius: 8px;
            background: #eee;
            color: #555;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .role-btn.active {
            background: var(--primary-color);
            color: white;
        }

        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <img src="/assets/images/logo.png" alt="DARA Logo">
                <h2>نظام تقييم وتسجيل الأضرار</h2>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="role-selector">
                <div class="role-btn active" data-role="user">مستخدم</div>
                <div class="role-btn" data-role="admin">مسؤول</div>
                <div class="role-btn" data-role="stakeholder">طرف معني</div>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <input type="hidden" name="role" id="selectedRole" value="user">

                <div class="mb-3">
                    <input type="text" class="form-control" name="id_number" placeholder="رقم الهوية" required>
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control" name="password" placeholder="كلمة المرور" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">تذكرني</label>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                </button>

                <div class="login-footer">
                    <a href="{{ route('password.request') }}" style="color: var(--primary-color);">نسيت كلمة المرور؟</a>
                    <span> | </span>
                    <a href="{{ route('register') }}" style="color: var(--primary-color);">إنشاء حساب جديد</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.role-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('selectedRole').value = this.dataset.role;
            });
        });
    </script>
</body>
</html>
