@extends('layouts.main.index')
@section('container')
@section('style')
<style>
    .category-card {
        cursor: pointer;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        text-align: center;
        padding: 40px 20px;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.08);
        background: #ffffff;
    }
    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.08);
    }
    .category-icon {
        font-size: 54px;
        margin-bottom: 20px;
        display: inline-block;
        padding: 15px;
        border-radius: 50px;
        background: rgba(33, 156, 8, 0.05);
        line-height: 1;
    }
    .category-card h4 {
        font-weight: 600;
        color: #2b2b2b;
    }
</style>
@endsection

<nav aria-label="breadcrumb" class="navbreadcrumb mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/" class="text-primary">Главная</a></li>
        <li class="breadcrumb-item active">Обучение</li>
    </ol>
</nav>

<div class="row">
    <div class="col-12 text-center mb-5">
        <h2 class="fw-bold mb-2">Обучение</h2>
        <p class="text-muted fs-5">Выберите интересующий вас раздел для начала работы</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-4 mb-4">
        <div class="card category-card h-100" onclick="window.location.href='/materi/teori'">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <div class="category-icon">
                        <i class='bx bx-book-open' style="color: #219c08;"></i>
                    </div>
                    <h4 class="mb-3">Теория</h4>
                    <p class="text-muted-custom text-muted px-2">Изучайте теоретические основы, концепции и лекционные материалы.</p>
                </div>
                <div>
                    <button class="btn btn-outline-primary w-100 mt-3">Открыть раздел</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card category-card h-100" onclick="window.location.href='/materi/materi'">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <div class="category-icon">
                        <i class='bx bx-file-blank' style="color: #219c08;"></i>
                    </div>
                    <h4 class="mb-3">Материалы</h4>
                    <p class="text-muted-custom text-muted px-2">Полезные файлы, документация, шпаргалки и дополнительные ресурсы.</p>
                </div>
                <div>
                    <button class="btn btn-outline-primary w-100 mt-3">Открыть раздел</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card category-card h-100" onclick="window.location.href='/materi/praktik'">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <div class="category-icon">
                        <i class='bx bx-task' style="color: #219c08;"></i>
                    </div>
                    <h4 class="mb-3">Практика</h4>
                    <p class="text-muted-custom text-muted px-2">Выполняйте интерактивные задачи, кейсы и практические упражнения.</p>
                </div>
                <div>
                    <button class="btn btn-outline-primary w-100 mt-3">Открыть раздел</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection