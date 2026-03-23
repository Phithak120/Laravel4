<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Member List</title>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 10px;
        }
    </style>
</head>

<body>
    <h1>Member List</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($result as $rs)
                <tr>
                    <td>{{ $rs->id }}</td>
                    <td>{{ $rs->firstname }}</td>
                    <td>{{ $rs->lastname }}</td>
                    <td>{{ $rs->address }}</td>
                    <td>
                        <a href="/member/show/{{ $rs->id }}">View</a> |
                        <a href="/member/update/{{ $rs->id }}">Edit</a> |
                        <a href="/member/delete/{{ $rs->id }}" onclick="return confirm('ยืนยันการลบข้อมูล?')">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <a href="/member/insert">+ เพิ่มสมาชิกใหม่</a>
</body>

</html>