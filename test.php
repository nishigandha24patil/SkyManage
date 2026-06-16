<?php
$con = mysqli_connect(
    "localhost",
    "root",
    "mysql",
    "dbms"
);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "✅ Database connected successfully!";
?>