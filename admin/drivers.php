<?php
// admin/drivers.php
include '../api/middleware/auth.php';
requireRole('admin');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold">Drivers Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#driverModal" onclick="resetForm()">
                <i class="fas fa-plus me-2"></i> Add New Driver
            </button>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom" id="driversTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>License No</th>
                                <th>Phone</th>
                                <th>Email</th>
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

<!-- Driver Modal -->
<div class="modal fade" id="driverModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Driver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="driverForm">
                    <input type="hidden" id="driverId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="driverName" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="driverEmail" required>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="driverPassword">
                            <small class="text-muted" id="passwordHelp">Required for new accounts</small>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="accountStatus">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <h5 class="mb-3 text-primary">Driver Details</h5>
                     <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">License Number</label>
                            <input type="text" class="form-control" id="licenseNo" required>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="driverPhone" required>
                        </div>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="driverAddress" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveDriver()">Save Driver</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadDrivers);

async function loadDrivers() {
    try {
        const response = await fetch('/api/admin/drivers.php');
        const data = await response.json();
        const tbody = document.querySelector('#driversTable tbody');
        tbody.innerHTML = '';

        data.forEach(d => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${d.id}</td>
                <td>${d.name}</td>
                <td>${d.license_no}</td>
                <td>${d.phone}</td>
                <td>${d.email}</td>
                <td><span class="badge ${d.status === 'active' ? 'bg-success' : 'bg-danger'}">${d.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white me-2" onclick='editDriver(${JSON.stringify(d)})'><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteDriver(${d.id})"><i class="fas fa-trash"></i></button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error loading drivers:', error);
    }
}

function resetForm() {
    document.getElementById('driverForm').reset();
    document.getElementById('driverId').value = '';
    document.getElementById('modalTitle').textContent = 'Add Driver';
    document.getElementById('passwordHelp').textContent = 'Required for new accounts';
}

function editDriver(d) {
    document.getElementById('driverId').value = d.id;
    document.getElementById('driverName').value = d.name;
    document.getElementById('driverEmail').value = d.email;
    document.getElementById('licenseNo').value = d.license_no;
    document.getElementById('driverPhone').value = d.phone;
    document.getElementById('driverAddress').value = d.address;
    document.getElementById('accountStatus').value = d.status;
    document.getElementById('driverPassword').value = '';
    document.getElementById('modalTitle').textContent = 'Edit Driver';
    document.getElementById('passwordHelp').textContent = 'Leave blank to keep current password';
    
    new bootstrap.Modal(document.getElementById('driverModal')).show();
}

async function saveDriver() {
    const id = document.getElementById('driverId').value;
    const body = {
        name: document.getElementById('driverName').value,
        email: document.getElementById('driverEmail').value,
        password: document.getElementById('driverPassword').value,
        license_no: document.getElementById('licenseNo').value,
        phone: document.getElementById('driverPhone').value,
        address: document.getElementById('driverAddress').value,
        status: document.getElementById('accountStatus').value
    };
    if (id) body.id = id;

    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch('/api/admin/drivers.php', {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });

        if (response.ok) {
            bootstrap.Modal.getInstance(document.getElementById('driverModal')).hide();
            loadDrivers();
            alert('Driver saved successfully');
        } else {
            const data = await response.json();
            alert(data.message || 'Error saving driver');
        }
    } catch (error) {
        console.error('Error saving driver:', error);
    }
}

async function deleteDriver(id) {
    if (!confirm('Are you sure? This will delete the user account as well.')) return;

    try {
        const response = await fetch('/api/admin/drivers.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });

        if (response.ok) {
            loadDrivers();
        } else {
            const data = await response.json();
            alert(data.message || 'Error deleting driver');
        }
    } catch (error) {
        console.error('Error deleting driver:', error);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
