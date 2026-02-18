<?php
// transporter/my-vehicles.php
include '../api/middleware/auth.php';
requireRole('transporter');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold">My Fleet</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#vehicleModal">
                <i class="fas fa-plus me-2"></i> Add Vehicle
            </button>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="vehiclesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Number</th>
                                <th>Type</th>
                                <th>Capacity</th>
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

<!-- Vehicle Modal -->
<div class="modal fade" id="vehicleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="vehicleForm">
                    <div class="mb-3">
                        <label class="form-label">Vehicle Number</label>
                        <input type="text" class="form-control" id="vNumber" required placeholder="ABC-123">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <input type="text" class="form-control" id="vType" required placeholder="Container, Flatbed">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity (Tons)</label>
                        <input type="number" step="0.1" class="form-control" id="vCapacity" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="addVehicle()">Add Vehicle</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadVehicles);

async function loadVehicles() {
    const res = await fetch('/api/transporter/vehicles.php');
    const data = await res.json();
    const tbody = document.querySelector('#vehiclesTable tbody');
    tbody.innerHTML = '';
    data.forEach(v => {
        tbody.innerHTML += `
            <tr>
                <td>${v.id}</td>
                <td>${v.vehicle_number}</td>
                <td>${v.vehicle_type}</td>
                <td>${v.capacity} Tons</td>
                <td><span class="badge ${getStatusClass(v.status)}">${v.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-danger" onclick="deleteVehicle(${v.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `;
    });
}

function getStatusClass(status) {
    if (status === 'available') return 'bg-success';
    if (status === 'in_transit') return 'bg-warning';
    return 'bg-danger';
}

async function addVehicle() {
    const body = {
        vehicle_number: document.getElementById('vNumber').value,
        vehicle_type: document.getElementById('vType').value,
        capacity: document.getElementById('vCapacity').value
    };
    const res = await fetch('/api/transporter/vehicles.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(body)
    });
    if(res.ok) {
        bootstrap.Modal.getInstance(document.getElementById('vehicleModal')).hide();
        loadVehicles();
    }
}

async function deleteVehicle(id) {
    if(!confirm('Delete this vehicle?')) return;
    const res = await fetch('/api/transporter/vehicles.php', {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
    });
    if(res.ok) loadVehicles();
}
</script>

<?php include '../includes/footer.php'; ?>
