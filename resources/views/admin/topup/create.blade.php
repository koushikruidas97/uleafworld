@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Self Topup</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Self Topup</span>
                </p>
            </div>
        </div>
    </div>
    
     @php $user_log = session('user'); @endphp
    <div class="col-sm-12 mt-5 text-end">
         @if ($user_log && $user_log->role === 'admin')
         <a href="/agent/self-topup-report" class="btn btn-primary">
            <i class="fas fa-long-arrow-alt-left"></i> Back to Self Topup List
        </a>
         @else
         <a href="/agent/self-topup-report" class="btn btn-primary">
           <i class="fas fa-long-arrow-alt-left"></i> Back to Self Topup List
        </a>
         @endif
    </div>

    <div class="col-sm-12 mt-4 mbr-5">
        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Member Topup</h5>
            </div>
            <div class="card-body">
             


              <form action="/admin/member/topup/store" method="post">
                @csrf
                <div class="form-group mb-3">
                    <label for="user_id" class="form-label"> Member</label>
                    <select name="user_id" class="form-select" required>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->user_id }}]) [Wallet Balance : {{ number_format($user->fund_wallet, 2) }}]</option>
                        @endforeach
                    </select>
                </div>
                {{-- Plan selection --}}
                <div class="form-group mb-3">
                    <label for="plan_id">Plan:</label>
                    <select name="plan_id" id="plan_id" class="form-control" required onchange="showMinAmount()">
                        <option value="">--Select Plan--</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" data-min="{{ $plan->min_investment }}">
                                {{ $plan->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            
                {{-- Amount input --}}
                <div class="form-group mb-1">
                    <label for="amount">Amount:</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required id="amount">
                </div>
            
                <div class="form-text mb-3 text-info" id="min-amount-info" style="display:none;"></div>
            
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-primary">Proceed to Payment</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


@endsection
@push('scripts')
<script>
    function showMinAmount() {
        
        let selectedOption = document.querySelector('#plan_id option:checked');
        let minAmount = selectedOption.getAttribute('data-min');
        let infoBox = document.getElementById('min-amount-info');
    // alert(minAmount);
        if (minAmount) {
            infoBox.innerText = 'Minimum amount for this plan: ₹' + minAmount;
            infoBox.style.display = 'block';
        } else {
            infoBox.style.display = 'none';
        }
    }
</script>
@endpush

