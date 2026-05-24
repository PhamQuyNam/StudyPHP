<?php
 $servername = "localhost";
 $username = "root";
 $port = "3307";
 $password = "";
 $dbname ="staff";

//  $conn = mysqli_connect($servername, $username, $password, $dbname);
//  try{
//    $conn = new PDO("mysql:host=localhost;dbname=staff;charset=utf8mb4", "root", "");
//    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//    echo "Connected successfully";
//  }catch(PDOException $e){
//    echo "Connection failed: " . $e->getMessage();
//  }

 try{
   $conn = new PDO("mysql:host=$servername;dbname=$dbname;port=$port", $username, $password);
   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  //  echo "Connected successfully";
 }catch(PDOException $e){
  //  echo "Connection failed: " . $e->getMessage();
 }

//  if(!$conn){
//     die("connection failed: " . mysqli_connect_error());
//  }

//  echo "Connection successfull";
?>
