<div>
    <!-- Customer Payments Section -->
    <div class="mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-credit-card" style="font-size: 1.2rem; color: var(--gold);"></i>
                    <h6 class="mb-0 fw-bold">Customer Payments</h6>
                    <span class="badge bg-primary ms-auto">{{ count($data['customer'] ?? []) }} Records</span>
                </div>
            </div>
            <div class="card-body p-0">
                @if(count($data['customer'] ?? []) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Invoice #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference</th>
                                    <th class="pe-4">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['customer'] as $payment)
                                    <tr>
                                        <td class="ps-4 fw-semibold" style="color: var(--gold);">
                                            {{ $payment->sale->invoice_number ?? '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle" style="width: 32px; height: 32px; background: var(--gold-dim); display: flex; align-items: center; justify-content: center; color: var(--gold); font-weight: bold; font-size: 0.85rem;">
                                                    {{ substr($payment->sale->customer->name ?? 'C', 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-medium">{{ $payment->sale->customer->name ?? '-' }}</div>
                                                    <small class="text-muted">{{ $payment->sale->customer->phone ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-success">Rs.{{ number_format($payment->amount, 0) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ ucfirst($payment->payment_method) }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            {{ $payment->payment_reference ?? $payment->card_number ?? '-' }}
                                        </td>
                                        <td class="pe-4 text-muted">
                                            {{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-inbox display-4 mb-3 d-block"></i>
                        <p>No customer payments found for the selected period.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Supplier Payments Section -->
    <div class="mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-building" style="font-size: 1.2rem; color: var(--gold);"></i>
                    <h6 class="mb-0 fw-bold">Supplier Payments</h6>
                    <span class="badge bg-danger ms-auto">{{ count($data['supplier'] ?? []) }} Records</span>
                </div>
            </div>
            <div class="card-body p-0">
                @if(count($data['supplier'] ?? []) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">PO #</th>
                                    <th>Supplier</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference</th>
                                    <th class="pe-4">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['supplier'] as $payment)
                                    <tr>
                                        <td class="ps-4 fw-semibold text-danger">
                                            {{ $payment->purchaseOrder->order_code ?? '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle" style="width: 32px; height: 32px; background: var(--red-dim); display: flex; align-items: center; justify-content: center; color: var(--red); font-weight: bold; font-size: 0.85rem;">
                                                    {{ substr($payment->purchaseOrder->supplier->name ?? 'S', 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-medium">{{ $payment->purchaseOrder->supplier->name ?? '-' }}</div>
                                                    <small class="text-muted">{{ $payment->purchaseOrder->supplier->phone ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-danger">Rs.{{ number_format($payment->amount, 0) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">
                                                {{ ucfirst($payment->payment_method) }}
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            {{ $payment->payment_reference ?? $payment->cheque_number ?? '-' }}
                                        </td>
                                        <td class="pe-4 text-muted">
                                            {{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-inbox display-4 mb-3 d-block"></i>
                        <p>No paid supplier payments found for the selected period.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3">
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body py-4 px-3">
                    <p class="text-muted mb-1 small text-uppercase fw-semibold">Customer Paid</p>
                    <h3 class="mb-1 fw-bold text-success">Rs.{{ number_format(collect($data['customer'] ?? [])->sum('amount'), 0) }}</h3>
                    <small class="text-muted">{{ count($data['customer'] ?? []) }} payments</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body py-4 px-3">
                    <p class="text-muted mb-1 small text-uppercase fw-semibold">Supplier Paid</p>
                    <h3 class="mb-1 fw-bold text-danger">Rs.{{ number_format(collect($data['supplier'] ?? [])->sum('amount'), 0) }}</h3>
                    <small class="text-muted">{{ count($data['supplier'] ?? []) }} payments</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body py-4 px-3">
                    <p class="text-muted mb-1 small text-uppercase fw-semibold">Total Paid</p>
                    <h3 class="mb-1 fw-bold" style="color: var(--gold);">Rs.{{ number_format(collect($data['customer'] ?? [])->sum('amount') + collect($data['supplier'] ?? [])->sum('amount'), 0) }}</h3>
                    <small class="text-muted">All payments</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body py-4 px-3">
                    <p class="text-muted mb-1 small text-uppercase fw-semibold">Total Records</p>
                    <h3 class="mb-1 fw-bold text-info">{{ count($data['customer'] ?? []) + count($data['supplier'] ?? []) }}</h3>
                    <small class="text-muted">Paid transactions</small>
                </div>
            </div>
        </div>
    </div>
</div>