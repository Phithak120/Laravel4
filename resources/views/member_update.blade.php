<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
</head>

<body>
    <h1>Edit Member Details</h1>
    <form action="/member/update2" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $result[0]->id }}">
        First name: <input type="text" name="firstname" value="{{ $result[0]->firstname }}"> <br />
        Last name: <input type="text" name="lastname" value="{{ $result[0]->lastname }}"> <br />
        Address: <br />
        <textarea name="address">{{ $result[0]->address }}</textarea> <br /><br />

        <input type="submit" value="Update Data">
    </form>
    <br>
    <a href="/member/all">กลับหน้ารายการ</a>
</body>

</html>