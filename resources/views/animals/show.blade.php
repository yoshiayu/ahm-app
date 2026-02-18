@extends('layouts.app')

@section('title', '動物詳細')

@section('content')
  @php
    $statusLabel = config('pet_taxonomy.statuses', []);
    $sexLabel = config('pet_taxonomy.sexes', []);
  @endphp

  @include('partials.topnav')

  <div class="card">
    <div class="actions" style="justify-content: space-between; margin-bottom: 12px;">
      <h1 style="margin:0;">動物詳細: {{ $animal->name }}</h1>
      <div class="actions">
        <a class="btn btn-secondary" href="{{ route('animals.edit', $animal) }}">編集</a>
        <a class="btn btn-secondary" href="{{ route('animals.index') }}">一覧へ戻る</a>
      </div>
    </div>

    <table class="table">
      <tbody>
        <tr><th>ID</th><td>{{ $animal->id }}</td></tr>
        <tr><th>個体コード</th><td>{{ $animal->animal_code }}</td></tr>
        <tr><th>名前</th><td>{{ $animal->name }}</td></tr>
        <tr>
          <th>現在写真</th>
          <td>
            @if($animal->photo_path)
              <img
                src="{{ route('animals.photo', $animal) }}?v={{ optional($animal->updated_at)->timestamp }}"
                alt="{{ $animal->name }} の写真"
                style="width: 260px; max-width: 100%; border-radius: 10px; border: 1px solid var(--border);"
              >
            @else
              <span class="muted">未登録</span>
            @endif
          </td>
        </tr>
        <tr><th>種別</th><td>{{ $animal->species }}</td></tr>
        <tr><th>品種</th><td>{{ $animal->breed }}</td></tr>
        <tr><th>性別</th><td>{{ $sexLabel[$animal->sex] ?? '不明' }}</td></tr>
        <tr><th>ステータス</th><td>{{ $statusLabel[$animal->status] ?? $animal->status }}</td></tr>
        <tr><th>生年月日</th><td>{{ optional($animal->birth_date)->format('Y-m-d') }}</td></tr>
        <tr><th>マイクロチップ番号</th><td>{{ $animal->microchip_no }}</td></tr>
        <tr><th>メモ</th><td>{{ $animal->memo }}</td></tr>
      </tbody>
    </table>
  </div>
@endsection
