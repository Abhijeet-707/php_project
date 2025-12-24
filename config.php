<!--
1.Create database "railway"
create database railway;

2.Create table "users" with query
CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(255) NOT NULL UNIQUE,
email VARCHAR(255) NULL,
password VARCHAR(255) NOT NULL,
create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
); -->

<?php

$host="localhost";
$username="root";
$password="";
$dbname="railway";

//Create mysqli object
$con = new mysqli($host,$username,$password,$dbname);

//chech connection
if($con->connect_error)
{
    die("Connection Failed" . $con->connect_error);
}
else
{
    //echo "Connection Done";
}