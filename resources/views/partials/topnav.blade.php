<nav class="topnav">
  <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">ダッシュボード</a>
  <a href="{{ route('animals.index') }}" class="{{ request()->routeIs('animals.*') ? 'active' : '' }}">動物一覧</a>
  <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">勤怠一覧</a>
  @if(auth()->user()?->isAdmin())
    <a href="{{ route('admin.audit-logs.index') }}" class="{{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">監査ログ</a>
  @endif
</nav>
