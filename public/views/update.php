<?php
// This file should only be accessed through index.php with action=update
if (!isset($vehicle) || !isset($router)) {
    header('Location: ../index.php');
    exit;
}
?>

<?php include 'header.php'; ?>

<h1 class="page-title mb-3">Update Vehicle</h1>

<?php if ($error): ?>
<div class="alert alert-danger" role="alert">
    <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<?php if ($vehicle): ?>
<form id="formUpdate" method="post" action="index.php?action=update&id=<?php echo $vehicle->getId(); ?>" class="row g-3 needs-validation" novalidate>
  <div class="col-12 col-md-6">
    <label class="form-label">Vehicle Name</label>
    <input name="name" class="form-control" required 
           value="<?php echo htmlspecialchars($data['name'] ?? $vehicle->getName()); ?>">
  </div>
  <div class="col-12 col-md-6">
    <label class="form-label">Vehicle Type</label>
    <input name="vtype" class="form-control" required placeholder="Car / Bike / SUV …"
           value="<?php echo htmlspecialchars($data['type'] ?? $vehicle->getType()); ?>">
  </div>
  <div class="col-12 col-md-4">
    <label class="form-label">Price (USD)</label>
    <input name="price" type="number" step="0.01" class="form-control" required
           value="<?php echo htmlspecialchars($data['price'] ?? $vehicle->getPrice()); ?>">
  </div>
  <div class="col-12 col-md-8">
    <label class="form-label">Image URL</label>
    <input name="image_url" id="update_image" class="form-control" placeholder="https://…"
           value="<?php echo htmlspecialchars($data['image'] ?? $vehicle->getImage()); ?>">
  </div>
  <div class="col-12">
    <img id="updatePreview" class="w-100 rounded-3 <?php echo ($vehicle->getImage() ? '' : 'd-none'); ?>" 
         style="max-height:260px;object-fit:cover" alt="Preview"
         src="<?php echo htmlspecialchars($vehicle->getImage()); ?>">
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-brand rounded-3" type="submit">Update</button>
    <a class="btn btn-outline-secondary rounded-3" href="index.php">Cancel</a>
  </div>
</form>
<?php endif; ?>

<script>
  bindPreview('#update_image','#updatePreview');
  
  // Bootstrap validation
  document.querySelector('#formUpdate').addEventListener('submit', function(e){
    if(!this.checkValidity()){ 
      e.preventDefault(); 
      e.stopPropagation(); 
    }
    this.classList.add('was-validated');
  });
  
  // Trigger preview on page load if image URL exists
  document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('update_image');
    if (imageInput && imageInput.value) {
      imageInput.dispatchEvent(new Event('input'));
    }
  });
</script>

<?php include 'footer.php'; ?>
