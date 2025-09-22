@extends('layouts.app')

@section('title', __('messages.support_title'))

@section('content')
<div class="container">
    <div class="support-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h2 class="text-center mb-4" data-translate="support_center">{{ __('messages.support_center') }}</h2>

        <!-- FAQs -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0" data-translate="faqs">{{ __('messages.faqs') }}</h5>
            </div>
            <div class="card-body">
                @for($i = 1; $i <= 9; $i++)
                    <div class="faq-item">
                        <div class="faq-header" onclick="toggleFAQ(this)">
                            <h6>
                                <span data-translate="faq_q{{ $i }}">{{ __('messages.faq_q' . $i) }}</span>
                                <span class="faq-icon">&#9660;</span>
                            </h6>
                        </div>
                        <div class="faq-body">
                            <p data-translate="faq_a{{ $i }}">{{ __('messages.faq_a' . $i) }}</p>
                            @if($i === 4)
                                <ul>
                                    <li data-translate="sector_residential">{{ __('messages.sector_residential') }}</li>
                                    <li data-translate="sector_health">{{ __('messages.sector_health') }}</li>
                                    <li data-translate="sector_education">{{ __('messages.sector_education') }}</li>
                                    <li data-translate="sector_industry">{{ __('messages.sector_industry') }}</li>
                                    <li data-translate="sector_entertainment">{{ __('messages.sector_entertainment') }}</li>
                                    <li data-translate="sector_security">{{ __('messages.sector_security') }}</li>
                                    <li data-translate="sector_religious">{{ __('messages.sector_religious') }}</li>
                                    <li data-translate="sector_humanitarian">{{ __('messages.sector_humanitarian') }}</li>
                                </ul>
                            @endif
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Contact Section -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0" data-translate="contact_us">{{ __('messages.contact_us') }}</h5>
            </div>
            <div class="card-body">
                <p data-translate="contact_intro">{{ __('messages.contact_intro') }}</p>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <div class="social-icon">
                            <i class="bi bi-envelope"></i>
                            <strong data-translate="email">{{ __('messages.email') }}:</strong>
                            <a href="mailto:daraproject1@gmail.com">daraproject1@gmail.com</a>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="social-icon">
                            <i class="bi bi-instagram"></i>
                            <strong data-translate="instagram">{{ __('messages.instagram') }}:</strong>
                            <a href="https://www.instagram.com/daraproject1" target="_blank">@daraproject1</a>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="social-icon">
                            <i class="bi bi-facebook"></i>
                            <strong data-translate="facebook">{{ __('messages.facebook') }}:</strong>
                            <a href="https://www.facebook.com/profile.php?id=61579003628066" target="_blank">DARA Project</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Toggle FAQ with slide effect
    function toggleFAQ(element) {
    const body = element.nextElementSibling;
    const icon = element.querySelector('.faq-icon');

    if (body.classList.contains('show')) {
        // إغلاق السؤال
        body.style.height = body.scrollHeight + 'px';
        requestAnimationFrame(() => body.style.height = '0');
        body.addEventListener('transitionend', function cleanup() {
            body.classList.remove('show');
            body.style.height = '';
            body.removeEventListener('transitionend', cleanup);
        });
        icon.innerHTML = '&#9660;'; // سهم للأسفل
    } else {
        // فتح السؤال
        body.classList.add('show');
        body.style.height = '0';
        requestAnimationFrame(() => body.style.height = body.scrollHeight + 'px');
        body.addEventListener('transitionend', function cleanup() {
            body.style.height = '';
            body.removeEventListener('transitionend', cleanup);
        });
        icon.innerHTML = '&#9650;'; // سهم للأعلى
    }
}


    // Dynamic translation on language change
    document.addEventListener('languageChanged', function(e) {
        const translations = e.detail.translations;
        const locale = e.detail.locale;

        document.querySelectorAll('[data-translate]').forEach(element => {
            const key = element.getAttribute('data-translate');
            if (translations[key]) {
                element.textContent = translations[key];
            }
        });

        // Adjust text alignment
        document.querySelectorAll('.support-container').forEach(el => {
            el.style.textAlign = locale === 'ar' ? 'right' : 'left';
        });
    });
</script>


@endsection


@section('styles')
    <style>
        .support-container {
            margin: 30px auto;
            max-width: 900px;
            direction: rtl;
        }

        .card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .faq-item {
            margin-bottom: 15px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .faq-header {
            background-color: #1A4A6B;
            color: white;
            padding: 15px 20px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s;
            border-radius: 10px;
        }

        .faq-header:hover {
            background-color: #153A55;
        }

        .faq-body {
            padding: 15px 20px;
            background-color: #ffffff;
            display: none;
            transition: all 0.3s ease;
        }

        .faq-icon {
            font-size: 1.3rem;
            transition: transform 0.3s;
        }

        .faq-header.active .faq-icon {
            transform: rotate(45deg);
        }

        .list-unstyled a {
            color: #1A4A6B;
            text-decoration: none;
        }

        .list-unstyled a:hover {
            text-decoration: underline;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .social-icon-svg {
            fill: currentColor;
        }

         .faq-body {
          overflow: hidden;
          height: 0;
          transition: height 0.3s ease;
       }
        .faq-body.show {
        /* height is set dynamically via JS */
         }
       .faq-icon {
          float: right;
          transition: transform 0.3s ease;
        }
    </style>
@endsection

@section('chart-script')
    <script>
        function toggleFAQ(header) {
            const body = header.nextElementSibling;
            const icon = header.querySelector('.faq-icon');
            if (body.style.display === 'block') {
                body.style.display = 'none';
                header.classList.remove('active');
            } else {
                document.querySelectorAll('.faq-body').forEach(faqBody => {
                    faqBody.style.display = 'none';
                });
                document.querySelectorAll('.faq-header').forEach(faqHeader => {
                    faqHeader.classList.remove('active');
                });
                body.style.display = 'block';
                header.classList.add('active');
            }
        }
    </script>
@endsection
