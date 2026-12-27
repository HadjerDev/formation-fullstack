<form method="POST" action="/bookings">
    @csrf
    <label for="amount"> Booking amount (CAD)</label>
    <input type="number" id="amount" name="amount" required min="1" step="0.01" >


    @error('amount')
    <p style="color:red;">{{ $message }}</p>
    @enderror

    <button type="submit">Process booking</button>
</form>
