<?php
// transporter/ledger.php
include '../api/middleware/auth.php';
requireRole('transporter');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="text-primary fw-bold mb-4">Financial Ledger & Expenses</h2>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow border-0 mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">My Ledger</h5>
                        <span class="badge bg-primary px-3 py-2" id="currentBalance">Balance: $0.00</span>
                    </div>
                    <div class="card-body">
                         <div class="table-responsive">
                            <table class="table table-hover" id="ledgerTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Debit (-)</th>
                                        <th>Credit (+)</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Track Expense</h5>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#expenseModal">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm" id="expenseTable">
                                <thead>
                                    <tr>
                                        <th>Route</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Expense Modal -->
<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record New Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                 <form id="expenseForm">
                    <div class="mb-3">
                        <label class="form-label">Select Load</label>
                        <select class="form-select" id="eLoadId" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" id="eDescription" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="eAmount" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" onclick="saveTransporterExpense()">Save Expense</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadTransporterLedger();
    loadTransporterExpenses();
    loadTransporterLoads();
});

async function loadTransporterLedger() {
    const res = await fetch('/api/transporter/accounting.php?type=ledger');
    const data = await res.json();
    const tbody = document.querySelector('#ledgerTable tbody');
    tbody.innerHTML = '';
    if(data.length > 0) {
        document.getElementById('currentBalance').textContent = 'Balance: $' + parseFloat(data[0].balance).toFixed(2);
    }
    data.forEach(l => {
        tbody.innerHTML += `
            <tr>
                <td>${new Date(l.created_at).toLocaleDateString()}</td>
                <td>${l.description}</td>
                <td class="text-danger">-$${parseFloat(l.debit).toFixed(2)}</td>
                <td class="text-success">+$${parseFloat(l.credit).toFixed(2)}</td>
                <td class="fw-bold">$${parseFloat(l.balance).toFixed(2)}</td>
            </tr>
        `;
    });
}

async function loadTransporterExpenses() {
    const res = await fetch('/api/transporter/accounting.php?type=expenses');
    const data = await res.json();
    const tbody = document.querySelector('#expenseTable tbody');
    tbody.innerHTML = '';
    data.forEach(e => {
        tbody.innerHTML += `
            <tr>
                <td>${e.source} <i class="fas fa-arrow-right mx-1"></i> ${e.destination}</td>
                <td class="text-danger fw-bold">$${parseFloat(e.amount).toFixed(2)}</td>
            </tr>
        `;
    });
}

async function loadTransporterLoads() {
    const res = await fetch('/api/transporter/loads.php');
    const data = await res.json();
    const select = document.getElementById('eLoadId');
    select.innerHTML = '<option value="">Select Load</option>';
    data.forEach(l => select.innerHTML += `<option value="${l.id}">#${l.id}: ${l.source} to ${l.destination}</option>`);
}

async function saveTransporterExpense() {
    const body = {
        load_id: document.getElementById('eLoadId').value,
        description: document.getElementById('eDescription').value,
        amount: document.getElementById('eAmount').value
    };
    const res = await fetch('/api/transporter/accounting.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(body)
    });
    if(res.ok) {
        bootstrap.Modal.getInstance(document.getElementById('expenseModal')).hide();
        loadTransporterExpenses();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
