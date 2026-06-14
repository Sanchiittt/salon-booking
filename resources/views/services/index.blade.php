<!DOCTYPE html>
<html>
<head>
    <title>Services</title>
</head>
<body>

<h2>All Services</h2>

<a href="/services/create">Add New Service</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Duration</th>
    <th>Action</th>
</tr>

@foreach($services as $service)
<tr>
    <td>{{ $service->id }}</td>
    <td>{{ $service->name }}</td>
    <td>{{ $service->price }}</td>
    <td>{{ $service->duration }} minutes</td>
    <td>
        <a href="/services/delete/{{ $service->id }}">Delete</a>
    </td>
</tr>
@endforeach
</table>

</body>
</html>