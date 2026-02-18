<?php
// admin/transporters.php
include '../api/middleware/auth.php';
requireRole('admin');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold">Transporters Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transporterModal" onclick="resetForm()">
                <i class="fas fa-plus me-2"></i> Add New Transporter
            </button>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom" id="transportersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Phone/Contact</th>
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

<!-- Transporter Modal -->
<div class="modal fade" id="transporterModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Transporter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="transporterForm">
                    <input type="hidden" id="transporterId">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name (Owner)</label>
                            <input type="text" class="form-control" id="ownerName" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="ownerEmail" required>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="ownerPassword">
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
                    <h5 class="mb-3 text-primary">Company Details</h5>
                     <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="companyName" required>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" id="contactPhone" required>
                        </div>
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="address" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveTransporter()">Save Transporter</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadTransporters);

async function loadTransporters() {
    try {
        const response = await fetch('/api/admin/transporters.php');
        const data = await response.json();
        const tbody = document.querySelector('#transportersTable tbody');
        tbody.innerHTML = '';

        data.forEach(t => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${t.id}</td>
                <td>${t.company_name}</td>
                <td>${t.name}</td>
                <td>${t.email}</td>
                <td>${t.contact}</td>
                <td><span class="badge ${t.status === 'active' ? 'bg-success' : 'bg-danger'}">${t.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-info text-white me-2" onclick='editTransporter(${JSON.stringify(t)})'><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteTransporter(${t.id})"><i class="fas fa-trash"></i></button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error loading transporters:', error);
    }
}

function resetForm() {
    document.getElementById('transporterForm').reset();
    document.getElementById('transporterId').value = '';
    document.getElementById('modalTitle').textContent = 'Add Transporter';
    document.getElementById('passwordHelp').textContent = 'Required for new accounts';
}

function editTransporter(t) {
    document.getElementById('transporterId').value = t.id;
    document.getElementById('ownerName').value = t.name;
    document.getElementById('ownerEmail').value = t.email;
    document.getElementById('companyName').value = t.company_name;
    document.getElementById('contactPhone').value = t.contact;
    document.getElementById('address').value = t.address;
    document.getElementById('accountStatus').value = t.status;
    document.getElementById('ownerPassword').value = '';
    document.getElementById('modalTitle').textContent = 'Edit Transporter';
    document.getElementById('passwordHelp').textContent = 'Leave blank to keep current password';
    
    new bootstrap.Modal(document.getElementById('transporterModal')).show();
}

async function saveTransporter() {
    const id = document.getElementById('transporterId').value;
    const body = {
        name: document.getElementById('ownerName').value,
        email: document.getElementById('ownerEmail').value,
        password: document.getElementById('ownerPassword').value,
        company_name: document.getElementById('companyName').value,
        contact: document.getElementById('contactPhone').value,
        address: document.getElementById('address').value,
        status: document.getElementById('accountStatus').value
    };
    if (id) body.id = id;

    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch('/api/admin/transporters.php', {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });

        if (response.ok) {
            bootstrap.Modal.getInstance(document.getElementById('transporterModal')).hide();
            loadTransporters();
            alert('Transporter saved successfully');
        } else {
            const data = await response.json();
            alert(data.message || 'Error saving transporter');
        }
    } catch (error) {
        console.error('Error saving transporter:', error);
    }
}

async function deleteTransporter(id) {
    if (!confirm('Are you sure? This will delete the user account as well.')) return;

    try {
        const response = await fetch('/api/admin/transporters.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });

        if (response.ok) {
            loadTransporters();
        } else {
            const data = await response.json();
            alert(data.message || 'Error deleting transporter');
        }
    } catch (error) {
        console.error('Error deleting transporter:', error);
    }
}
</script>

<?php include '../includes/footer.php'; ?>
