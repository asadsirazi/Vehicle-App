<?php include VIEW_PATH . 'header.php'; ?>

<?php if ($successMessage): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($successMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($errorMessage): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($errorMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="page-title mb-1">Vehicle Listing</h1>
    <div class="text-muted">Browse all vehicles</div>
  </div>
  <a class="btn btn-brand rounded-3" href="<?php echo '?action=create'; ?>">➕ Add Vehicle</a>
</div>
<hr class="mb-4" style="border-color: var(--brand-green)">

<!-- Search and Filter Section -->
<div class="search-wrap p-3 mb-4">
  <div class="row g-3">
    <div class="col-md-6">
      <input type="text" id="q" class="form-control" placeholder="Search by name or type...">
    </div>
    <div class="col-md-4">
      <select id="sortSelect" class="form-select">
        <option value="">Sort by...</option>
        <option value="name_asc">Name A-Z</option>
        <option value="price_asc">Price Low to High</option>
        <option value="price_desc">Price High to Low</option>
      </select>
    </div>
    <div class="col-md-2">
      <button id="btnClientFilter" class="btn btn-outline-primary w-100">Filter</button>
    </div>
  </div>
</div>

<div id="grid" class="row g-4">
  <?php if (!empty($vehicles)): ?>
    <?php foreach ($vehicles as $vehicle): ?>
      <div class="col-sm-6 col-lg-4 vehicle-item" 
           data-name="<?php echo htmlspecialchars($vehicle->getName()); ?>" 
           data-type="<?php echo htmlspecialchars($vehicle->getType()); ?>" 
           data-price="<?php echo $vehicle->getPrice(); ?>">
        <div class="vehicle-card h-100">
          <img class="vehicle-img" 
               src="<?php echo htmlspecialchars($vehicle->getImage() ?: 'https://via.placeholder.com/400x210?text=No+Image'); ?>" 
               alt="<?php echo htmlspecialchars($vehicle->getName()); ?>"
               onerror="this.src='https://via.placeholder.com/400x210?text=No+Image'">
          <div class="p-3">
            <h5 class="vehicle-title"><?php echo htmlspecialchars($vehicle->getName()); ?></h5>
            <span class="chip">Type: <?php echo htmlspecialchars($vehicle->getType()); ?></span>
            <div class="mt-2">Price: <span class="vehicle-price"><?php echo $vehicle->getFormattedPrice(); ?></span></div>
            <div class="d-flex gap-2 mt-3">
              <button class="btn btn-sm btn-success rounded-3" onclick="viewVehicle(<?php echo $vehicle->getId(); ?>)" title="View Details">
                <i class="bi bi-eye"></i> View
              </button>
              <a class="btn btn-sm btn-primary rounded-3" href="<?php echo '?action=update&id=' . $vehicle->getId(); ?>" title="Edit Vehicle">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <a class="btn btn-sm btn-danger rounded-3" href="<?php echo '?action=delete&id=' . $vehicle->getId(); ?>" title="Delete Vehicle">
                <i class="bi bi-trash"></i> Delete
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<div id="emptyState" class="empty <?php echo empty($vehicles) ? '' : 'd-none'; ?>">
  No vehicles found. Click "Add Vehicle" to add a new one.
</div>

<!-- Vehicle View Modal -->
<div class="modal fade" id="vehicleModal" tabindex="-1" aria-labelledby="vehicleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content vehicle-modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="vehicleModalLabel">Vehicle Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div id="modalContent">
          <div class="text-center p-4">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading vehicle details...</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.vehicle-modal-content {
  border-radius: 20px;
  border: none;
  box-shadow: 0 20px 60px rgba(0,0,0,0.1);
}

.modal-vehicle-image {
  width: 100%;
  height: 300px;
  object-fit: cover;
  border-radius: 15px 15px 0 0;
}

.modal-vehicle-info {
  padding: 2rem;
}

.modal-vehicle-name {
  font-size: 1.8rem;
  font-weight: 800;
  color: var(--ink);
  margin-bottom: 0.5rem;
}

.modal-vehicle-type {
  background: var(--brand-green);
  color: white;
  padding: 0.4rem 1rem;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
  display: inline-block;
  margin-bottom: 1.5rem;
}

.modal-detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 2rem;
}

.modal-detail-item {
  background: var(--bg);
  padding: 1rem;
  border-radius: 12px;
  border: 1px solid var(--line);
}

.modal-detail-label {
  font-size: 0.85rem;
  color: var(--muted);
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.modal-detail-value {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--ink);
}

.modal-price-value {
  color: var(--brand-green);
  font-size: 1.5rem;
}

.modal-actions {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.modal-actions .btn {
  border-radius: 10px;
  font-weight: 600;
  padding: 0.6rem 1.2rem;
}

@media (max-width: 768px) {
  .modal-detail-grid {
    grid-template-columns: 1fr;
  }
  
  .modal-vehicle-info {
    padding: 1.5rem;
  }
  
  .modal-actions {
    flex-direction: column;
  }
}
</style>

<script>
  // Client-side filter/sort functionality
  const $ = s=>document.querySelector(s); 
  const $$=s=>Array.from(document.querySelectorAll(s));
  
  function renderClient(){
    const q=($('#q').value||'').toLowerCase(); 
    const sort=$('#sortSelect').value;
    const items=$$('.vehicle-item');
    
    // Filter items
    items.forEach(it=>{
      const name=(it.dataset.name||'').toLowerCase(); 
      const type=(it.dataset.type||'').toLowerCase();
      it.classList.toggle('d-none', q && !(name.includes(q)||type.includes(q)));
    });
    
    // Sort visible items
    const grid=$('#grid'); 
    const vis=items.filter(i=>!i.classList.contains('d-none'));
    
    vis.sort((a,b)=>{
      if(sort==='price_asc') return (+a.dataset.price)-(+b.dataset.price);
      if(sort==='price_desc') return (+b.dataset.price)-(+a.dataset.price);
      if(sort==='name_asc') return (a.dataset.name||'').localeCompare(b.dataset.name||'');
      return 0;
    }); 
    
    // Re-append in sorted order
    vis.forEach(n=>grid.appendChild(n));
    
    // Show/hide empty state
    $('#emptyState').classList.toggle('d-none', vis.length>0);
  }
  
  // Vehicle Modal functionality
  async function viewVehicle(vehicleId) {
    const modal = new bootstrap.Modal(document.getElementById('vehicleModal'));
    const modalContent = document.getElementById('modalContent');
    
    // Show loading spinner
    modalContent.innerHTML = `
      <div class="text-center p-4">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Loading vehicle details...</p>
      </div>
    `;
    
    modal.show();
    
    try {
      const response = await fetch(`index.php?action=api_get_vehicle&id=${vehicleId}`);
      const data = await response.json();
      
      if (data.success) {
        const vehicle = data.vehicle;
        modalContent.innerHTML = `
          <div class="modal-vehicle-container">
            <img src="${vehicle.image || 'https://via.placeholder.com/600x300?text=No+Image'}" 
                 alt="${vehicle.name}" 
                 class="modal-vehicle-image"
                 onerror="this.src='https://via.placeholder.com/600x300?text=No+Image'">
            
            <div class="modal-vehicle-info">
              <h3 class="modal-vehicle-name">${vehicle.name}</h3>
              <span class="modal-vehicle-type">${vehicle.type}</span>
              
              <div class="modal-detail-grid">
                <div class="modal-detail-item">
                  <div class="modal-detail-label">Vehicle ID</div>
                  <div class="modal-detail-value">#${vehicle.id}</div>
                </div>
                <div class="modal-detail-item">
                  <div class="modal-detail-label">Type</div>
                  <div class="modal-detail-value">${vehicle.type}</div>
                </div>
                <div class="modal-detail-item">
                  <div class="modal-detail-label">Price</div>
                  <div class="modal-detail-value modal-price-value">${vehicle.formattedPrice}</div>
                </div>
                <div class="modal-detail-item">
                  <div class="modal-detail-label">Status</div>
                  <div class="modal-detail-value">
                    <span class="badge bg-success">Available</span>
                  </div>
                </div>
              </div>
              
              <div class="modal-actions">
                <a href="index.php?action=update&id=${vehicle.id}" class="btn btn-primary">
                  <i class="bi bi-pencil"></i> Edit Vehicle
                </a>
                <a href="index.php?action=delete&id=${vehicle.id}" class="btn btn-danger">
                  <i class="bi bi-trash"></i> Delete Vehicle
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                  <i class="bi bi-x-lg"></i> Close
                </button>
              </div>
            </div>
          </div>
        `;
      } else {
        modalContent.innerHTML = `
          <div class="text-center p-4">
            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Vehicle Not Found</h5>
            <p class="text-muted">The requested vehicle could not be found.</p>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        `;
      }
    } catch (error) {
      console.error('Error fetching vehicle:', error);
      modalContent.innerHTML = `
        <div class="text-center p-4">
          <i class="bi bi-wifi-off text-danger" style="font-size: 3rem;"></i>
          <h5 class="mt-3">Connection Error</h5>
          <p class="text-muted">Unable to load vehicle details. Please try again.</p>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      `;
    }
  }
  
  // Event listeners
  $('#btnClientFilter').addEventListener('click', renderClient);
  $('#q').addEventListener('input', renderClient);
  $('#sortSelect').addEventListener('change', renderClient);
  
  // Initial render
  renderClient();
</script>

<?php include VIEW_PATH . 'footer.php'; ?>
