@extends('layouts.main.index')
@section('container')
<nav class="mb-4">
    <a href="javascript:history.back()" class="text-primary">← Назад</a>
</nav>
<div class="card">
    <div class="card-body">
        <h1 class="mb-4">{{ $materi->title }}</h1>
        @if($materi->image)
        <img src="{{ asset('storage/' . $materi->image) }}" class="img-fluid mb-4" style="max-width:100%">
        @endif
        <div>{!! $materi->content !!}</div>
    </div>
</div>
@endsection