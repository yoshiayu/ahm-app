@extends('layouts.app')

@section('title', '動物編集')

@section('content')
  @include('partials.topnav')

  <div class="card">
    <div class="actions" style="justify-content: space-between; margin-bottom: 12px;">
      <h1 style="margin:0;">動物編集: {{ $animal->name }}（{{ $animal->animal_code }}）</h1>
      <a class="btn btn-secondary" href="{{ route('animals.show', $animal) }}">詳細</a>
    </div>

    <form method="post" action="{{ route('animals.update', $animal) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('animals._form', [
        'animal' => $animal,
        'speciesBreeds' => $speciesBreeds,
        'sexOptions' => $sexOptions,
        'statusOptions' => $statusOptions,
      ])
    </form>
  </div>
@endsection
