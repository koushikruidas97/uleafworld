@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Investment</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>New Investment</span>
                </p>
            </div>
        </div>
    </div>
    
     @php $user = session('user'); @endphp
    <div class="col-sm-12 mt-5 text-end">
         @if ($user && $user->role === 'admin')
         <a href="{{ route('investments.index') }}" class="btn btn-primary">
            <i class="fas fa-long-arrow-alt-left"></i> Back to Investment List
        </a>
         @else
         <a href="{{ route('investor.investorinvestments') }}" class="btn btn-primary">
           <i class="fas fa-long-arrow-alt-left"></i> Back to Investment List
        </a>
         @endif
    </div>

    <div class="col-sm-12 mt-4 mbr-5">
        @if ($errors->any())
        <div style="color:red">
            @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Investment</h5>
            </div>
            <div class="card-body">
               <form id="investment-form">
                    @csrf
                   
                
                    @if ($user && $user->role === 'admin')
                    <div class="form-group mb-3">
                        <label for="investor_id">Investor:</label>
                        <select name="investor_id" class="form-control" required>
                            <option value="">--Select Investor--</option>
                            @foreach($investors as $investor)
                            <option value="{{ $investor->id }}">{{ $investor->name }} (ID: {{ $investor->user_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    @endif
                
                    <div class="form-group mb-3">
                        <label for="plan_id">Plan:</label>
                        <select name="plan_id" class="form-control" required>
                            <option value="">--Select Plan--</option>
                            @foreach($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                
                    <div class="form-group mb-3">
                        <label for="amount">Amount:</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                
                    <div class="form-group">
                        <button type="button" class="btn btn-primary" onclick="showPaymentModal()">Proceed to Payment</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      @if ($user && $user->role === 'admin')
    <form id="final-submit-form" method="POST" action="{{ route('investments.store') }}" enctype="multipart/form-data">
        @else
        <form id="final-submit-form" method="POST" action="{{ route('agent.investStore') }}" enctype="multipart/form-data">
        @endif
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Upload Payment Screenshot</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <!-- Static bank info -->
            <p><strong>Bank Details:</strong></p>
            <ul>
              <li>Bank Name: HDFC Bank</li>
              <li>Account No: 1234567890</li>
              <li>IFSC: HDFC0001234</li>
            </ul>

            <!-- QR Code -->
            <p><strong>Scan QR to Pay:</strong></p>
            <img src="{{ asset('images/qr.png') }}" alt="QR Code" style="width: 100%; max-width: 250px;">

            <!-- Screenshot -->
            <div class="form-group mt-3">
              <label for="payment_screenshot">Payment Screenshot:</label>
              <input type="file" name="payment_screenshot" class="form-control" required>
            </div>

            <!-- Hidden Inputs from Main Form -->
            <input type="hidden" name="investor_id">
            <input type="hidden" name="plan_id">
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

    modalForm.investor_id.value = mainForm.investor_id ? mainForm.investor_id.value : '{{ $user->id }}';
    modalForm.plan_id.value = mainForm.plan_id.value;
    modalForm.amount.value = mainForm.amount.value;

    // Show modal
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
}
</script>
