@extends('layouts.app')

@section('content')
    <h1>Organizers</h1>

    <a href="{{ route('organizers.create') }}">Create New Organizer</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        @foreach($organizers as $organizer)
            <tr>
                <td>{{ $organizer->id }}</td>
                <td>{{ $organizer->full_name }}</td>
                <td>{{ $organizer->email }}</td>
                <td>{{ $organizer->phone }}</td>
                <td>
                    <a href="{{ route('organizers.show', $organizer->id) }}">View</a>
                    <a href="{{ route('organizers.edit', $organizer->id) }}">Edit</a>
                    <form action="{{ route('organizers.destroy', $organizer->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this organizer?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $organizers->links() }}
@endsection
