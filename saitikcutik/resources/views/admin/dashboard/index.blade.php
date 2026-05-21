@extends('layouts.main.index')
@section('container')
@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endsection
<div class="row">
  <div class="col-sm-6 col-lg-3 mb-4">
    <div class="card card-border-shadow-primary h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2 pb-1">
          <div class="avatar me-2">
            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-group"></i></span>
          </div>
          <h4 class="ms-1 mb-0">{{ $totalMember }}</h4>
        </div>
        <p class="mb-1 fw-semibold">Всего зарегистрированных</p>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3 mb-4">
    <div class="card card-border-shadow-warning h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2 pb-1">
          <div class="avatar me-2">
            <span class="avatar-initial rounded bg-label-warning"><i class='bx bx-joystick'></i></span>
          </div>
          <h4 class="ms-1 mb-0">{{ $totalQuiz }}</h4>
        </div>
        <p class="mb-1 fw-semibold">Всего викторин</p>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3 mb-4">
    <div class="card card-border-shadow-success h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2 pb-1">
          <div class="avatar me-2">
            <span class="avatar-initial rounded bg-label-success"><i class='bx bx-receipt'></i></span>
          </div>
          <h4 class="ms-1 mb-0">{{ $answersQuiz }}</h4>
        </div>
        <p class="mb-1 fw-semibold">Всего ответов</p>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3 mb-4">
    <div class="card card-border-shadow-info h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2 pb-1">
          <div class="avatar me-2">
            <span class="avatar-initial rounded bg-label-info"><i class='bx bx-conversation'></i></span>
          </div>
          <h4 class="ms-1 mb-0">{{ $threads }}</h4>
        </div>
        <p class="mb-1 fw-semibold">Тем на форуме</p>
      </div>
    </div>
  </div>
</div>


<script src="{{ $chart->cdn() }}"></script>

@section('script')
<script src="{{ asset('assets/vendors/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection
{{ $chart->script() }}
@endsection