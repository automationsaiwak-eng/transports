<?php
// admin/vehicles.php
include '../api/middleware/auth.php';
requireRole('admin');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold">Vehicle Fleet Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#vehicleModal" onclick="resetForm()">
                <i class="fas fa-plus me-2"></i> Add New Vehicle
            </button>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom" id="vehiclesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Transporter</th>
                                <th>Vehicle Number</th>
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
                <h5 class="modal-title" id="modalTitle">Add Vehicle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="vehicleForm">
                    <input type="hidden" id="vehicleId">
                    <div class="mb-3">
                        <label class="form-label">Transporter</label>
                        <select class="form-select" id="transporterId" required>
                            <!-- Options loaded via JS -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vehicle Number</label>
                        <input type="text" class="form-control" id="vehicleNumber" required placeholder="e.g. ABC-1234">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vehicle Type</label>
                        <input type="text" class="form-control" id="vehicleType" required placeholder="e.g. Truck, Trailer">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity (Tons)</label>
                        <input type="number" step="0.01" class="form-control" id="capacity" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="vehicleStatus">
                            <option value="available">Available</option>
                            <option value="in_transit">In Transit</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveVehicle()">Save Vehicle</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadVehicles();
    loadTransporters();
});

async function loadVehicles() {
    try {
        const response = await fetch('/api/admin/vehicles.php');
        const data = await response.json();
        const tbody = document.querySelector('#vehiclesTable tbody');
        tbody.innerHTML = '';

        data.forEach(v => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${v.id}</td>
                <td>${v.company_name}</td>
                <td>${v.vehicle_number}</td>
                <td>${v.vehicle_type}</td>
                <td>${v.capacity} Tons</td>
                <td><span class="badge ${getStatusClass(v.status)}">${v.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white me-2" onclick='editVehicle(${JSON.stringify(v)})'><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteVehicle(${v.id})"><i class="fas fa-trash"></i></button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error loading vehicles:', error);
    }
}

async function loadTransporters() {
    try {
        const response = await fetch('/api/admin/transporters.php');
        const transporters = await response.json();
        const select = document.getElementById('transporterId');
        select.innerHTML = '<option value="">Select Transporter</option>';
        transporters.forEach(t => {
            select.innerHTML += `<option value="${t.id}">${t.company_name}</option>`;
        });
    } catch (error) {
        console.error('Error loading transporters:', error);
    }
}

function getStatusClass(status) {
    switch (status) {
        case 'available': return 'bg-success';
        case 'in_transit': return 'bg-warning';
        case 'maintenance': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

function resetForm() {
    document.getElementById('vehicleForm').reset();
    document.getElementById('vehicleId').value = '';
    document.getElementById('modalTitle').textContent = 'Add Vehicle';
}

function editVehicle(v) {
    document.getElementById('vehicleId').value = v.id;
    document.getElementById('transporterId').value = v.transporter_id;
    document.getElementById('vehicleNumber').value = v.vehicle_number;
    document.getElementById('vehicleType').value = v.vehicle_type;
    document.getElementById('capacity').value = v.capacity;
    document.getElementById('vehicleStatus').value = v.status;
    document.getElementById('modalTitle').textContent = 'Edit Vehicle';
    new bootstrap.Modal(document.getElementById('vehicleModal')).show();
}

async function saveVehicle() {
    const id = document.getElementById('vehicleId').value;
    const body = {
        transporter_id: document.getElementById('transporterId').value,
        vehicle_number: document.getElementById('vehicleNumber').value,
        vehicle_type: document.getElementById('vehicleType').value,
        capacity: document.getElementById('capacity').value,
        status: document.getElementById('vehicleStatus').value
    };
    if (id) body.id = id;

    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch('/api/admin/vehicles.php', {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });

        if (response.ok) {
            bootstrap.Modal.getInstance(document.getElementById('vehicleModal')).hide();
            loadVehicles();
        } else {
            const data = await response.json();
            alert(data.message || 'Error saving vehicle');
        }
    } catch (error) {
        console.error('Error saving vehicle:', error);
    }
}

async function deleteVehicle(id) {
    if (!confirm('Are you sure you want to delete this vehicle?')) return;
    try {
        const response = await fetch('/api/admin/vehicles.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        if (response.ok) loadVehicles();
    } catch (error) {
        console.error('Error deleting vehicle:', error);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
