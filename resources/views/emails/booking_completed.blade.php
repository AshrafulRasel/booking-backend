<!DOCTYPE html>
<html>
<head>
    <title>Booking Completed</title>
</head>
<body>
    <h1>Booking Confirmation</h1>
    <p>Dear {{ $booking->user->name }},</p>
    <p>Your booking with ID #{{ $booking->id }} has been successfully completed.</p>
    <p>Thank you for choosing us!</p>
</body>
</html>