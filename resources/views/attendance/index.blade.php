@extends('layouts.app')

@section('title', '勤怠一覧')

@section('content')
  @include('partials.topnav')

  <div class="card" style="margin-bottom: 12px;">
    <div class="page-head" style="margin-bottom: 0;">
      <div>
        <h1 style="font-size:38px;">勤怠一覧</h1>
        <p>出退勤打刻と勤怠修正を同一画面で運用できます。</p>
      </div>
      <div class="actions">
        <form method="post" action="{{ route('attendance.clock-in') }}">@csrf <button class="btn btn-primary" type="submit">出勤打刻</button></form>
        <form method="post" action="{{ route('attendance.clock-out') }}">@csrf <button class="btn btn-secondary" type="submit">退勤打刻</button></form>
        <a class="btn btn-primary" href="{{ route('attendance.create') }}">新規登録</a>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="actions" style="justify-content: space-between; margin-bottom: 12px;">
      <span class="badge">総件数: {{ $records->total() }}</span>
    </div>

    <form method="get" action="{{ route('attendance.index') }}" class="toolbar">
      @if($isAdmin)
        <div>
          <label for="user_id">ユーザーID</label>
          <input id="user_id" name="user_id" value="{{ $filters['user_id'] ?? '' }}">
        </div>
      @endif
      <div>
        <label for="month">対象月 (YYYY-MM)</label>
        <input id="month" name="month" value="{{ $filters['month'] ?? '' }}" placeholder="2026-02">
      </div>
      <div class="actions" style="align-self: end;">
        <button class="btn btn-primary" type="submit">検索</button>
        <a class="btn btn-secondary" href="{{ route('attendance.index') }}">リセット</a>
      </div>
    </form>

    @if($records->isEmpty())
      <p class="muted">データがありません。打刻または新規登録を実行してください。</p>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th class="w-120">日付</th>
              <th class="w-140">ユーザー</th>
              <th class="w-120">出勤</th>
              <th class="w-120">退勤</th>
              <th class="w-120 text-right">休憩(分)</th>
              <th class="w-120 text-right">勤務時間</th>
              <th class="w-220">備考</th>
              <th class="w-180">操作</th>
            </tr>
          </thead>
          <tbody>
            @foreach($records as $record)
              @php
                $minutes = null;
                if ($record->clock_in_at && $record->clock_out_at) {
                    $minutes = $record->clock_out_at->diffInMinutes($record->clock_in_at) - (int) $record->break_minutes;
                    $minutes = max($minutes, 0);
                }
              @endphp
              <tr>
                <td>{{ optional($record->work_date)->format('Y-m-d') }}</td>
                <td>{{ $record->user->name ?? ('User#'.$record->user_id) }}</td>
                <td>{{ optional($record->clock_in_at)->format('H:i') }}</td>
                <td>{{ optional($record->clock_out_at)->format('H:i') }}</td>
                <td class="text-right">{{ $record->break_minutes }}</td>
                <td class="text-right">
                  @if($minutes !== null)
                    {{ floor($minutes / 60) }}h {{ $minutes % 60 }}m
                  @else
                    -
                  @endif
                </td>
                <td class="cell-wrap">{{ $record->note }}</td>
                <td>
                  <div class="actions-nowrap">
                    <a class="btn btn-secondary btn-sm" href="{{ route('attendance.edit', $record) }}">編集</a>
                    <form method="post" action="{{ route('attendance.destroy', $record) }}" onsubmit="return confirm('この勤怠を削除しますか？');">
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
      @if($records->onFirstPage())
        <span class="disabled">前へ</span>
      @else
        <a href="{{ $records->previousPageUrl() }}">前へ</a>
      @endif
      <span>{{ $records->currentPage() }} / {{ $records->lastPage() }}</span>
      @if($records->hasMorePages())
        <a href="{{ $records->nextPageUrl() }}">次へ</a>
      @else
        <span class="disabled">次へ</span>
      @endif
    </div>
  </div>
@endsection
