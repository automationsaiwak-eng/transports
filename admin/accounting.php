<?php
// admin/accounting.php
include '../api/middleware/auth.php';
requireRole('admin');
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="text-primary fw-bold mb-4">Accounting & Ledger</h2>

        <ul class="nav nav-tabs mb-4" id="accountingTabs">
            <li class="nav-item">
                <button class="nav-link active" id="ledger-tab" data-bs-toggle="tab" data-bs-target="#ledgerContent">Transporter Ledger</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="expense-tab" data-bs-toggle="tab" data-bs-target="#expenseContent">Expenses Tracking</button>
            </li>
        </ul>

        <div class="tab-content" id="accountingTabsContent">
            <!-- Ledger Content -->
            <div class="tab-pane fade show active" id="ledgerContent">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold">Ledger Entries</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ledgerModal">
                        <i class="fas fa-plus"></i> New Entry
                    </button>
                </div>
                <div class="card shadow border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="ledgerTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Transporter</th>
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

            <!-- Expense Content -->
            <div class="tab-pane fade" id="expenseContent">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold">Trip Expenses</h5>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#expenseModal">
                        <i class="fas fa-plus"></i> Add Expense
                    </button>
                </div>
                <div class="card shadow border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="expenseTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Route</th>
                                        <th>Description</th>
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

<!-- Ledger Modal -->
<div class="modal fade" id="ledgerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Ledger Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ledgerForm">
                    <div class="mb-3">
                        <label class="form-label">Transporter</label>
                        <select class="form-select" id="lTransporterId" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" id="lDescription" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Debit ($)</label>
                            <input type="number" step="0.01" class="form-control" id="lDebit" value="0">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Credit ($)</label>
                            <input type="number" step="0.01" class="form-control" id="lCredit" value="0">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                 <button type="button" class="btn btn-primary" onclick="saveLedger()">Save Entry</button>
            </div>
        </div>
    </div>
</div>

<!-- Expense Modal -->
<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Trip Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="expenseForm">
                    <div class="mb-3">
                        <label class="form-label">Assigned Load/Trip</label>
                        <select class="form-select" id="eLoadId" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" id="eDescription" required placeholder="e.g. Fuel, Toll, Repair">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount ($)</label>
                        <input type="number" step="0.01" class="form-control" id="eAmount" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                 <button type="button" class="btn btn-danger" onclick="saveExpense()">Save Expense</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadLedger();
    loadExpenses();
    loadTransporters();
    loadLoads();
});

async function loadLedger() {
    const res = await fetch('/api/admin/accounting.php?type=ledger');
    const data = await res.json();
    const tbody = document.querySelector('#ledgerTable tbody');
    tbody.innerHTML = '';
    data.forEach(l => {
        tbody.innerHTML += `
            <tr>
                <td>${new Date(l.created_at).toLocaleDateString()}</td>
                <td>${l.company_name}</td>
                <td>${l.description}</td>
                <td class="text-danger">-$${parseFloat(l.debit).toFixed(2)}</td>
                <td class="text-success">+$${parseFloat(l.credit).toFixed(2)}</td>
                <td class="fw-bold">$${parseFloat(l.balance).toFixed(2)}</td>
            </tr>
        `;
    });
}

async function loadExpenses() {
    const res = await fetch('/api/admin/accounting.php?type=expenses');
    const data = await res.json();
    const tbody = document.querySelector('#expenseTable tbody');
    tbody.innerHTML = '';
    data.forEach(e => {
        tbody.innerHTML += `
            <tr>
                <td>${new Date(e.created_at).toLocaleDateString()}</td>
                <td>${e.source} <i class="fas fa-arrow-right mx-1"></i> ${e.destination}</td>
                <td>${e.description}</td>
                <td class="text-danger fw-bold">$${parseFloat(e.amount).toFixed(2)}</td>
            </tr>
        `;
    });
}

async function loadTransporters() {
    const res = await fetch('/api/admin/transporters.php');
    const data = await res.json();
    const select = document.getElementById('lTransporterId');
    select.innerHTML = '<option value="">Select Transporter</option>';
    data.forEach(t => select.innerHTML += `<option value="${t.id}">${t.company_name}</option>`);
}

async function loadLoads() {
    const res = await fetch('/api/admin/loads.php');
    const data = await res.json();
    const select = document.getElementById('eLoadId');
    select.innerHTML = '<option value="">Select Load/Trip</option>';
    // Only show active or delivered loads for expense attachment
    data.forEach(l => select.innerHTML += `<option value="${l.id}">#${l.id}: ${l.source} to ${l.destination}</option>`);
}

async function saveLedger() {
    const body = {
        type: 'ledger',
        transporter_id: document.getElementById('lTransporterId').value,
        description: document.getElementById('lDescription').value,
        debit: document.getElementById('lDebit').value,
        credit: document.getElementById('lCredit').value
    };
    const res = await fetch('/api/admin/accounting.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(body)
    });
    if(res.ok) {
        bootstrap.Modal.getInstance(document.getElementById('ledgerModal')).hide();
        loadLedger();
    }
}

async function saveExpense() {
    const body = {
        type: 'expense',
        load_id: document.getElementById('eLoadId').value,
        description: document.getElementById('eDescription').value,
        amount: document.getElementById('eAmount').value
    };
    const res = await fetch('/api/admin/accounting.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(body)
    });
    if(res.ok) {
        bootstrap.Modal.getInstance(document.getElementById('expenseModal')).hide();
        loadExpenses();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
