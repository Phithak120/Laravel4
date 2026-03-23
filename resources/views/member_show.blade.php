<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Member Details</title>
</head>

<body>
    <h1>Member Details</h1>
    ID: {{ $result[0]->id }} <br />
    First Name: {{ $result[0]->firstname }} <br />
    Last Name: {{ $result[0]->lastname }} <br />
    Address: {{ $result[0]->address }} <br />
    <br>
    <a href="/member/all">กลับหน้ารายการ</a>
</body>

</html>