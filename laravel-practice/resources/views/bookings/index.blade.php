@if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Acction</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($bookings as $bookingV) 
        
            <tr>
                <td>{{$bookingV->id}}</td>
                <td>{{$bookingV->amount}}</td>
                <td>{{$bookingV->status}}</td>
                <td><form action="/bookings/{{$bookingV->id}}" method="POST" onsubmit="return confirm('Do you really want to delete this reservation?')"> 
                        @csrf
                        @method('delete')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        
        @endforeach
    </tbody>
</table>