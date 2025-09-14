<?php
// This file should only be accessed through index.php with action=view
if (!isset($vehicle) || !isset($router)) {
    header('Location: index.php');
    exit;
}
?>

<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-3">
                <a href="index.php" class="btn btn-outline-secondary me-3">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
                <h1 class="page-title mb-0">Vehicle Details</h1>
            </div>

            <?php if ($vehicle): ?>
            <div class="vehicle-detail-card">
                <div class="row g-0">
                    <div class="col-md-6">
                        <div class="vehicle-image-container">
                            <img src="<?php echo htmlspecialchars($vehicle->getImage() ?: 'https://via.placeholder.com/600x400?text=No+Image'); ?>" 
                                 alt="<?php echo htmlspecialchars($vehicle->getName()); ?>"
                                 class="vehicle-detail-img"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=No+Image'">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="vehicle-info">
                            <div class="vehicle-header mb-4">
                                <h2 class="vehicle-name"><?php echo htmlspecialchars($vehicle->getName()); ?></h2>
                                <span class="vehicle-type-badge"><?php echo htmlspecialchars($vehicle->getType()); ?></span>
                            </div>
                            
                            <div class="vehicle-details mb-4">
                                <div class="detail-item">
                                    <label class="detail-label">Vehicle ID</label>
                                    <span class="detail-value">#<?php echo $vehicle->getId(); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label class="detail-label">Type</label>
                                    <span class="detail-value"><?php echo htmlspecialchars($vehicle->getType()); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label class="detail-label">Price</label>
                                    <span class="detail-value price-highlight"><?php echo $vehicle->getFormattedPrice(); ?></span>
                                </div>
                            </div>

                            <div class="vehicle-actions d-flex gap-2">
                                <a href="index.php?action=update&id=<?php echo $vehicle->getId(); ?>" 
                                   class="btn btn-primary btn-lg">
                                    <i class="bi bi-pencil"></i> Edit Vehicle
                                </a>
                                <a href="index.php?action=delete&id=<?php echo $vehicle->getId(); ?>" 
                                   class="btn btn-danger btn-lg">
                                    <i class="bi bi-trash"></i> Delete Vehicle
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.vehicle-detail-card {
    background: var(--card);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid var(--line);
}

.vehicle-image-container {
    position: relative;
    height: 400px;
    overflow: hidden;
}

.vehicle-detail-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.vehicle-info {
    padding: 2rem;
    height: 400px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.vehicle-header {
    border-bottom: 2px solid var(--line);
    padding-bottom: 1rem;
}

.vehicle-name {
    font-size: 2rem;
    font-weight: 800;
    color: var(--ink);
    margin-bottom: 0.5rem;
}

.vehicle-type-badge {
    background: var(--brand-green);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--line);
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 600;
    color: var(--muted);
    font-size: 0.9rem;
}

.detail-value {
    font-weight: 700;
    color: var(--ink);
    font-size: 1.1rem;
}

.price-highlight {
    color: var(--brand-green);
    font-size: 1.5rem;
    font-weight: 800;
}

.vehicle-actions .btn {
    border-radius: 12px;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
}

@media (max-width: 768px) {
    .vehicle-detail-card .row {
        flex-direction: column;
    }
    
    .vehicle-image-container {
        height: 250px;
    }
    
    .vehicle-info {
        height: auto;
        padding: 1.5rem;
    }
    
    .vehicle-name {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'footer.php'; ?>
