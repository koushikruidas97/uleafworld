@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fa fa-reply"></i>  Voucher</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>Voucher Report</span>
        </p>
      </div>
    </div>
  </div>
  <div class="col-sm-12 mt-4 mbr-5">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Voucher Report</h5>
      </div>
      <div class="card-body">
      <h4>Vouchers for Investment ID: {{ $topup->id }}</h4>
      <p>Plan: {{ $topup->plan->name ?? 'N/A' }} | Amount: ₹{{ number_format($topup->amount, 2) }}</p>
    
      <table class="table table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>Month</th>
                <th>Voucher Date</th>
                <th>Interest Amount</th>
                <th>Download</th>
                <th>Action</th>
            </tr>
        </thead>
       <tbody>
            @forelse ($vouchers as $index => $voucher)
                <tr>
                    <td>{{ $voucher['month'] }}</td>
                    <td>{{ $voucher['date'] }}</td>
                    <td>₹{{ $voucher['interest'] }}</td>
                    <td>
                        <a href="{{ route('topup.voucher.download', ['id' => $topup->id, 'month' => $voucher['month_number']]) }}" 
                           class="btn btn-sm btn-success">
                            Download
                        </a>
                    </td>
                    <td>
                        @php
                            $settled = \App\Models\VoucherSettlement::where('topup_id', $topup->id)
                                        ->where('month', $voucher['month_number'])
                                        ->value('is_settled');
                        @endphp
                    
                        @if ($settled)
                            <span class="badge bg-success">Settled</span>
                        @else
                            <form method="POST" action="{{ route('voucher.settle', ['topup_id' => $topup->id, 'month' => $voucher['month_number']]) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning">Settle</button>
                            </form>
                        @endif
                    </td>

                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No vouchers yet.</td></tr>
            @endforelse
        </tbody>

      </table>
  </div>
  </div>
  </div>
</div>
@endsection
