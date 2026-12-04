@extends('layouts.app')

@section('title', $topic->name)

@section('content')
<h1>{{ $topic->name }}</h1>

<h2>Tickets about {{ $topic->name }}</h2>

@if ($tickets->isEmpty())
    <p>No tickets for this topic yet.</p>
@else
    @foreach ($tickets as $ticket)
        @include('tickets._card', ['ticket' => $ticket])
    @endforeach
@endif

<p>
    <a href="{{ route('tickets.index') }}">Back to the queue</a>
</p>
@endsection