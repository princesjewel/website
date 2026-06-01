<?php

$sname="localhost";
$uname="root";
$password="";
$db_name ="Types_of_Weather";

$conn =mysqli_connect($sname, $uname, $password, $db_name);


if(!$conn) {
    echo "Connection failed!";
}