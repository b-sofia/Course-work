@extends('layouts.main.index')
@section('container')
@section('style')
<style>
  ::-webkit-scrollbar {
    display: none;
  }

  @media screen and (min-width: 1320px) {
    #search {
      width: 250px;
    }
  }

  .required-label::after {
    content: " *";
    color: red;
  }

  @media screen and (max-width: 575px) {
    .pagination-mobile {
      display: flex;
      justify-content: end;
    }
  }
  
  /* Стили для превью картинок в тексте */
  .content-preview img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 10px 0;
  }
</style>
@endsection

<div class="flash-message" data-add-materi="@if(session()->has('addMateriSuccess')) {{ session('addMateriSuccess') }} @endif" data-edit-materi="@if(session()->has('editMateriSuccess')) {{ session('editMateriSuccess') }} @endif" data-delete-materi="@if(session()->has('deleteMateriSuccess')) {{ session('deleteMateriSuccess') }} @endif"></div>

<div class="row">
  <div class="col-md-12 col-lg-12 order-2 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between" style="margin-bottom: -0.7rem;">
        <div class="justify-content-start">
          <button type="button" class="btn btn-xs btn-dark fw-bold p-2 buttonAddMateri" data-bs-toggle="modal" data-bs-target="#formModalAdminMateri">
            <i class='bx bx-book-content fs-6'></i>&nbsp;ДОБАВИТЬ МАТЕРИАЛ
          </button>
        </div>
        <div class="justify-content-end">
          <form action="/admin/data-materi/search">
            <div class="input-group">
              <input type="search" class="form-control" value="{{ request('q') }}" name="q" id="search" style="border: 1px solid #d9dee3;" placeholder="Поиск материалов..." autocomplete="off" />
            </div>
          </form>
        </div>
      </div>
      <div class="card-body">
        <ul class="p-0 m-0">
          <div class="table-responsive text-nowrap" style="border-radius: 3px;">
            <table class="table table-striped">
              <thead class="table-dark">
                <tr>
                  <th class="text-white">№</th>
                  <th class="text-white">Название</th>
                  <th class="text-white">Категория</th>
                  <th class="text-white">Содержание</th>
                  <th class="text-white">Дата создания</th>
                  <th class="text-white">Дата обновления</th>
                  <th class="text-white text-center">Действия</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                @foreach($materis as $index => $materi)
                <tr>
                  <td>{{ $materis->firstItem() + $index }}</td>
                  <td>{{ $materi->title }}</td>
                  <td>
                    @if($materi->category == 'materi')
                      <span class="badge bg-label-primary fw-bold">📚 Материалы</span>
                    @elseif($materi->category == 'praktik')
                      <span class="badge bg-label-success fw-bold">✏️ Практика</span>
                    @else
                      <span class="badge bg-label-info fw-bold">📖 Теория</span>
                    @endif
                  </td>
                  <td class="content-preview">{{ Str::limit(strip_tags($materi->content), 100) }}</td>
                  <td>{{ $materi->created_at->locale('ru')->isoFormat('D MMMM YYYY | H:mm') }}</td>
                  <td>{{ $materi->updated_at->locale('ru')->isoFormat('D MMMM YYYY | H:mm') }}</td>
                  <td class="text-center">
                    <button type="button" class="btn btn-icon btn-primary btn-sm buttonEditMateri" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Редактировать материал" data-code-materi="{{ encrypt($materi->id) }}" data-title-materi="{{ $materi->title }}" data-content-materi="{{ htmlspecialchars($materi->content) }}" data-category-materi="{{ $materi->category }}">
                      <span class="tf-icons bx bx-edit" style="font-size: 15px;"></span>
                    </button>
                    <button type="button" class="btn btn-icon btn-danger btn-sm buttonDeleteMateri" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Удалить материал" data-code-materi="{{ encrypt($materi->id) }}" data-title-materi="{{ $materi->title }}">
                      <span class="tf-icons bx bx-trash" style="font-size: 14px;"></span>
                    </button>
                  </td>
                </tr>
                @endforeach
                @if($materis->isEmpty())
                <tr>
                  <td colspan="100" class="text-center">Данные не найдены по запросу: <b>"{{request('q')}}"</b></td>
                </tr>
                @endif
              </tbody>
            </table>
          </div>
        </ul>
        @if(!$materis->isEmpty())
        <div class="mt-3 pagination-mobile">{{ $materis->withQueryString()->onEachSide(1)->links() }}</div>
        @endif
      </div>
    </div>
  </div>
