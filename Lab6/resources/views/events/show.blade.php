@extends('layouts.app')

@section('content')
    <h1>Event Details</h1>

    <p><strong>Name:</strong> {{ $event->name }}</p>
    <p><strong>Description:</strong> {{ $event->description }}</p>
    <p><strong>Type:</strong> {{ $event->type }}</p>
    <p><strong>Date:</strong> {{ $event->date }}</p>
    <p><strong>Organizer:</strong> {{ $event->organizer->full_name ?? '-' }}</p>

    <a href="{{ route('events.edit', $event->id) }}">Edit Event</a>
    <a href="{{ route('events.index') }}">Back to Events</a>
@endsection
