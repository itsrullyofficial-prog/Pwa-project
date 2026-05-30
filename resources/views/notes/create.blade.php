@extends('layouts.app')

@section('content')

<div class="card">

<h1>Create Note</h1>

<form action="/notes" method="POST">

    @csrf

    <input type="text"
           name="title"
           placeholder="Title">

    <textarea name="content"
              rows="6"
              placeholder="Write note here"></textarea>

    <button type="submit">
        Save Note
    </button>

</form>

</div>

@endsection