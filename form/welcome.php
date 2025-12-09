<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Welcome Page</h1>
    <!-- display list of submitted data -->
     <ol>
        <p>List of Student Data</p>
        <li>Username <?php echo $_GET["username"]; ?></li>
        <li>Email <?php echo $_GET["email"]; ?></li>
        <li>Password <?php echo $_GET["password"]; ?></li>
     </ol>
</body>
</html>