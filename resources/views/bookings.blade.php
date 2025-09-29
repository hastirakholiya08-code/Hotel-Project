@extends('layouts.auth')


@section('title','Bookings')
<!-- Remove integrity and crossorigin -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="fas fa-book"></i> All Bookings</h2>

    <div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Arrival</th>
                        <th>Departure</th>
                        <th>Adults</th>
                        <th>Kids</th>
                        <th>Payment</th>
                        <th>Total Amount</th>
                        <th>Requests</th>
                        <th>Created At</th>
                        <th>Action</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id ?? '-' }}</td>
                            <td>{{ $booking->first_name }} {{ $booking->last_name }}</td>
                            <td>{{ $booking->address }}</td>
                            <td>{{ $booking->phone }}</td>
                            <td>{{ $booking->email }}</td>
                            <td>{{ $booking->arrival }}</td>
                            <td>{{ $booking->departure }}</td>
                            <td>{{ $booking->adults }}</td>
                            <td>{{ $booking->kids ?? '-' }}</td>
                            <td>{{ $booking->payment }}</td>                          
                            <td>₹{{ $booking->total_amount }}</td>
                            <td>{{ $booking->requests ?? '-' }}</td>
                            <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('payment.page', ['total' => $booking->total_amount]) }}" 
                                class="btn btn-sm" 
                                style="background-color:#0233e0; color:white; border:none;">
                                    Pay ₹{{ $booking->total_amount }}
                                </a>
                            </td>
                            <td>
                                <!-- Delete icon -->
                                <a onclick="return confirm('Are you sure you want to delete this?');" 
                                href="{{ url('delete_book', $booking->id) }}" 
                                title="Delete Booking" class="me-2">
                                    <i class="fa-solid fa-trash" style="color: red; font-size:18px;"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="15">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
