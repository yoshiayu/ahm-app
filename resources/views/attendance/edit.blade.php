@extends('layouts.app')

@section('title', '勤怠編集')

@section('content')
  @include('partials.topnav')

  <div class="card">
    <h1 style="margin-top:0;">勤怠編集</h1>
    <form method="post" action="{{ route('attendance.update', $record) }}">
      @csrf
      @method('PUT')
      @include('attendance._form', ['mode' => 'edit', 'users' => $users, 'record' => $record])
    </form>
  </div>
@endsection
