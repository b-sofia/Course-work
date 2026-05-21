@extends('layouts.main.index')
@section('container')
@section('style')
<style>
    .materi-card {
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.08);
    }
    .materi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
    }
    .materi-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
</style>
@endsection

<nav aria-label="breadcrumb" class="navbreadcrumb mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/materi" class="text-primary">Обучение</a></li>
        <li class="breadcrumb-item active">Практика</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Практика</h2>
        <p class="text-muted mb-0">Выполняйте практические задания</p>
    </div>
    <a href="/materi" class="btn btn-link text-decoration-none"><i class='bx bx-left-arrow-alt'></i> Назад к разделам</a>
</div>

<div class="row">
    @foreach($praktik as $item)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card materi-card" onclick="window.location.href='/materi/praktik/{{ $item->id }}'">
            @if($item->image)
            <img src="@if(Storage::disk('public')->exists($item->image)) {{ asset('storage/'. $item->image) }} @else {{ asset('assets/img/'. $item->image) }} @endif" 
                 class="materi-image" 
                 alt="{{ $item->title }}">
            @endif
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title fw-bold text-dark mb-2">{{ $item->title }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit(strip_tags($item->content), 120) }}</p>
                </div>
                <button class="btn btn-primary btn-sm mt-3 align-self-start">Читать →</button>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($praktik->isEmpty())
<div class="text-center py-5">
    <i class='bx bx-info-circle fs-1 text-muted'></i>
    <p class="mt-3 text-muted">Практические материалы пока не добавлены</p>
</div>
@endif

@endsection