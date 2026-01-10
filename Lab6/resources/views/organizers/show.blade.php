@extends('layouts.app')

@section('content')
    <h1>Organizer Details</h1>
    <p><strong>Full Name:</strong> {{ $organizer->full_name }}</p>
    <p><strong>Email:</strong> {{ $organizer->email }}</p>
    <p><strong>Phone:</strong> {{ $organizer->phone }}</p>

    <h2>Events by this Organizer</h2>
    @if($events->count())
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            @foreach($events as $event)
                <tr>
                    <td>{{ $event->id }}</td>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->type }}</td>
                    <td>{{ $event->date }}</td>
                    <td>
                        <a href="{{ route('events.show', $event->id) }}">View</a>
                        <a href="{{ route('events.edit', $event->id) }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No events yet.</p>
    @endif
@endsection
