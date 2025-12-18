<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="result">
    <h2>Application Submitted Successfully</h2>
    <hr>

    <?php
        echo "<p><b>Name:</b> " . $_POST['name'] . "</p>";
        echo "<p><b>Email:</b> " . $_POST['email'] . "</p>";
        echo "<p><b>Mobile:</b> " . $_POST['mobile'] . "</p>";
        echo "<p><b>Gender:</b> " . $_POST['gender'] . "</p>";
        echo "<p><b>Course:</b> " . $_POST['course'] . "</p>";
        echo "<p><b>Address:</b> " . $_POST['address'] . "</p>";
    ?>

</div>

</body>
</html>
