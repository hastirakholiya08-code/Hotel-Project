@extends('layouts.auth')

@section('title', 'Hotel Booking')

@section('content')
<div style="min-height:100vh; display:flex; justify-content:center; align-items:center; background:#f5f5f5; margin:0; padding:0;">
    <div style="background:#fff; width:100%; height:100%; padding:30px; box-sizing:border-box;">
        <h1 style="text-align:center; margin-bottom:30px; font-family:Poppins, sans-serif;">Book Room</h1>

        <form action="{{ route('bookings.store') }}" method="POST" id="reservationForm" style="width:100%; margin:0;">
            @csrf

             {{-- Room Image --}}
            <div class="text-center mb-4">
                <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="img-fluid rounded shadow" style="max-height:250px;">
            </div>
            <!-- Name -->
            <div style="display:flex; flex-wrap:wrap; margin-bottom:15px;">
                <div style="flex:1; display:flex; flex-direction:column; margin-right:10px;">
                    <label>Full Name</label>
                    <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
                <div style="flex:1; display:flex; flex-direction:column; margin-left:10px;">
                    <label>&nbsp;</label>
                    <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
            </div>
            <!-- Address -->
            <div style="margin-bottom:15px; display:flex; flex-direction:column;">
                <label>Address</label>
                <input type="text" name="address" placeholder="Street Address" value="{{ old('address') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
            </div>

            <!-- Contact -->
            <div style="display:flex; flex-wrap:wrap; margin-bottom:15px;">
                <div style="flex:1; display:flex; flex-direction:column; margin-right:10px;">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="(123) 456-7890" value="{{ old('phone') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
                <div style="flex:1; display:flex; flex-direction:column; margin-left:10px;">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="example@example.com" value="{{ old('email') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
            </div>

            <!-- Dates -->
            <div style="display:flex; flex-wrap:wrap; margin-bottom:15px;">
                <div style="flex:1; display:flex; flex-direction:column; margin-right:10px;">
                    <label>Arrival Date & Time</label>
                    <input type="datetime-local" name="arrival" value="{{ old('arrival') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
                <div style="flex:1; display:flex; flex-direction:column; margin-left:10px;">
                    <label>Departure Date & Time</label>
                    <input type="datetime-local" name="departure" value="{{ old('departure') }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
            </div>

            <!-- Guests -->
            <div style="display:flex; flex-wrap:wrap; margin-bottom:15px;">
                <div style="flex:1; display:flex; flex-direction:column; margin-right:10px;">
                    <label>Number of Adults</label>
                    <input type="number" name="adults" min="1" value="{{ old('adults',1) }}" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
                <div style="flex:1; display:flex; flex-direction:column; margin-left:10px;">
                    <label>Number of Kids</label>
                    <input type="number" name="kids" min="0" value="{{ old('kids',0) }}" style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                </div>
            </div>

            <!-- Payment Method -->
            <div style="margin-bottom:15px; display:flex; flex-direction:column;">
                <label>Payment Method</label>
                <select name="payment" required style="padding:10px; border-radius:6px; border:1px solid #ccc; width:100%;">
                    <option value="check" {{ old('payment') == 'check' ? 'selected' : '' }}>Check</option>
                    <option value="paypal" {{ old('payment') == 'paypal' ? 'selected' : '' }}>Paypal</option>
                </select>
            </div>

            <!-- Rooms + Special Requests -->
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:10px;">

               <!-- Left Column: Rooms + Total -->
               <div style="flex:1 1 38%; min-width:300px;">
                  <label>Rooms</label>
                  @php
                        $rooms = [
                           'Deluxe'=>2000, 
                           'Suite'=>2500, 
                           'Villa'=>3000, 
                           'Standard'=>3500
                        ];
                  @endphp
                  @foreach($rooms as $name => $price)
                  <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        <input type="checkbox" name="rooms[{{ $name }}][selected]" class="room" data-price="{{ $price }}" {{ $name == 'Deluxe' ? 'checked' : '' }}>
                        <span>{{ $name }} (₹ {{ $price }})</span>
                        <input type="number" name="rooms[{{ $name }}][qty]" class="room-qty" value="1" min="1" style="width:60px; padding:5px; border-radius:6px; border:1px solid #ccc;">
                  </div>
                  @endforeach

                  <!-- Total -->
                  <div style="text-align:right; font-weight:600; font-size:1.1rem; margin-top:10px;">
                        Total: ₹ <span id="totalAmount">0</span>
                  </div>
                  <input type="hidden" name="total_amount" id="total_amount">
               </div>

               <!-- Right Column: Special Requests -->
               <div style="flex:1 1 35%; min-width:250px; display:flex; flex-direction:column;">
                  <label>Special Requests</label>
                  <textarea name="requests" placeholder="Type here..." rows="8"  style="padding:10px; border-radius:6px; border:1px solid #ccc; width:80%;">{{ old('requests') }}</textarea>
               </div>

            </div>

            <!-- Submit Button -->
            <button type="submit" style="width:100%; padding:15px; background-color:#007bff; color:#fff; border:none; border-radius:8px; font-size:1.1rem; cursor:pointer;">
                Book Now
            </button>
        </form>
    </div>
</div>

<script>
function updateTotal() {
    let total = 0;
    document.querySelectorAll('.room').forEach(checkbox => {
        const qty = checkbox.parentElement.querySelector('.room-qty').value;
        if(checkbox.checked) {
            total += parseInt(checkbox.dataset.price) * parseInt(qty);
        }
    });
    document.getElementById('totalAmount').innerText = total;
    document.getElementById('total_amount').value = total;
}

document.querySelectorAll('.room, .room-qty').forEach(el => {
    el.addEventListener('change', updateTotal);
});

updateTotal();
</script>
@endsection
