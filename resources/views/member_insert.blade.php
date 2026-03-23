10:41 Natchanon
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>:: ระบบสมาชิก (Member) ::</title>
</head>

<body>
    <h1>:: ระบบสมาชิก (Member) ::</h1>
    <form action="/member/insert2" method="post">
        @csrf
        First name: <input type="text" name="firstname"> <br />
        Last name: <input type="text" name="lastname"> <br />
        Address: <br />
        <textarea name="address"></textarea> <br /><br />

        <input type="submit" value="บันทึก">
        <input type="reset" value="ล้างข้อมูล">
    </form>
    <br>
    <a href="/member/all">กลับหน้ารายการ</a>
</body>

</html>