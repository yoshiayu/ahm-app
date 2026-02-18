@extends('layouts.app')

@section('title', '動物登録')

@section('content')
  @include('partials.topnav')

  <div class="card">
    <h1 style="margin-top:0;">動物新規登録</h1>

    <form method="post" action="{{ route('animals.store') }}" enctype="multipart/form-data">
      @csrf
      @include('animals._form', [
        'animal' => null,
        'speciesBreeds' => $speciesBreeds,
        'sexOptions' => $sexOptions,
        'statusOptions' => $statusOptions,
      ])
    </form>
  </div>
@endsection
