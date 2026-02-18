@extends('layouts.app')

@section('title', '動物一覧')

@section('content')
  @php
    $statusLabel = config('pet_taxonomy.statuses', []);
    $sexLabel = config('pet_taxonomy.sexes', []);
  @endphp

  @include('partials.topnav')

  <div class="card">
    <div class="page-head" style="margin-bottom: 12px;">
      <div>
        <h1 style="font-size:38px;">動物一覧</h1>
        <p>個体台帳の検索、登録、編集、削除を実行できます。</p>
      </div>
      <div class="actions">
        <span class="badge">総件数: {{ $animals->total() }}</span>
        <a class="btn btn-primary" href="{{ route('animals.create') }}">新規登録</a>
      </div>
    </div>

    <form method="get" action="{{ route('animals.index') }}" class="toolbar">
      <div>
        <label for="name">名前</label>
        <input id="name" name="name" value="{{ $filters['name'] ?? '' }}">
      </div>
      <div>
        <label for="species">種別</label>
        <select id="species" name="species">
          <option value="">すべて</option>
          @foreach($speciesOptions as $species)
            <option value="{{ $species }}" @selected(($filters['species'] ?? '') === $species)>{{ $species }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="status">ステータス</label>
        <select id="status" name="status">
          <option value="">すべて</option>
          @foreach($statusOptions as $statusCode => $statusName)
            <option value="{{ $statusCode }}" @selected(($filters['status'] ?? '') === $statusCode)>{{ $statusName }}</option>
          @endforeach
        </select>
      </div>
      <div class="actions" style="align-self: end;">
        <button class="btn btn-primary" type="submit">検索</button>
        <a class="btn btn-secondary" href="{{ route('animals.index') }}">リセット</a>
      </div>
    </form>

    @if($animals->isEmpty())
      <p class="muted">データがありません。新規登録してください。</p>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th class="w-120">個体コード</th>
              <th class="w-120">写真</th>
              <th class="w-120">名前</th>
              <th class="w-120">種別</th>
              <th class="w-140">品種</th>
              <th class="w-120">性別</th>
              <th class="w-120">ステータス</th>
              <th class="w-120">生年月日</th>
              <th class="w-140">最終更新</th>
              <th class="w-220">操作</th>
            </tr>
          </thead>
          <tbody>
            @foreach($animals as $animal)
              <tr>
                <td>{{ $animal->animal_code }}</td>
                <td>
                  @if($animal->photo_path)
                    <img
                      src="{{ route('animals.photo', $animal) }}?v={{ optional($animal->updated_at)->timestamp }}"
                      alt="{{ $animal->name }} の写真"
                      style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);"
                    >
                  @else
                    <span class="muted">未登録</span>
                  @endif
                </td>
                <td>{{ $animal->name }}</td>
                <td>{{ $animal->species }}</td>
                <td>{{ $animal->breed }}</td>
                <td>{{ $sexLabel[$animal->sex] ?? '不明' }}</td>
                <td>{{ $statusLabel[$animal->status] ?? $animal->status }}</td>
                <td>{{ optional($animal->birth_date)->format('Y-m-d') }}</td>
                <td>{{ optional($animal->updated_at)->format('Y-m-d H:i') }}</td>
                <td>
                  <div class="actions-nowrap">
                    <a class="btn btn-secondary btn-sm" href="{{ route('animals.show', $animal) }}">詳細</a>
                    <a class="btn btn-secondary btn-sm" href="{{ route('animals.edit', $animal) }}">編集</a>
                    <form method="post" action="{{ route('animals.destroy', $animal) }}" onsubmit="return confirm('この動物情報を削除しますか？');">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" type="submit">削除</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <div class="pager">
      @if($animals->onFirstPage())
        <span class="disabled">前へ</span>
      @else
        <a href="{{ $animals->previousPageUrl() }}">前へ</a>
      @endif
      <span>{{ $animals->currentPage() }} / {{ $animals->lastPage() }}</span>
      @if($animals->hasMorePages())
        <a href="{{ $animals->nextPageUrl() }}">次へ</a>
      @else
        <span class="disabled">次へ</span>
      @endif
    </div>
  </div>
@endsection
