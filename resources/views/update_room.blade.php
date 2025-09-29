@extends('layouts.app')

@section('title','Update Room')

@section('content')
<div class="container my-4">
    <h3>✏️ Update Room</h3>

    <form action="{{ route('room_update.save', $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Room Image -->
        <div class="mb-3">
            <label class="form-label">Room Image</label>
            <input type="file" class="form-control" name="image">
            @if($room->image)
                <img src="{{ asset('storage/'.$room->image) }}" alt="Room Image" width="120" class="mt-2 rounded">
            @endif
        </div>

        <!-- Room Type -->
        <div class="mb-3">
            <label class="form-label">Room Type</label>
            <select class="form-select" name="type">
                <option value="Deluxe" {{ $room->type == 'Deluxe' ? 'selected' : '' }}>D - Deluxe</option>
                <option value="Suite" {{ $room->type == 'Suite' ? 'selected' : '' }}>S - Suite</option>
                <option value="Villa" {{ $room->type == 'Villa' ? 'selected' : '' }}>V - Villa</option>
                <option value="Standard" {{ $room->type == 'Standard' ? 'selected' : '' }}>T - Standard</option>
            </select>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="3">{{ $room->description }}</textarea>
        </div>

        <!-- Price & Capacity -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Price/Night</label>
                <input type="text" class="form-control" name="price" value="{{ $room->price }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Capacity</label>
                <input type="number" class="form-control" name="capacity" value="{{ $room->capacity }}">
            </div>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="Available"   {{ $room->status == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Occupied"    {{ $room->status == 'Occupied' ? 'selected' : '' }}>Occupied</option>
                <option value="Cleaning"    {{ $room->status == 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
                <option value="Maintenance" {{ $room->status == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-success">Update Room</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
