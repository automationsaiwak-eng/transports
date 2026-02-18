<?php
// transporter/loads.php
include '../api/middleware/auth.php';
requireRole('transporter');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold">My Loads & Shipments</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loadModal">
                <i class="fas fa-plus me-2"></i> Post New Load
            </button>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="loadsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Route</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load Modal -->
<div class="modal fade" id="loadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Post New Load</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="loadForm">
                    <div class="mb-3">
                        <label class="form-label">Source</label>
                        <input type="text" class="form-control" id="source" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Destination</label>
                        <input type="text" class="form-control" id="destination" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Material</label>
                            <input type="text" class="form-control" id="materialType">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Weight (Tons)</label>
                            <input type="number" step="0.01" class="form-control" id="weight">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="amount" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="postLoad()">Post Load</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadLoads);

async function loadLoads() {
    const res = await fetch('/api/transporter/loads.php');
    const data = await res.json();
    const tbody = document.querySelector('#loadsTable tbody');
    tbody.innerHTML = '';
    data.forEach(l => {
        tbody.innerHTML += `
            <tr>
                <td>${l.id}</td>
                <td>${l.source} <i class="fas fa-arrow-right mx-1"></i> ${l.destination}</td>
                <td>${l.vehicle_number || '<span class="text-danger">Pending</span>'}</td>
                <td>${l.driver_name || '<span class="text-danger">Pending</span>'}</td>
                <td>$${parseFloat(l.amount).toFixed(2)}</td>
                <td><span class="badge ${getStatusClass(l.status)}">${l.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white" onclick="viewDetails(${l.id})"><i class="fas fa-eye"></i></button>
                </td>
            </tr>
        `;
    });
}

function getStatusClass(status) {
    switch (status) {
        case 'pending': return 'bg-secondary';
        case 'assigned': return 'bg-info';
        case 'in_transit': return 'bg-warning';
        case 'delivered': return 'bg-success';
        default: return 'bg-dark';
    }
}

async function postLoad() {
    const body = {
        source: document.getElementById('source').value,
        destination: document.getElementById('destination').value,
        material_type: document.getElementById('materialType').value,
        weight: document.getElementById('weight').value,
        amount: document.getElementById('amount').value
    };
    const res = await fetch('/api/transporter/loads.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(body)
    });
    if(res.ok) {
        bootstrap.Modal.getInstance(document.getElementById('loadModal')).hide();
        loadLoads();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
