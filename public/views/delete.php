<?php
// This file should only be accessed through index.php with action=delete
if (!isset($vehicle) || !isset($router)) {
    header('Location: ../index.php');
    exit;
}
?>

<?php include 'header.php'; ?>

<h1 class="page-title mb-2">Delete Vehicle</h1>
<p class="text-muted">Are you sure you want to delete this vehicle?</p>

<?php if ($error): ?>
<div class="alert alert-danger" role="alert">
    <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<?php if ($vehicle): ?>
<div class="alert alert-warning shadow-sm">
  <div class="d-flex align-items-center">
    <?php if ($vehicle->getImage()): ?>
    <img src="<?php echo htmlspecialchars($vehicle->getImage()); ?>" 
         alt="<?php echo htmlspecialchars($vehicle->getName()); ?>"
         style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px; margin-right: 15px;"
         onerror="this.style.display='none'">
    <?php endif; ?>
    <div>
      <strong><?php echo htmlspecialchars($vehicle->getName()); ?></strong><br>
      <small class="text-muted">Type: <?php echo htmlspecialchars($vehicle->getType()); ?> | Price: <?php echo $vehicle->getFormattedPrice(); ?></small>
    </div>
  </div>
</div>

<form method="post" action="index.php?action=delete&id=<?php echo $vehicle->getId(); ?>" class="d-flex gap-2 align-items-center">
  <button class="btn btn-danger rounded-3" type="submit" onclick="return confirm('Are you sure you want to delete this vehicle? This action cannot be undone.');">Yes, Delete</button>
  <a class="btn btn-outline-secondary rounded-3" href="index.php">Cancel</a>
</form>
<?php endif; ?>

<?php include 'footer.php'; ?>
