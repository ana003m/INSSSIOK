@extends('layouts.app')

@section('content')
    <h1>Create Event</h1>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
        <br>
        <label>Description:</label>
        <textarea name="description" required>{{ old('description') }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror
        <br>
        <label>Type:</label>
        <select name="type" required>
            <option value="">Select Type</option>
            @foreach($types as $type)
                <option value="{{ $type->value }}"
                    {{ old('type', $event->type ?? '') == $type->value ? 'selected' : '' }}>
                    {{ $type->value }}
                </option>
            @endforeach
        </select>
        @error('type') <div class="error">{{ $message }}</div> @enderror
        <br>
        <label>Date:</label>
        <input type="date" name="date" value="{{ old('date') }}" required>
        @error('date') <div class="error">{{ $message }}</div> @enderror
        <br>
        <label>Organizer:</label>
        <select name="organizer_id" required>
            <option value="">Select Organizer</option>
            @foreach($organizers as $organizer)
                <option value="{{ $organizer->id }}" {{ old('organizer_id') == $organizer->id ? 'selected' : '' }}>
                    {{ $organizer->full_name }}
                </option>
            @endforeach
        </select>
        @error('organizer_id') <div class="error">{{ $message }}</div> @enderror
        <br>
        <button type="submit">Create</button>
    </form>
@endsection
