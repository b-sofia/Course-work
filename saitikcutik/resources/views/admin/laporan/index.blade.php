@extends('layouts.main.index')
@section('container')
@section('style')
<style>
  /* Google Sans шрифт */
  * {
    font-family: 'Google Sans', sans-serif;
  }
  
  h1, h2, h3, h4, h5, h6, .fw-bold, .modal-title {
    font-weight: 700 !important;
  }
  
  /* Кислотно-зелёный цвет текста вместо фиолетового */
  .text-primary {
    color: #2ddb0b !important;
  }
  
  /* Цвет фона для бейджей и кнопок */
  .bg-label-primary {
    background-color: rgba(102, 255, 71, 0.2) !important;
    color: #2ddb0b !important;
  }
  
  .btn-primary {
    background-color: #66FF47 !important;
    border-color: #66FF47 !important;
    color: #000000 !important;
  }
  
  .btn-primary:hover {
    background-color: #55cc3a !important;
    border-color: #55cc3a !important;
  }
  
  ::-webkit-scrollbar {
    display: none;
  }

  @media screen and (min-width: 1320px) {
    #search {
      width: 250px;
    }
  }

  @media screen and (max-width: 575px) {
    .pagination-mobile {
      display: flex;
      justify-content: end;
    }
  }
</style>
@endsection

<div class="row">
  <div class="col-md-12 col-lg-12 order-2 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <ul class="p-0 m-0">
          <div class="table-responsive text-nowrap" style="border-radius: 3px;">
            <table class="table table-striped">
              <thead class="table-dark">
                <tr>
                  <th class="text-white">№</th>
                  <th class="text-white">Название викторины</th>
                  <th class="text-white">Описание</th>
                  <th class="text-white text-center">Всего прошло</th>
                  <th class="text-white text-center">Действия</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @foreach($reports as $index => $data)
                <tr>
                  <td>{{ $reports->firstItem() + $index }}</td>
                  @if (preg_match("/[\x{0000}-\x{007F}]/u", $data->title))
                  <td>{{ Str::limit($data->title, 30, '...') }}</td>
                  @else
                  <td style="font-size: 18px;">{{ Str::limit($data->title, 20, '...') }}</td>
                  @endif
                  <td>{{ Str::limit($data->description, 50, '...')}}</td>
                  <td class="text-center"><span class="badge bg-label-primary fw-bold">{{ $data->result->count() }}&nbsp;человек</span></td>
                  <td class="text-center">
                    <button type="button" class="btn btn-icon btn-primary btn-sm" onclick="window.location.href='/admin/laporan/{{ $data->slug }}'" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Посмотреть прошедших">
                      <span class="tf-icons bx bx-show" style="font-size: 15px;"></span>
                    </button>
                  </td>
                </tr>
                @endforeach
                @if($reports->isEmpty())
                <tr>
                  <td colspan="100" class="text-center">Данные отчётов не найдены!</td>
                </tr>
                @endif
              </tbody>
            </table>
          </div>
        </ul>
        @if(!$reports->isEmpty())
        <div class="mt-3 pagination-mobile">{{ $reports->withQueryString()->onEachSide(1)->links() }}</div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection