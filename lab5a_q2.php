<!DOCTYPE html>
<html>
<head><title>Lab 5a Q2</title>
<style>
  table { border-collapse: collapse; }
  th, td { border: 1px solid #333; padding: 6px 14px; }
  th { background: #eee; }
</style>
</head>
<body>
<?php
$students = [
  ['name' => 'Alice', 'program' => 'BIP', 'age' => 21],
  ['name' => 'Bob',   'program' => 'BIS', 'age' => 20],
  ['name' => 'Raju',  'program' => 'BIT', 'age' => 22]
];
?>
<table>
  <tr><th>Name</th><th>Program</th><th>Age</th></tr>
  <?php foreach ($students as $s): ?>
    <tr>
      <td><?php echo $s['name']; ?></td>
      <td><?php echo $s['program']; ?></td>
      <td><?php echo $s['age']; ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>