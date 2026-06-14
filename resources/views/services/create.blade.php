<!DOCTYPE html>
<html>
<head>
    <title>Add Service</title>
</head>
<body>

<h2>Add New Service</h2>

<form method="POST" action="/services">
    @csrf

    <label>Service Name</label><br>
    <input type="text" name="name"><br><br>

    <label>Price</label><br>
    <input type="number" name="price"><br><br>

    <label>Duration (minutes)</label><br>
    <input type="number" name="duration"><br><br>

    <button type="submit">Add Service</button>

</form>

</body>
</html>