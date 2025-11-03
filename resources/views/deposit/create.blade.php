@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Deposit Fund</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Deposit Fund</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-4 mbr-5">
        {{-- Success Message --}} @if (session('success'))
        <div style="color: green; font-weight: bold; margin-bottom: 10px">
            {{ session('success') }}
        </div>
        @endif {{-- Error Messages --}} @if ($errors->any())
        <div style="color: red; margin-bottom: 10px">
            <ul style="margin: 0; padding-left: 20px">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Deposit Fund</h5>
            </div>
            <div class="card-body">
                <form id="investment-form">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="amount">Amount:</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <button type="button" class="btn btn-primary" onclick="showPaymentModal()">Proceed to
                            Payment</button>
                    </div>
                </form>

            </div>
        </div>
        @if($fundRequests->count())
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Your Fund Requests</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Screenshot</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fundRequests as $request)
                        <tr>
                            <td>₹{{ number_format($request->amount, 2) }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $request->screenshot) }}" target="_blank">View</a>
                            </td>
                            <td>
                                @if($request->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($request->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                                @else
                                <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $request->created_at->format('d M Y h:i A') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">

        <form id="final-submit-form" method="POST" action="/agent/deposit/store" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Payment Screenshot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Static bank info -->
                    <!--<p><strong>Bank Details:</strong></p>-->
                    <!--<ul>-->
                    <!--  <li>Bank Name: ICICI BANK</li>-->
                    <!--  <li>Account No: 018805007291</li>-->
                    <!--  <li>IFSC: ICIC0000188</li>-->
                    <!--</ul>-->

                    <!-- QR Code -->
                    <!--<p><strong>Scan QR to Pay:</strong></p>-->
                    <!--<img src="{{ asset('backend/images/bank-qr.jpeg') }}" alt="QR Code" style="width: 100%; max-width: 250px;">-->
                    
                    <!-- Screenshot -->
                    <div class="form-group mt-3">
                        <label for="payment_screenshot">Payment Screenshot:</label>
                        <input type="file" name="payment_screenshot" class="form-control" required>
                    </div>
                    <div class="form-group mt-3">
                        <label for="payment_id">Payment ID / UTR No.:</label>
                        <input type="text" name="payment_id" class="form-control">
                    </div>
                    <input type="hidden" name="amount">
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Submit Investment</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
<script>
    function showPaymentModal() {
        // Copy data from investment-form to modal form
        const mainForm = document.getElementById('investment-form');
        const modalForm = document.getElementById('final-submit-form');

        modalForm.amount.value = mainForm.amount.value;

        // Show modal
        new bootstrap.Modal(document.getElementById('paymentModal')).show();
    }
</script>