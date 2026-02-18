<?php
// Determine user role for sidebar rendering
$role = $_SESSION['role'] ?? 'guest';
?>

<div class="sidebar d-flex flex-column p-3" id="sidebar">
    <ul class="nav nav-pills flex-column mb-auto">
        
        <!-- Dashboard Link (Common) -->
        <li class="nav-item">
            <a href="/<?php echo $role; ?>/dashboard.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <?php if($role === 'admin'): ?>
            <!-- Admin Links -->
            <li>
                <a href="/admin/users.php" class="nav-link">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li>
                <a href="/admin/transporters.php" class="nav-link">
                    <i class="fas fa-building"></i> Transporters
                </a>
            </li>
            <li>
                <a href="/admin/drivers.php" class="nav-link">
                    <i class="fas fa-id-card"></i> Drivers
                </a>
            </li>
            <li>
                <a href="/admin/vehicles.php" class="nav-link">
                    <i class="fas fa-truck"></i> Vehicles
                </a>
            </li>
            <li>
                <a href="/admin/loads.php" class="nav-link">
                    <i class="fas fa-boxes"></i> Loads
                </a>
            </li>
            <li>
                <a href="/admin/accounting.php" class="nav-link">
                    <i class="fas fa-file-invoice-dollar"></i> Accounting
                </a>
            </li>

        <?php elseif($role === 'transporter'): ?>
            <!-- Transporter Links -->
            <li>
                <a href="/transporter/my-vehicles.php" class="nav-link">
                    <i class="fas fa-truck"></i> My Vehicles
                </a>
            </li>
            <li>
                <a href="/transporter/my-drivers.php" class="nav-link">
                    <i class="fas fa-id-card"></i> My Drivers
                </a>
            </li>
            <li>
                <a href="/transporter/loads.php" class="nav-link">
                    <i class="fas fa-boxes"></i> Find/Add Loads
                </a>
            </li>
             <li>
                <a href="/transporter/expenses.php" class="nav-link">
                    <i class="fas fa-wallet"></i> Expenses
                </a>
            </li>

        <?php elseif($role === 'driver'): ?>
            <!-- Driver Links -->
            <li>
                <a href="/driver/my-trips.php" class="nav-link">
                    <i class="fas fa-route"></i> My Trips
                </a>
            </li>
            <li>
                <a href="/driver/payments.php" class="nav-link">
                    <i class="fas fa-money-bill-wave"></i> Payments
                </a>
            </li>
        <?php endif; ?>

        <li>
            <hr>
        </li>
        <li>
            <a href="/logout.php" class="nav-link link-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
