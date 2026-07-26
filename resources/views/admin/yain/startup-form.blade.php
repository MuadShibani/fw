@extends('layouts.admin')
@section('title', $item ? 'Edit Startup' : 'Add Startup')
@section('page-title', $item ? 'Edit Startup' : 'Add Startup')
@section('content')
<div class="admin-panel">
    <form action="{{ $item ? '/admin/yain/startups/'.$item->id : '/admin/yain/startups' }}" method="POST" id="startupForm">
        @csrf
        @if($item) @method('PUT') @endif
        <div class="form-grid-2">
            <div class="form-group">
                <label>Name (English) *</label>
                <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" class="form-input" required>
            </div>
            <div class="form-group">
                <label>Name (Arabic)</label>
                <input type="text" name="name_ar" value="{{ old('name_ar', $item->name_ar ?? '') }}" class="form-input" dir="rtl">
            </div>
            <div class="form-group">
                <label>Sector (English) *</label>
                <input type="text" name="sector" value="{{ old('sector', $item->sector ?? '') }}" class="form-input" placeholder="Fintech, AgriTech..." required>
            </div>
            <div class="form-group">
                <label>Sector (Arabic)</label>
                <input type="text" name="sector_ar" value="{{ old('sector_ar', $item->sector_ar ?? '') }}" class="form-input" dir="rtl" placeholder="تقنية مالية، تقنية زراعية...">
            </div>
            <div class="form-group">
                <label>Stage (English) *</label>
                <select name="stage" class="form-input" required>
                    @foreach(['Pre-Seed','Seed','Series A','Bootstrapped'] as $stage)
                    <option value="{{ $stage }}" {{ old('stage', $item->stage ?? '') === $stage ? 'selected' : '' }}>{{ $stage }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Stage (Arabic)</label>
                <select name="stage_ar" class="form-input" dir="rtl">
                    <option value="">اختر المرحلة</option>
                    @foreach(['ما قبل التأسيس','مرحلة البذرة','السلسلة أ','تمويل ذاتي'] as $stageAr)
                    <option value="{{ $stageAr }}" {{ old('stage_ar', $item->stage_ar ?? '') === $stageAr ? 'selected' : '' }}>{{ $stageAr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Founder Name (English)</label>
                <input type="text" name="founder_name" value="{{ old('founder_name', $item->founder_name ?? '') }}" class="form-input">
            </div>
            <div class="form-group">
                <label>Founder Name (Arabic)</label>
                <input type="text" name="founder_name_ar" value="{{ old('founder_name_ar', $item->founder_name_ar ?? '') }}" class="form-input" dir="rtl">
            </div>
        </div>
        <div class="mt-4">
            <x-image-upload name="logo_url" label="Company Logo *" :value="old('logo_url', $item->logo_url ?? '')" :required="true" />
        </div>

        <div class="mt-4">
            <x-quill-editor name="description_en" label="Description (English)" :value="old('description_en', $item->description_en ?? '')" :required="true" />
            <x-quill-editor name="description_ar" label="Description (Arabic)" :value="old('description_ar', $item->description_ar ?? '')" :required="true" dir="rtl" />
        </div>

        <div class="form-actions">
            <a href="/admin/yain" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $item ? 'Update' : 'Add' }} Startup</button>
        </div>
    </form>
</div>
@endsection
