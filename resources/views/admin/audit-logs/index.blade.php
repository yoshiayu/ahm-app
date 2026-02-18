@extends('layouts.app')

@section('title', '監査ログ')

@section('content')
  @php
    $actionChipMap = [
      'create' => 'chip-success',
      'update' => 'chip-info',
      'delete' => 'chip-danger',
      'clock-in' => 'chip-warning',
      'clock-out' => 'chip-warning',
      'status-change' => 'chip-default',
    ];
  @endphp

  @include('partials.topnav')

  <div class="card" style="margin-bottom: 12px;">
    <div class="page-head" style="margin-bottom: 10px;">
      <div>
        <h1 style="font-size:36px;">監査ログ（変更履歴）</h1>
        <p>この画面は「誰が・いつ・何を」変更したかを監視するための履歴台帳です。</p>
      </div>
      <span class="badge">抽出件数: {{ $logs->total() }}</span>
    </div>

    <div class="legend">
      <span>監査対象: 動物台帳 / 診療記録 / 勤怠 / ユーザー権限</span>
      <span>監査操作: 作成 / 更新 / 削除 / 打刻 / ステータス変更</span>
      <span>追跡項目: 実行者 / 実行時刻 / 対象ID / Request ID</span>
    </div>
  </div>

  <div class="card" style="margin-bottom: 12px;">
    <div class="metric-grid">
      <div class="metric"><div class="k">{{ $summaries['total'] }}</div><div class="v">抽出対象の総件数</div></div>
      <div class="metric"><div class="k">{{ $summaries['animal_related'] }}</div><div class="v">動物・診療関連</div></div>
      <div class="metric"><div class="k">{{ $summaries['attendance_related'] }}</div><div class="v">勤怠関連</div></div>
      <div class="metric"><div class="k">{{ $summaries['user_related'] }}</div><div class="v">ユーザー管理関連</div></div>
      <div class="metric"><div class="k">{{ $summaries['today'] }}</div><div class="v">本日分の監査件数</div></div>
    </div>
  </div>

  <div class="card">
    <form method="get" action="{{ route('admin.audit-logs.index') }}" class="toolbar">
      <div>
        <label for="action">操作種別</label>
        <select id="action" name="action">
          <option value="">すべて</option>
          @foreach($actionOptions as $actionCode => $actionLabel)
            <option value="{{ $actionCode }}" @selected(($filters['action'] ?? '') === $actionCode)>{{ $actionLabel }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="target_category">監査カテゴリ</label>
        <select id="target_category" name="target_category">
          <option value="">すべて</option>
          @foreach($targetCategoryOptions as $categoryCode => $category)
            <option value="{{ $categoryCode }}" @selected(($filters['target_category'] ?? '') === $categoryCode)>{{ $category['label'] }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="actor_user_id">操作者ID</label>
        <input id="actor_user_id" name="actor_user_id" value="{{ $filters['actor_user_id'] ?? '' }}" placeholder="例: 1">
      </div>

      <div>
        <label for="from">開始日</label>
        <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}">
      </div>

      <div>
        <label for="to">終了日</label>
        <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">
      </div>

      <div class="actions full">
        <button class="btn btn-primary" type="submit">検索</button>
        <a class="btn btn-secondary" href="{{ route('admin.audit-logs.index') }}">リセット</a>
      </div>
    </form>

    @if($logs->isEmpty())
      <p class="muted">該当する監査ログはありません。</p>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th class="w-140">日時</th>
              <th class="w-140">操作者</th>
              <th class="w-120">操作</th>
              <th class="w-140">監査対象</th>
              <th class="w-120">対象ID</th>
              <th class="w-220">変更要約</th>
              <th class="w-220">Request ID</th>
            </tr>
          </thead>
          <tbody>
            @foreach($logs as $log)
              <tr>
                <td>{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>
                <td>
                  <div style="font-weight:700;">{{ $log->actor?->name ?? '不明ユーザー' }}</div>
                  <div class="muted">ID: {{ $log->actor_user_id }}</div>
                </td>
                <td><span class="chip {{ $actionChipMap[$log->action] ?? 'chip-default' }}">{{ $actionLabels[$log->action] ?? $log->action }}</span></td>
                <td>{{ $targetTypeLabels[$log->target_type] ?? class_basename($log->target_type) }}</td>
                <td>{{ $log->target_id }}</td>
                <td class="cell-wrap">{{ $log->change_summary }}</td>
                <td class="cell-wrap">{{ $log->request_id }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <div class="pager">
      @if($logs->onFirstPage())
        <span class="disabled">前へ</span>
      @else
        <a href="{{ $logs->previousPageUrl() }}">前へ</a>
      @endif
      <span>{{ $logs->currentPage() }} / {{ $logs->lastPage() }}</span>
      @if($logs->hasMorePages())
        <a href="{{ $logs->nextPageUrl() }}">次へ</a>
      @else
        <span class="disabled">次へ</span>
      @endif
    </div>
  </div>
@endsection
