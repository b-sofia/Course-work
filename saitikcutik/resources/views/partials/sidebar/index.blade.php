@can('admin')
<li class="menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/admin/dashboard'">
    <i class="menu-icon tf-icons bx bx-desktop"></i>
    <div>Панель управления</div>
  </a>
</li>
<li class="menu-item {{ Request::is('admin/data-materi*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/admin/data-materi'">
    <i class="menu-icon tf-icons bx bx-book-content"></i>
    <div>Управление материалами</div>
  </a>
</li>
@endcan

@can('user')
<li class="menu-item {{ Request::is('materi') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/materi'">
    <i class="menu-icon tf-icons bx bx-book-content"></i>
    <div>Материалы</div>
  </a>
</li>
<li class="menu-item {{ Request::is('quiz*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/quiz'">
    <i class="menu-icon tf-icons bx bx-joystick"></i>
    <div>Викторины</div>
  </a>
</li>
@endcan

@can('admin')
<li class="menu-item {{ Request::is('admin/data-quiz*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/admin/data-quiz'">
    <i class="menu-icon tf-icons bx bx-joystick"></i>
    <div>Управление викторинами</div>
  </a>
</li>
@endcan

<li class="menu-item {{ Request::is('view/discuss*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/view/discuss'">
    <i class="menu-icon tf-icons bx bx-message-dots"></i>
    <div>Форум</div>
  </a>
</li>

@can('user')
<li class="menu-item {{ Request::is('nilai*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/nilai'">
    <i class="menu-icon tf-icons bx bx-receipt"></i>
    <div>Мой прогресс</div>
  </a>
</li>
@endcan

@can('admin')
<li class="menu-item {{ Request::is('admin/laporan*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/admin/laporan'">
    <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
    <div>Отчёты</div>
  </a>
</li>
<li class="menu-item {{ Request::is('admin/pengguna*') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/admin/pengguna'">
    <i class="menu-icon tf-icons bx bx-group"></i>
    <div>Пользователи</div>
  </a>
</li>
<li class="menu-item {{ Request::is('admin/pengaturan') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/admin/pengaturan'">
    <i class="menu-icon tf-icons bx bx-cog"></i>
    <div>Настройки</div>
  </a>
</li>
@endcan

@can('user')
<li class="menu-item {{ Request::is('pengaturan') ? 'active' : '' }}">
  <a class="menu-link cursor-pointer" onclick="window.location.href='/pengaturan'">
    <i class="menu-icon tf-icons bx bx-cog"></i>
    <div>Настройки</div>
  </a>
</li>
@endcan