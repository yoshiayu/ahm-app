@php
  /** @var \App\Models\AttendanceRecord|null $record */
  $record = $record ?? null;
@endphp

@if ($errors->any())
  <div class="error" style="margin-bottom: 12px;">
    <ul style="margin:0; padding-left: 18px;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="row" style="grid-template-columns: repeat(2, minmax(0,1fr));">
  @if($mode === 'create')
    <div>
      <label for="user_id">対象ユーザー</label>
      <select id="user_id" name="user_id" required>
        @foreach($users as $user)
          <option value="{{ $user->id }}" @selected((int) old('user_id', auth()->id()) === (int) $user->id)>{{ $user->name }} (ID:{{ $user->id }})</option>
        @endforeach
      </select>
    </div>
  @else
    <div>
      <label>対象ユーザー</label>
      <input value="{{ $record->user->name ?? ('ID:'.$record->user_id) }}" readonly>
    </div>
  @endif

  <div>
    <label for="work_date">勤務日</label>
    <input id="work_date" name="work_date" type="date" value="{{ old('work_date', optional($record?->work_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
  </div>

  <div>
    <label for="clock_in_time">出勤時刻</label>
    <input id="clock_in_time" name="clock_in_time" type="time" value="{{ old('clock_in_time', optional($record?->clock_in_at)->format('H:i')) }}" required>
  </div>

  <div>
    <label for="clock_out_time">退勤時刻</label>
    <input id="clock_out_time" name="clock_out_time" type="time" value="{{ old('clock_out_time', optional($record?->clock_out_at)->format('H:i')) }}">
  </div>

  <div>
    <label for="break_minutes">休憩(分)</label>
    <input id="break_minutes" name="break_minutes" type="number" min="0" max="720" value="{{ old('break_minutes', $record?->break_minutes ?? 0) }}">
  </div>

  <div style="grid-column: 1 / -1;">
    <label for="note">備考</label>
    <textarea id="note" name="note">{{ old('note', $record?->note) }}</textarea>
  </div>
</div>

<div class="actions" style="margin-top: 14px;">
  <button class="btn btn-primary" type="submit">保存</button>
  <a class="btn btn-secondary" href="{{ route('attendance.index') }}">戻る</a>
</div>