</div>

<div id="errorModalAddMateri" data-error-title="@error('title') {{ $message }} @enderror" data-error-content="@error('content') {{ $message }} @enderror" data-error-category="@error('category') {{ $message }} @enderror"></div>

<!-- Modal Add Materi -->
<div class="modal fade" id="formModalAdminMateri" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <form action="/admin/data-materi" method="post" class="modalAdminMateri" enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <div class="modal-header d-flex justify-content-between">
          <h5 class="modal-title text-primary fw-bold">Добавить новый материал&nbsp;<i class='bx bx-book-content fs-5' style="margin-bottom: 1px;"></i></h5>
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow cancelModalAddMateri" data-bs-dismiss="modal"><i class="bx bx-x-circle text-danger fs-4" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Закрыть"></i></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col mb-3">
              <label for="title" class="form-label required-label">Название</label>
              <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Введите название материала" autocomplete="off" required>
              @error('title')
              <div class="invalid-feedback" style="margin-bottom: -3px;">{{ $message }}</div>
              @enderror
            </div>
          </div>
          
          <div class="row">
            <div class="col mb-3">
              <label for="content" class="form-label required-label">Содержание</label>
              
              <!-- Кнопка загрузки изображения -->
              <div class="mb-2">
                <button type="button" class="btn btn-sm btn-secondary" id="uploadImageBtnAdd">
                  <i class='bx bx-image-add'></i> Вставить изображение
                </button>
                <input type="file" id="imageUploadAdd" accept="image/*" style="display: none;">
                
                <!-- Кнопки выбора размера -->
                <div id="sizeSelectorAdd" style="display: none; margin-top: 5px;">
                  <span class="me-2">Выберите размер:</span>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="100">100px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="200">200px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="300">300px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="400">400px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="500">500px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="600">600px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="800">800px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="1000">1000px</button>
                </div>
              </div>
              
              <!-- Поле ввода текста -->
              <textarea id="content" name="content" rows="12" class="form-control @error('content') is-invalid @enderror" placeholder="Введите текст материала. Для вставки изображения нажмите кнопку выше...">{{ old('content') }}</textarea>
              
              @error('content')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Поддерживается HTML-форматирование. Изображения можно вставлять в любом месте текста.</div>
            </div>
          </div>
          
          <div class="row">
            <div class="col">
              <label for="category" class="form-label required-label">Категория</label>
              <select class="form-select @error('category') is-invalid @enderror" name="category" id="category" style="cursor: pointer;" required>
                <option value="" selected disabled>Выберите категорию</option>
                <option @if(old('category')=='materi') selected @endif value="materi">📚 Материалы</option>
                <option @if(old('category')=='praktik') selected @endif value="praktik">✏️ Практика</option>
                <option @if(old('category')=='teori') selected @endif value="teori">📖 Теория</option>
              </select>
              @error('category')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-danger cancelModalAddMateri" data-bs-dismiss="modal"><i class='bx bx-share fs-6' style="margin-bottom: 3px;"></i>&nbsp;Отмена</button>
          <button type="submit" class="btn btn-primary"><i class='bx bx-paper-plane fs-6' style="margin-bottom: 3px;"></i>&nbsp;Добавить</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="errorModalEditMateri" data-error-edit-title="@error('titleEdit') {{ $message }} @enderror" data-error-edit-content="@error('contentEdit') {{ $message }} @enderror" data-error-edit-category="@error('categoryEdit') {{ $message }} @enderror"></div>

