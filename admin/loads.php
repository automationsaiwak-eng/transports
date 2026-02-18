<?php
// admin/loads.php
include '../api/middleware/auth.php';
requireRole('admin');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold">Load Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loadModal" onclick="resetForm()">
                <i class="fas fa-plus me-2"></i> Add New Load
            </button>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom" id="loadsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Route (From-To)</th>
                                <th>Transporter</th>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Load</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="loadForm">
                    <input type="hidden" id="loadId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Transporter</label>
                            <select class="form-select" id="transporterId" required onchange="loadResourcesForTransporter()">
                                <!-- Loaded via JS -->
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="loadStatus">
                                <option value="pending">Pending</option>
                                <option value="assigned">Assigned</option>
                                <option value="in_transit">In Transit</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Source (Origin)</label>
                            <input type="text" class="form-control" id="source" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Destination</label>
                            <input type="text" class="form-control" id="destination" required>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-6 mb-3">
                            <label class="form-label">Material Type</label>
                            <input type="text" class="form-control" id="materialType">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Weight (Tons)</label>
                            <input type="number" step="0.01" class="form-control" id="weight">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                             <label class="form-label">Vehicle</label>
                             <select class="form-select" id="vehicleId">
                                 <option value="">Select Vehicle</option>
                             </select>
                        </div>
                         <div class="col-md-6 mb-3">
                             <label class="form-label">Driver</label>
                             <select class="form-select" id="driverId">
                                 <option value="">Select Driver</option>
                             </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="amount" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveLoad()">Save Load</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadLoads();
    loadTransporters();
    loadAllDrivers(); // Usually admin can pick any driver
});

async function loadLoads() {
    try {
        const response = await fetch('/api/admin/loads.php');
        const data = await response.json();
        const tbody = document.querySelector('#loadsTable tbody');
        tbody.innerHTML = '';

        data.forEach(l => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${l.id}</td>
                <td>${l.source} <i class="fas fa-arrow-right mx-2 text-muted"></i> ${l.destination}</td>
                <td>${l.company_name}</td>
                <td>${l.vehicle_number || '<span class="text-danger">Not Assigned</span>'}</td>
                <td>${l.driver_name || '<span class="text-danger">Not Assigned</span>'}</td>
                <td>$${parseFloat(l.amount).toFixed(2)}</td>
                <td><span class="badge ${getStatusClass(l.status)}">${l.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white me-2" onclick='editLoad(${JSON.stringify(l)})'><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteLoad(${l.id})"><i class="fas fa-trash"></i></button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error loading loads:', error);
    }
}

function getStatusClass(status) {
    switch (status) {
        case 'pending': return 'bg-secondary';
        case 'assigned': return 'bg-info';
        case 'in_transit': return 'bg-warning';
        case 'delivered': return 'bg-success';
        case 'cancelled': return 'bg-danger';
        default: return 'bg-dark';
    }
}

async function loadTransporters() {
    const res = await fetch('/api/admin/transporters.php');
    const data = await res.json();
    const select = document.getElementById('transporterId');
    select.innerHTML = '<option value="">Select Transporter</option>';
    data.forEach(t => select.innerHTML += `<option value="${t.id}">${t.company_name}</option>`);
}

async function loadAllDrivers() {
    // We can use the existing drivers API
    const res = await fetch('/api/admin/drivers.php');
    const data = await res.json();
    const select = document.getElementById('driverId');
    select.innerHTML = '<option value="">Select Driver</option>';
    data.forEach(d => select.innerHTML += `<option value="${d.id}">${d.name}</option>`);
}

async function loadResourcesForTransporter() {
    const tId = document.getElementById('transporterId').value;
    if (!tId) return;

    // Fetch vehicles for this transporter
    // We might need a filter on the vehicles API or just fetch all and filter
    const res = await fetch('/api/admin/vehicles.php');
    const data = await res.json();
    const select = document.getElementById('vehicleId');
    select.innerHTML = '<option value="">Select Vehicle</option>';
    data.filter(v => v.transporter_id == tId).forEach(v => {
        select.innerHTML += `<option value="${v.id}">${v.vehicle_number} (${v.vehicle_type})</option>`;
    });
}

function resetForm() {
    document.getElementById('loadForm').reset();
    document.getElementById('loadId').value = '';
    document.getElementById('modalTitle').textContent = 'Add Load';
}

function editLoad(l) {
    document.getElementById('loadId').value = l.id;
    document.getElementById('transporterId').value = l.transporter_id;
    loadResourcesForTransporter().then(() => {
        document.getElementById('vehicleId').value = l.vehicle_id || "";
    });
    document.getElementById('driverId').value = l.driver_id || "";
    document.getElementById('source').value = l.source;
    document.getElementById('destination').value = l.destination;
    document.getElementById('materialType').value = l.material_type;
    document.getElementById('weight').value = l.weight;
    document.getElementById('amount').value = l.amount;
    document.getElementById('loadStatus').value = l.status;
    document.getElementById('modalTitle').textContent = 'Edit Load';
    new bootstrap.Modal(document.getElementById('loadModal')).show();
}

async function saveLoad() {
    const id = document.getElementById('loadId').value;
    const body = {
        transporter_id: document.getElementById('transporterId').value,
        driver_id: document.getElementById('driverId').value,
        vehicle_id: document.getElementById('vehicleId').value,
        source: document.getElementById('source').value,
        destination: document.getElementById('destination').value,
        material_type: document.getElementById('materialType').value,
        weight: document.getElementById('weight').value,
        amount: document.getElementById('amount').value,
        status: document.getElementById('loadStatus').value
    };
    if (id) body.id = id;

    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch('/api/admin/loads.php', {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });

        if (response.ok) {
            bootstrap.Modal.getInstance(document.getElementById('loadModal')).hide();
            loadLoads();
        } else {
            const data = await response.json();
            alert(data.message || 'Error saving load');
        }
    } catch (error) {
        console.error('Error saving load:', error);
    }
}

async function deleteLoad(id) {
    if (!confirm('Are you sure you want to delete this load?')) return;
    try {
        const response = await fetch('/api/admin/loads.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        if (response.ok) loadLoads();
    } catch (error) {
        console.error('Error deleting load:', error);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
