<?php
// admin/dashboard.php
include '../api/middleware/auth.php';
requireRole('admin');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4 text-primary fw-bold">Admin Dashboard</h2>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card card-dashboard bg-primary-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Users</h5>
                        <h2 class="fw-bold" id="totalUsers">Loading...</h2>
                        <i class="fas fa-users fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-dashboard bg-success-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Drivers</h5>
                        <h2 class="fw-bold" id="totalDrivers">Loading...</h2>
                        <i class="fas fa-id-card fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-dashboard bg-warning-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Vehicles</h5>
                        <h2 class="fw-bold" id="totalVehicles">Loading...</h2>
                        <i class="fas fa-truck fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-dashboard bg-danger-gradient p-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Loads</h5>
                        <h2 class="fw-bold" id="totalLoads">Loading...</h2>
                        <i class="fas fa-boxes fa-2x opacity-50 position-absolute top-0 end-0 m-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Earnings Chart -->
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold">Financial Overview</h5>
                    </div>
                    <div class="card-body">
                         <canvas id="earningsChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="col-md-4">
                 <div class="card shadow border-0 mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold">Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                             <span>Total Earnings</span>
                             <span class="fw-bold text-success" id="totalEarnings">$0.00</span>
                        </div>
                         <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                             <span>Total Expenses</span>
                             <span class="fw-bold text-danger" id="totalExpenses">$0.00</span>
                        </div>
                         <div class="d-flex justify-content-between">
                             <span>Net Profit</span>
                             <span class="fw-bold text-primary" id="netProfit">$0.00</span>
                        </div>
                    </div>
                </div>

                <div class="card shadow border-0">
                    <div class="card-header bg-white">
                         <h5 class="mb-0 fw-bold">Transporters</h5>
                    </div>
                    <div class="card-body text-center">
                         <h1 class="display-4 fw-bold text-primary" id="totalTransporters">0</h1>
                         <p class="text-muted">Registered Transporters</p>
                         <a href="/admin/transporters.php" class="btn btn-outline-primary btn-sm">Manage All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchStats();
});

async function fetchStats() {
    try {
        const response = await fetch('/api/admin/dashboard_stats.php');
        const data = await response.json();
        
        if (response.ok) {
            document.getElementById('totalUsers').textContent = data.total_users;
            document.getElementById('totalDrivers').textContent = data.total_drivers;
            document.getElementById('totalVehicles').textContent = data.total_vehicles;
            document.getElementById('totalLoads').textContent = data.total_loads;
            document.getElementById('totalTransporters').textContent = data.total_transporters;
            
            const earnings = parseFloat(data.total_earnings);
            const expenses = parseFloat(data.total_expenses);
            
            document.getElementById('totalEarnings').textContent = '$' + earnings.toFixed(2);
            document.getElementById('totalExpenses').textContent = '$' + expenses.toFixed(2);
            
            const net = earnings - expenses;
            const netEl = document.getElementById('netProfit');
            netEl.textContent = '$' + net.toFixed(2);
            netEl.className = net >= 0 ? 'fw-bold text-success' : 'fw-bold text-danger';

            initChart(earnings, expenses);
        }
    } catch (error) {
        console.error('Error fetching stats:', error);
    }
}

function initChart(earnings, expenses) {
    const ctx = document.getElementById('earningsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Earnings', 'Expenses'],
            datasets: [{
                label: 'Financials',
                data: [earnings, expenses],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.6)', // Green
                    'rgba(255, 99, 132, 0.6)'  // Red
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
