<form action="/bookings/{{$bookingF->id}}" method="post">
    @csrf
    @method('PATCH')
    <input type="number" name="amount" value="{{ old('amount', $bookingF->amount)}}" step="0.01">
    @error('amount')
    <div>{{$message}}</div>
    @enderror
    <button type="submit">Submit</button>

</form>