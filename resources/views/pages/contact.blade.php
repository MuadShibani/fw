@extends('layouts.app')
@section('title', $lang === 'ar' ? 'تواصل معنا' : 'Contact Us')

@section('content')

@include('partials.page-hero', ['fallbackBg' => '#524037'])

<section class="section">
    <div class="container">
        <div class="contact-layout">

            {{-- Form --}}
            <div class="contact-form-wrap">
                <h2 class="section-title mb-6">{{ $lang === 'en' ? 'Send a Message' : 'أرسل رسالة' }}</h2>

                @if (session('success'))
                    <div class="alert alert-success mb-6">
                        ✅ {{ $lang === 'en' ? 'Your message has been sent successfully!' : 'تم إرسال رسالتك بنجاح!' }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error mb-6">
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="/contact" method="POST" class="contact-form">
                    @csrf
                    {{-- Honeypot to catch bots --}}
                    <div style="display:none;">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" value="">
                    </div>
                    <input type="hidden" name="recaptcha_token" id="recaptcha_token">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">{{ $lang === 'en' ? 'First Name' : 'الاسم الأول' }} *</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                                   class="form-input @error('first_name') is-invalid @enderror" required>
                            @error('first_name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name">{{ $lang === 'en' ? 'Last Name' : 'اسم العائلة' }} *</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                                   class="form-input @error('last_name') is-invalid @enderror" required>
                            @error('last_name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">{{ $lang === 'en' ? 'Email Address' : 'البريد الإلكتروني' }} *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-input @error('email') is-invalid @enderror" required>
                        @error('email')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="message">{{ $lang === 'en' ? 'Message' : 'الرسالة' }} *</label>
                        <textarea id="message" name="message" rows="6"
                                  class="form-input @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                        @error('message')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">
                        {{ $lang === 'en' ? 'Send Message' : 'إرسال' }}
                    </button>
                </form>
            </div>

            {{-- Info --}}
            <div class="contact-info-wrap">
                <h2 class="section-title mb-6">{{ $lang === 'en' ? 'Get in Touch' : 'تواصل معنا' }}</h2>
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">📍</div>
                        <div>
                            <h4>{{ $lang === 'en' ? 'Address' : 'العنوان' }}</h4>
                            <p>{{ $lang === 'en' ? 'Inma, Aden, Yemen' : 'إنما، عدن، اليمن' }}</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">✉️</div>
                        <div>
                            <h4>{{ $lang === 'en' ? 'Email' : 'البريد الإلكتروني' }}</h4>
                            <p><a href="mailto:wathba@deeproot.consulting">wathba@deeproot.consulting</a></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">🕐</div>
                        <div>
                            <h4>{{ $lang === 'en' ? 'Office Hours' : 'ساعات العمل' }}</h4>
                            <p>{{ $lang === 'en' ? 'Sun – Thu: 8:00 AM – 4:00 PM' : 'الأحد – الخميس: 8:00 صباحاً – 4:00 مساءً' }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
@if(config('services.recaptcha.site_key'))
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('.contact-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                grecaptcha.ready(function() {
                    grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'submit'}).then(function(token) {
                        document.getElementById('recaptcha_token').value = token;
                        form.submit();
                    });
                });
            });
        }
    });
</script>
@endif
@endpush
