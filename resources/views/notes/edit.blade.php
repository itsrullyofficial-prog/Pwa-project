@extends('layouts.app')

@section('content')

<div class="card">

<h1>Edit Note</h1>

<form action="/notes/{{ $note->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="title"
           value="{{ $note->title }}">

    <textarea name="content"
              rows="6">{{ $note->content }}</textarea>

    <button type="submit">
        Update Note
    </button>

</form>

</div>

@endsection