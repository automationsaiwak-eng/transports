<?php
// transporter/dashboard.php
include '../api/middleware/auth.php';
requireRole('transporter');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4 text-primary fw-bold">Transporter Dashboard</h2>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card card-dashboard bg-primary-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">My Vehicles</h5>
                        <h2 class="fw-bold" id="totalVehicles">Loading...</h2>
                        <i class="fas fa-truck fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-dashboard bg-success-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Active Loads</h5>
                        <h2 class="fw-bold" id="activeLoads">Loading...</h2>
                        <i class="fas fa-boxes fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-dashboard bg-warning-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Completed Trips</h5>
                        <h2 class="fw-bold" id="completedTrips">Loading...</h2>
                        <i class="fas fa-check-circle fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-dashboard bg-danger-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Pending Balance</h5>
                        <h2 class="fw-bold" id="pendingBalance">Loading...</h2>
                        <i class="fas fa-wallet fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Recent Activity -->
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold">Recent Loads</h5>
                    </div>
                    <div class="card-body">
                         <div class="table-responsive">
                             <table class="table table-hover" id="recentLoadsTable">
                                 <thead>
                                     <tr>
                                         <th>ID</th>
                                         <th>Route</th>
                                         <th>Amount</th>
                                         <th>Status</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <tr><td colspan="4" class="text-center">Loading...</td></tr>
                                 </tbody>
                             </table>
                         </div>
                    </div>
                </div>
            </div>
            
            <!-- Earnings Stats -->
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold">Earnings summary</h5>
                    </div>
                    <div class="card-body text-center p-5">
                         <h1 class="display-4 fw-bold text-success" id="monthlyEarnings">$0</h1>
                         <p class="text-muted">Total Earnings (This Month)</p>
                         <a href="/transporter/ledger.php" class="btn btn-outline-primary btn-sm">View Ledger</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetchStats();
    fetchRecentLoads();
});

async function fetchStats() {
    try {
        const response = await fetch('/api/transporter/dashboard_stats.php');
        const data = await response.json();
        if (response.ok) {
            document.getElementById('totalVehicles').textContent = data.total_vehicles;
            document.getElementById('activeLoads').textContent = data.active_loads;
            document.getElementById('completedTrips').textContent = data.completed_trips;
            document.getElementById('pendingBalance').textContent = '$' + parseFloat(data.pending_balance).toFixed(2);
            document.getElementById('monthlyEarnings').textContent = '$' + parseFloat(data.monthly_earnings).toFixed(2);
        }
    } catch (e) { console.error(e); }
}

async function fetchRecentLoads() {
    // We can use a transporter-specific loads API if we create one, or repurpose a general one
    // For now, let's assume we have an API or create a quick one
    // Let's create `api/transporter/loads.php` next
}
</script>

<?php include '../includes/footer.php'; ?>
