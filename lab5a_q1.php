<!DOCTYPE html>
<html lang="en">
<head>
  <title>Lab 5a Q1</title>
  <style>
    table { border-collapse: collapse; }
    td { padding: 6px 12px; border: 1px solid #ccc; }
  </style>
</head>
<body>
<?php
  $name    = "Zuhair bin Zailani";
  $matric  = "A1240102";
  $course  = "BIC21203 Web Development";
  $year    = "Year 3";
  $address = "No. 1, Jalan Example, Batu Pahat, Johor";
?>
<table>
  <tr><td>Name</td><td><?php echo $name; ?></td></tr>
  <tr><td>Matric Number</td><td><?php echo $matric; ?></td></tr>
  <tr><td>Course</td><td><?php echo $course; ?></td></tr>
  <tr><td>Year of Study</td><td><?php echo $year; ?></td></tr>
  <tr><td>Address</td><td><?php echo $address; ?></td></tr>
</table>
</body>
</html>