<!-- Modal Edit Materi -->
<div class="modal fade" id="formEditModalAdminMateri" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <form action="/admin/data-materi/update" method="post" class="modalAdminMateri" enctype="multipart/form-data">
      @csrf
      <input type="hidden" class="codeMateri" value="{{ old('codeMateri') }}" name="codeMateri">
      <div class="modal-content">
        <div class="modal-header d-flex justify-content-between">
          <h5 class="modal-title text-primary fw-bold">Редактировать материал&nbsp;<i class='bx bx-edit-alt fs-5' style="margin-bottom: 1px;"></i></h5>
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow cancelModalEditMateri" data-bs-dismiss="modal"><i class="bx bx-x-circle text-danger fs-4" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Закрыть"></i></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col mb-3">
              <label for="titleEdit" class="form-label required-label">Название</label>
              <input type="text" id="titleEdit" name="titleEdit" value="{{ old('titleEdit') }}" class="form-control @error('titleEdit') is-invalid @enderror" autocomplete="off" placeholder="Введите название материала" required>
              @error('titleEdit')
              <div class="invalid-feedback" style="margin-bottom: -3px;">{{ $message }}</div>
              @enderror
            </div>
          </div>
          
          <div class="row">
            <div class="col mb-3">
              <label for="contentEdit" class="form-label required-label">Содержание</label>
              
              <!-- Кнопка загрузки изображения -->
              <div class="mb-2">
                <button type="button" class="btn btn-sm btn-secondary" id="uploadImageBtnEdit">
                  <i class='bx bx-image-add'></i> Вставить изображение
                </button>
                <input type="file" id="imageUploadEdit" accept="image/*" style="display: none;">
                
                <!-- Кнопки выбора размера -->
                <div id="sizeSelectorEdit" style="display: none; margin-top: 5px;">
                  <span class="me-2">Выберите размер:</span>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="100">100px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="200">200px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="300">300px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="400">400px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="500">500px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="600">600px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="800">800px</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="1000">1000px</button>
                </div>
              </div>
              
              <!-- Поле ввода текста -->
              <textarea id="contentEdit" name="contentEdit" rows="12" class="form-control @error('contentEdit') is-invalid @enderror" placeholder="Введите текст материала...">{{ old('contentEdit') }}</textarea>
              
              @error('contentEdit')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Поддерживается HTML-форматирование. Изображения можно вставлять в любом месте текста.</div>
            </div>
          </div>
          
          <div class="row">
            <div class="col">
              <label for="categoryEdit" class="form-label required-label">Категория</label>
              <select class="form-select @error('categoryEdit') is-invalid @enderror" name="categoryEdit" id="categoryEdit" style="cursor: pointer;" required>
                <option id="materi" @if(old('categoryEdit')=='materi') selected @endif value="materi">📚 Материалы</option>
                <option id="praktik" @if(old('categoryEdit')=='praktik') selected @endif value="praktik">✏️ Практика</option>
                <option id="teori" @if(old('categoryEdit')=='teori') selected @endif value="teori">📖 Теория</option>
              </select>
              @error('categoryEdit')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-danger cancelModalEditMateri" data-bs-dismiss="modal"><i class='bx bx-share fs-6' style="margin-bottom: 3px;"></i>&nbsp;Отмена</button>
          <button type="submit" class="btn btn-primary"><i class='bx bx-save fs-6' style="margin-bottom: 3px;"></i>&nbsp;Обновить</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- modal delete Materi -->
