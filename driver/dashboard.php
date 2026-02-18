<?php
// driver/dashboard.php
include '../api/middleware/auth.php';
requireRole('driver');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="text-primary fw-bold mb-4">Driver Dashboard</h2>

        <div class="row g-4">
            <!-- Active Trip Card -->
            <div class="col-md-8">
                <div class="card shadow border-0 h-100">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-truck-moving text-primary me-2"></i> Current Trip Assignment</h5>
                    </div>
                    <div class="card-body" id="activeTripContainer">
                        <div class="text-center py-5">
                            <i class="fas fa-spinner fa-spin fa-3x text-muted mb-3"></i>
                            <p>Fetching your current trip...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings Card -->
             <div class="col-md-4">
                <div class="card shadow border-0 bg-primary-gradient text-white h-100 p-3">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <i class="fas fa-wallet fa-3x mb-3 opacity-75"></i>
                        <h5 class="card-title">Total Lifetime Earnings</h5>
                        <h1 class="display-5 fw-bold" id="totalEarnings">$0.00</h1>
                        <p class="mb-0">Keep up the great work!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trip History -->
        <div class="card shadow border-0 mt-4">
             <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold">Recent Trip History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tripHistoryTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Route</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetchDriverStats();
    fetchTripHistory();
});

async function fetchDriverStats() {
    try {
        const res = await fetch('/api/driver/trips.php?type=stats');
        const data = await res.json();
        const container = document.getElementById('activeTripContainer');
        document.getElementById('totalEarnings').textContent = '$' + parseFloat(data.total_earnings).toFixed(2);

        if (data.current_trip) {
            const trip = data.current_trip;
            let actionBtn = '';
            if (trip.status === 'assigned') {
                actionBtn = `<button class="btn btn-warning w-100 py-3 fw-bold" onclick="updateStatus(${trip.id}, 'in_transit')">START TRIP <i class="fas fa-play ms-2"></i></button>`;
            } else if (trip.status === 'in_transit') {
                actionBtn = `<button class="btn btn-success w-100 py-3 fw-bold" onclick="updateStatus(${trip.id}, 'delivered')">MARK AS DELIVERED <i class="fas fa-check-double ms-2"></i></button>`;
            }

            container.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="mb-4">
                            <small class="text-muted d-block uppercase ls-1">ROUTE</small>
                            <h3 class="fw-bold">${trip.source} <i class="fas fa-long-arrow-alt-right mx-2 text-primary"></i> ${trip.destination}</h3>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block">MATERIAL</small>
                                <span class="fw-bold fs-5">${trip.material_type || 'General Cargo'}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">WEIGHT</small>
                                <span class="fw-bold fs-5">${trip.weight || '0'} Tons</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 mt-4 mt-md-0">
                         <div class="p-4 bg-light rounded-4 border border-dashed text-center">
                             <div class="mb-3"><span class="badge bg-info px-3 py-2 fs-6">${trip.status.toUpperCase()}</span></div>
                             ${actionBtn}
                         </div>
                    </div>
                </div>
            `;
        } else {
            container.innerHTML = `
                <div class="text-center py-5">
                    <img src="/assets/images/no-trips.svg" alt="No Trips" style="max-width: 150px;" class="mb-3 opacity-50">
                    <h5 class="text-muted">No active trips assigned.</h5>
                    <p class="text-muted small">Wait for the admin to assign you a new load.</p>
                </div>
            `;
        }
    } catch (e) { console.error(e); }
}

async function fetchTripHistory() {
    const res = await fetch('/api/driver/trips.php');
    const data = await res.json();
    const tbody = document.querySelector('#tripHistoryTable tbody');
    tbody.innerHTML = '';
    data.forEach(t => {
        tbody.innerHTML += `
            <tr>
                <td>${t.id}</td>
                <td>${t.source} to ${t.destination}</td>
                <td class="fw-bold text-success">$${parseFloat(t.amount).toFixed(2)}</td>
                <td><span class="badge ${getStatusClass(t.status)}">${t.status}</span></td>
                <td>${new Date(t.created_at).toLocaleDateString()}</td>
            </tr>
        `;
    });
}

function getStatusClass(status) {
    if (status === 'delivered') return 'bg-success';
    if (status === 'in_transit') return 'bg-warning';
    return 'bg-secondary';
}

async function updateStatus(loadId, status) {
    if (!confirm(`Are you sure you want to mark this trip as ${status.replace('_', ' ')}?`)) return;
    const res = await fetch('/api/driver/trips.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ load_id: loadId, status: status })
    });
    if (res.ok) {
        fetchDriverStats();
        fetchTripHistory();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
