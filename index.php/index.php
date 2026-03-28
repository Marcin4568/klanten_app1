<?php
require 'db.php'; // connectie maken
$stmt = $pdo->query('SELECT * FROM customers ORDER BY name');
$customers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Customer List</title>
</head>
<body>
<div class="container mt-4">
<h2>Customers</h2>
<table class="table table-striped">
<tr><th>Name</th><th>Address</th><th>City</th><th>Email</th><th>Actions</th></tr>
<?php foreach($customers as $c): ?>
<tr>
<td><?= htmlspecialchars($c['name']) ?></td>
<td><?= htmlspecialchars($c['address']) ?></td>
<td><?= htmlspecialchars($c['city']) ?></td>
<td><?= htmlspecialchars($c['email']) ?></td>
<td>
<a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<a href="add.php" class="btn btn-primary">Add Customer</a>
</div>
</body>
</html>