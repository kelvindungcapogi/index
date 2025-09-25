<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject</title>
</head>
<body>
    <h2>Select Your Favorite subject</h2>
    <form action="" method="post">
        <input type="checkbox" name="subjects[]" id=""value="Math">Math<br>
        <input type="checkbox" name="subjects[]" id=""value="science">science<br>
        <input type="checkbox" name="subjects[]" id=""value="English">English<br>
        <input type="checkbox" name="subjects[]" id=""value="Rizal">Rizal<br>
        <input type="checkbox" name="subjects[]" id=""value="PathFith">PathFith<br>
        <input type="submit" value="submit">
    </form>
    <?php
    if (isset($_post [submit]))
    { if (!empty($_post ['subject']))
echo "<h3> you have selected </h3>";
foreach ($_POST['subjects'] as $subjects) {
    echo"$subjects";
}
        echo "<p>Please Select Atleast one (1) subject.</p>"
 }

    ?>
</body>
</html>