
@extends('layouts.app')

@section('title', 'Queue')

@section('content')
    <h1>Help queue</h1>

    <h2>Waiting ({{ $waiting->count() }})</h2>

    @forelse ($waiting as $ticket)
        @include('tickets._card', ['ticket' => $ticket])
    @empty
        <p>Nobody is waiting.</p>
    @endforelse

    <h2>Being helped ({{ $helping->count() }})</h2>

    @forelse ($helping as $ticket)
        @include('tickets._card', ['ticket' => $ticket])
    @empty
        <p>Nobody is being helped.</p>
    @endforelse
@endsection

