@extends('layouts.app')

@section('content')
    <h1>Edit Organizer</h1>

    <form action="{{ route('organizers.update', $organizer->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Full Name:</label>
        <input type="text" name="full_name" value="{{ old('full_name', $organizer->full_name) }}" required>
        @error('full_name') <div class="error">{{ $message }}</div> @enderror
        <br>
        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $organizer->email) }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
        <br>
        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone', $organizer->phone) }}" required>
        @error('phone') <div class="error">{{ $message }}</div> @enderror
        <br>
        <button type="submit">Update</button>
    </form>
@endsection
