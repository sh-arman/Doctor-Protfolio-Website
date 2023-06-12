<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Appointment | Dr MA Halim Khan</title>
</head>
<body>
    {{-- <h1>Test EMAIL</h1> --}}
    <p>Patient name: {{ $data['name'] }}</p>
    <p>Patient email: <a href ="mailto: {{ $data['email'] }}">{{ $data['email'] }}</a></p>
    <p>Patient phone: <a href="tel:{{ $data['phone'] }}">{{ $data['phone'] }}</a></p>
    <p>Requested date: {{ $data['date'] }}</p>
    <p>Requested location: {{ $data['location'] }}</p>
    <p>Patient message: {{ $data['msg'] }}</p>
</body>
</html>