<div class="modal fade" id="deleteMateriConfirm" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="/admin/data-materi/delete" method="post" id="formDeleteMateri">
      @csrf
      <input type="hidden" class="codeMateri" value="{{ old('codeMateri') }}" name="codeMateri">
      <div class="modal-content">
        <div class="modal-header d-flex justify-content-between">
          <h5 class="modal-title text-primary fw-bold">Подтверждение&nbsp;<i class='bx bx-check-shield fs-5' style="margin-bottom: 3px;"></i></h5>
          <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-dismiss="modal"><i class="bx bx-x-circle text-danger fs-4" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Закрыть"></i></button>
        </div>
        <div class="modal-body" style="margin-top: -10px;">
          <div class="col-sm fs-6 materiMessagesDelete"></div>
        </div>
        <div class="modal-footer" style="margin-top: -5px;">
          <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"><i class='bx bx-share fs-6' style="margin-bottom: 3px;"></i>&nbsp;Нет</button>
          <button type="submit" class="btn btn-primary"><i class='bx bx-trash fs-6' style="margin-bottom: 3px;"></i>&nbsp;Да, удалить!</button>
        </div>
      </div>
    </form>
  </div>
</div>

@section('script')
<script>
// Переменная для хранения URL загруженного изображения
let uploadedImageUrlAdd = null;
let uploadedImageUrlEdit = null;

// Загрузка изображений для формы добавления
document.getElementById('uploadImageBtnAdd')?.addEventListener('click', function() {
    document.getElementById('imageUploadAdd').click();
});

document.getElementById('imageUploadAdd')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('image', file);
    formData.append('_token', '{{ csrf_token() }}');
    
    fetch('/admin/upload-image', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.url) {
            uploadedImageUrlAdd = data.url;
            document.getElementById('sizeSelectorAdd').style.display = 'inline-block';
        }
    })
    .catch(error => console.error('Ошибка:', error));
});

// Кнопки выбора размера для добавления
document.querySelectorAll('#sizeSelectorAdd .size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const width = this.getAttribute('data-size');
        insertImageWithSize(uploadedImageUrlAdd, width, 'add');
        document.getElementById('sizeSelectorAdd').style.display = 'none';
        uploadedImageUrlAdd = null;
    });
});

// Загрузка изображений для формы редактирования
document.getElementById('uploadImageBtnEdit')?.addEventListener('click', function() {
    document.getElementById('imageUploadEdit').click();
});

document.getElementById('imageUploadEdit')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('image', file);
    formData.append('_token', '{{ csrf_token() }}');
    
    fetch('/admin/upload-image', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.url) {
            uploadedImageUrlEdit = data.url;
            document.getElementById('sizeSelectorEdit').style.display = 'inline-block';
        }
    })
    .catch(error => console.error('Ошибка:', error));
});

// Кнопки выбора размера для редактирования
document.querySelectorAll('#sizeSelectorEdit .size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const width = this.getAttribute('data-size');
        insertImageWithSize(uploadedImageUrlEdit, width, 'edit');
        document.getElementById('sizeSelectorEdit').style.display = 'none';
        uploadedImageUrlEdit = null;
    });
});

// Функция вставки изображения с заданным размером
function insertImageWithSize(url, width, formType) {
    const textareaId = formType === 'add' ? 'content' : 'contentEdit';
    const textarea = document.getElementById(textareaId);
    const cursorPos = textarea.selectionStart;
    const textBefore = textarea.value.substring(0, cursorPos);
    const textAfter = textarea.value.substring(cursorPos);
    
    const imgTag = `<img src="${url}" style="max-width: 100%; width: ${width}px; height: auto; border-radius: 8px; margin: 10px 0;" alt="Изображение">`;
    
    textarea.value = textBefore + imgTag + textAfter;
}

// Передача данных в форму редактирования
$(".buttonEditMateri").on("click", function() {
    const code = $(this).data("code-materi");
    const title = $(this).data("title-materi");
    const content = $(this).data("content-materi");
    const category = $(this).data("category-materi");
    
    $(".codeMateri").val(code);
    $("#titleEdit").val(title);
    $("#contentEdit").val(content);
    $("#categoryEdit").val(category);
    
    $("#formEditModalAdminMateri").modal("show");
});
</script>
<script src="{{ asset('assets/js/datamateri/index.js') }}"></script>
@endsection
@endsection