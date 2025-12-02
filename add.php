<?php
$servername="localhost";
$username="root";
$password="";
$database="attachment";
$conn=mysqli_connect($servername, $username, $password, $database);
if ($conn) {
    echo"submitted";
    # code...
} else {
    echo"failed";
    # code...
}

?>