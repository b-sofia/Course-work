@extends('layouts.main.index')
@section('container')
<nav class="mb-4">
    <a href="/materi" class="text-primary">← Назад</a>
</nav>
<h2 class="mb-4">Теория</h2>
<div class="row">
    @foreach($teori as $item)
    <div class="col-md-4 mb-4">
        <div class="card" onclick="location.href='/materi/show/{{ $item->id }}'" style="cursor:pointer">
            <div class="card-body">
                <h5>{{ $item->title }}</h5>
                <p class="text-muted">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                <button class="btn btn-primary mt-2">Читать →</button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@if($teori->isEmpty())
<p class="text-center">Нет материалов в этой категории</p>
@endif
@endsection