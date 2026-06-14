<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
</head>
<body>

<h2>Book Appointment</h2>

<form method="POST" action="/book">
@csrf

<label>Your Name</label><br>
<input type="text" name="customer_name"><br><br>

<label>Select Service</label><br>
<select name="service_id">
@foreach($services as $service)
<option value="{{ $service->id }}">
{{ $service->name }} (₹{{ $service->price }})
</option>
@endforeach
</select><br><br>

<label>Date</label><br>
<input type="date" name="date"><br><br>

<label>Time</label><br>
<input type="time" name="time"><br><br>

<button type="submit">Book Appointment</button>

</form>

</body>
</html>
