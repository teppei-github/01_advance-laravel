<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>従業員一覧</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>名前</th>
            <th>メール</th>
            <th>部署</th>
        </tr>
        <?php foreach ($employees as $emp) : ?>
            <tr>
                <td> <?php echo $emp->id; ?> </td>
                <td> <?php echo $emp->name; ?> </td>
                <td> <?php echo $emp->email; ?> </td>
                <td> <?php echo $emp->busho; ?> </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>