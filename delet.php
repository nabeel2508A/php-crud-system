<?php
include "connection.php";
$id = $_GET["id"];

$q = "DELETE FROM student where id= '$id'";

$res = mysqli_query($conn,$q);
if($res){
    echo "<script>
    alert ('Data Deleted Successfully')
    window.location.href = 'view.php'
    </script>";
}else{
    echo "<script>
    alert ('Failed')
    window.location.href = 'view.php'
    </script>";
}