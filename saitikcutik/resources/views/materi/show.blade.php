@extends('layouts.main.index')
@section('container')
@section('style')
<style>
    .materi-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 24px 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .materi-content {
        line-height: 1.8;
        font-size: 1.1rem;
        color: #333333;
    }
    .materi-content p {
        margin-bottom: 1.2rem;
    }
    .article-card {
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.08);
    }
</style>
@endsection

@php
    $categoryNames = [
        'teori' => 'Теория',
        'materi' => 'Материалы',
        'praktik' => 'Практика'
    ];
    $currentCategoryName = $categoryNames[$category] ?? ucfirst($category);
@endphp

<nav aria-label="breadcrumb" class="navbreadcrumb mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/materi" class="text-primary">Обучение</a></li>
        <li class="breadcrumb-item"><a href="/materi/{{ $category }}" class="text-primary">{{ $currentCategoryName }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $materi->title }}</li>
    </ol>
</nav>

<div class="card article-card shadow-sm mb-4">
    <div class="card-body p-4 p-md-5">
        <h1 class="card-title fw-bold mb-4" style="color: #2b2b2b;">{{ $materi->title }}</h1>
        
        @if($materi->image)
        <div class="mb-4 text-center">
            <img src="@if(Storage::disk('public')->exists($materi->image)) {{ asset('storage/'. $materi->image) }} @else {{ asset('assets/img/'. $materi->image) }} @endif" 
                 style="max-width: 100%; max-height: 500px; object-fit: cover; border-radius: 12px;" 
                 alt="{{ $materi->title }}">
        </div>
        @endif
        
        <div class="materi-content">
            {!! $materi->content !!}
        </div>
        
        <div class="mt-5 pt-3 border-top">
            <button onclick="window.location.href='/materi/{{ $category }}'" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Назад к списку
            </button>
        </div>
    </div>
</div>
@endsection