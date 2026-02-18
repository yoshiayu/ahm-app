@extends('layouts.app')

@section('title', '勤怠新規登録')

@section('content')
  @include('partials.topnav')

  <div class="card">
    <h1 style="margin-top:0;">勤怠新規登録</h1>
    <form method="post" action="{{ route('attendance.store') }}">
      @csrf
      @include('attendance._form', ['mode' => 'create', 'users' => $users, 'record' => null])
    </form>
  </div>
@endsection
