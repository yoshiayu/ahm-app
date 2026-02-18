@extends('layouts.app')

@section('title', 'AHM ダッシュボード')

@section('content')
  @include('partials.topnav')

  <div class="page-head">
    <div>
      <h1>運用ダッシュボード</h1>
      <p>{{ auth()->user()->name }} さんでログイン中。今日の業務状況を要約表示しています。</p>
    </div>
    <form method="post" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn-secondary">ログアウト</button>
    </form>
  </div>

  <div class="card">
    <div class="metric-grid">
      <div class="metric">
        <div class="k">{{ $animals }}</div>
        <div class="v">管理中の動物個体数</div>
        <div class="s">台帳の全登録件数</div>
      </div>
      <div class="metric">
        <div class="k">{{ $recent_health_records }}</div>
        <div class="v">直近7日間の健康記録</div>
        <div class="s">診察・体温・体重などの登録件数</div>
      </div>
      <div class="metric">
        <div class="k">{{ $today_attendance }}</div>
        <div class="v">本日の勤怠打刻数</div>
        <div class="s">出勤/退勤の登録件数</div>
      </div>
      <div class="metric">
        <div class="k">{{ $open_alerts }}</div>
        <div class="v">未対応アラート</div>
        <div class="s">期限超過・要対応タスク件数</div>
      </div>
    </div>
  </div>

  <div class="feature-grid">
    <section class="feature">
      <h3>動物台帳管理</h3>
      <p>個体情報の登録、編集、検索を実施します。種別・品種の選択式入力に対応しています。</p>
      <div class="actions">
        <a class="btn btn-primary btn-sm" href="{{ route('animals.create') }}">動物を登録</a>
        <a class="btn btn-secondary btn-sm" href="{{ route('animals.index') }}">一覧を開く</a>
      </div>
    </section>

    <section class="feature">
      <h3>勤怠運用</h3>
      <p>日次の出退勤打刻と、勤怠記録の修正・削除を実施します。月次検索にも対応しています。</p>
      <div class="actions">
        <a class="btn btn-primary btn-sm" href="{{ route('attendance.create') }}">勤怠を登録</a>
        <a class="btn btn-secondary btn-sm" href="{{ route('attendance.index') }}">勤怠一覧</a>
      </div>
    </section>

    @if(auth()->user()?->isAdmin())
      <section class="feature">
        <h3>監査・統制</h3>
        <p>誰がいつ何を変更したかを追跡します。作成/更新/削除/打刻を監査対象として記録しています。</p>
        <div class="actions">
          <a class="btn btn-primary btn-sm" href="{{ route('admin.audit-logs.index') }}">監査ログを確認</a>
        </div>
      </section>
    @endif
  </div>
@endsection
