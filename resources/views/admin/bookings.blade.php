<!DOCTYPE html>
<html>
<head>
<title>Bookings</title>
</head>
<body>

<h2>All Appointments</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Service</th>
<th>Date</th>
<th>Time</th>
</tr>

@foreach($bookings as $booking)
<tr>
<td>{{ $booking->id }}</td>
<td>{{ $booking->customer_name }}</td>
<td>{{ $booking->service->name }}</td>
<td>{{ $booking->date }}</td>
<td>{{ $booking->time }}</td>
</tr>
@endforeach

</table>

</body>
</html>