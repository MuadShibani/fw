@extends('layouts.app')
@section('title', $page->{'title_'.$lang})

@section('content')
@php
    $cf = $page->custom_fields ?? [];
    $isRTL = $lang === 'ar';
@endphp

<section class="page-hero" @if($page->image_url) style="background-image:url('{{ $page->image_url }}');background-size:cover;" @else style="background-color:#A2C59A;color:#524037;" @endif>
    <div class="container">
        <h1 class="page-hero-title">{{ $page->{'title_'.$lang} }}</h1>
        <p class="page-hero-subtitle">{{ $page->{'subtitle_'.$lang} }}</p>
    </div>
</section>

<section class="section">
    <div class="container prose-content">
        {!! \App\Support\Content::format($page->{'content_'.$lang}) !!}
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">{{ $cf['championsTitle'][$lang] ?? ($lang==='en'?'Our Champions':'أبطالنا') }}</h2>
            <p class="section-subtitle">{{ $cf['championsSubtitle'][$lang] ?? '' }}</p>
        </div>
        <div class="investors-grid">
            @forelse ($investors as $investor)
                <div class="investor-card">
                    <img src="{{ $investor->image_url }}" alt="{{ $investor->{'name_'.$lang} }}" class="investor-img" loading="lazy">
                    <div class="investor-info">
                        <h3>{{ $investor->{'name_'.$lang} }}</h3>
                        <p class="investor-role">{{ $investor->{'role_'.$lang} }}</p>
                        <div class="investor-bio prose-content">{!! \App\Support\Content::format($investor->{'bio_'.$lang}) !!}</div>
                        <div class="investor-social">
                            @if ($investor->linkedin_url)<a href="{{ $investor->linkedin_url }}" target="_blank">LinkedIn</a>@endif
                            @if ($investor->twitter_url)<a href="{{ $investor->twitter_url }}" target="_blank">Twitter</a>@endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty-state">{{ $lang==='en'?'No investors listed.':'لا يوجد مستثمرون.' }}</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <a href="https://enterprise-readiness-navigator.ai.studio/" target="_blank" rel="noopener" class="assessment-banner">
            <div>
                <span class="assessment-banner-kicker">{{ $lang==='en' ? 'Assessment Tool' : 'أداة التقييم' }}</span>
                <h2>{{ $lang==='en' ? 'Enterprise Readiness Navigator' : 'مؤشر جاهزية المؤسسات' }}</h2>
                <p>{{ $lang==='en' ? 'Assess your company readiness and identify the next steps for growth and investment.' : 'قيّم جاهزية شركتك وحدد الخطوات التالية للنمو والاستثمار.' }}</p>
            </div>
            <span class="assessment-banner-action">{{ $lang==='en' ? 'Start Assessment' : 'ابدأ التقييم' }} {{ $isRTL ? '←' : '→' }}</span>
        </a>

        <div class="section-header">
            <h2 class="section-title">{{ $cf['portfolioTitle'][$lang] ?? ($lang==='en' ? "Companies' Profile" : 'بطاقة الشركات') }}</h2>
            <p class="section-subtitle">{{ $cf['portfolioSubtitle'][$lang] ?? '' }}</p>
        </div>
        <div class="company-profile-grid">
            @forelse ($startups as $startup)
                @php
                    $stageTranslations = [
                        'Pre-Seed' => 'ما قبل التأسيس',
                        'Seed' => 'مرحلة البذرة',
                        'Series A' => 'السلسلة أ',
                        'Bootstrapped' => 'تمويل ذاتي',
                    ];
                    $startupName = $lang === 'ar' && $startup->name_ar ? $startup->name_ar : $startup->name;
                    $startupSector = $lang === 'ar' && $startup->sector_ar ? $startup->sector_ar : $startup->sector;
                    $startupStage = $lang === 'ar' ? ($startup->stage_ar ?: ($stageTranslations[$startup->stage] ?? $startup->stage)) : $startup->stage;
                    $startupFounder = $lang === 'ar' && $startup->founder_name_ar ? $startup->founder_name_ar : $startup->founder_name;
                @endphp
                <article class="company-card">
                    <div class="company-card-photo">
                        <img src="{{ $startup->logo_url }}" alt="{{ $startupName }}" loading="lazy">
                    </div>
                    <h3 class="company-card-name">{{ $startupName }}</h3>
                    <div class="company-card-chips">
                        <span class="chip chip-sector">{{ $startupSector }}</span>
                        <span class="chip chip-stage chip-stage-{{ strtolower(str_replace([' ','-','/'],'-',$startup->stage)) }}">{{ $startupStage }}</span>
                    </div>
                    <div class="company-card-desc prose-content">{!! \App\Support\Content::format($startup->{'description_'.$lang}) !!}</div>
                    @if ($startupFounder)
                        <p class="company-card-founder">👤 {{ $startupFounder }}</p>
                    @endif
                </article>
            @empty
                <p class="empty-state">{{ $lang==='en' ? 'No companies listed.' : 'لا توجد شركات.' }}</p>
            @endforelse
        </div>
    </div>
</section>

@if (!empty($cf['ctaTitle']))
<section class="section section-alt">
    <div class="container text-center">
        <h2 class="section-title">{{ $cf['ctaTitle'][$lang] ?? '' }}</h2>
        <p class="section-subtitle">{{ $cf['ctaSubtitle'][$lang] ?? '' }}</p>
        <div class="mt-8 flex gap-4 justify-center flex-wrap">
            @if(!empty($cf['investor_join_link']))
            <a href="{{ $cf['investor_join_link'] }}" target="_blank" class="btn btn-primary">
                {{ $lang==='en'?'Join as Investor':'انضم كمستثمر' }}
            </a>
            @endif
            @if(!empty($cf['startup_pitch_link']))
            <a href="{{ $cf['startup_pitch_link'] }}" target="_blank" class="btn btn-outline">
                {{ $lang==='en'?'Pitch Your Startup':'قدّم شركتك' }}
            </a>
            @endif
        </div>
    </div>
</section>
@endif

@include('partials.related-news')
@endsection
