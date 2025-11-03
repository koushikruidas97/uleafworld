<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
<h1>Welcome Admin, {{ session('user')->name }}</h1>
<a href="/logout">Logout</a>
</body>
</html>
