<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h4>View Interns</h4>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>University ID</th>
            </tr>
           
        </thead>

        <tbody>
            <?php foreach($query as $val){?>
            <tr>
                <td><?= $val['id'] ?></td>
                <td><?= $val['first_name'] ?></td>
                <td><?= $val['last_name'] ?></td>
                <td><?= $val['university_id'] ?></td>

            </tr>
            <?php } ?>

        </tbody>


    </table>
</body>
</html>