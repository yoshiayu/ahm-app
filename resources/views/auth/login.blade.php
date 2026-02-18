@extends('layouts.app')

@section('title', 'AHM ログイン')

@section('content')
  <div class="card" style="max-width: 480px; margin: 60px auto;">
    <h1 style="margin:0 0 8px;">動物健康管理システム</h1>
    <p class="muted" style="margin:0 0 18px;">施設コード・メール・パスワードでログイン</p>

    @if ($errors->any())
      <div class="error" style="margin-bottom: 12px;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="post" action="{{ route('login.store') }}" class="row">
      @csrf
      <div>
        <label for="tenant_code">施設コード</label>
        <input id="tenant_code" name="tenant_code" value="{{ old('tenant_code', 'default') }}" required>
      </div>
      <div>
        <label for="email">メールアドレス</label>
        <input id="email" name="email" type="email" value="{{ old('email', 'admin@ahm.local') }}" required>
      </div>
      <div>
        <label for="password">パスワード</label>
        <input id="password" name="password" type="password" required>
      </div>
      <button class="btn btn-primary" type="submit">ログイン</button>
    </form>

    <p class="muted" style="margin-top:14px;">
      初期ユーザー: <code>default / admin@ahm.local / ChangeMe-StrongPassword-123!</code>
    </p>
  </div>
@endsection
