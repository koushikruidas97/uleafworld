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
                    <span>Investment</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-sm-12 mt-5 text-end">
        <a href="{{ route('investments.create') }}" class="btn btn-primary">
            <i class="fas fa-solid fa-circle-plus"></i> New Investment
        </a>
    </div>
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <div class="tresponsive">
                @if(session('success'))
                <div style="color:green">{{ session('success') }}</div>
                @endif
                <table class="table table-striped">
                    <tr>
                        <th>ID</th>
                        <th>Investor</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Invested At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    @foreach($investments as $investment)
                    <tr>
                        <td>{{ $investment->id }}</td>
                        <td>{{ $investment->investor->name }}</td>
                        <td>{{ $investment->plan->name }}</td>
                        <td>{{ $investment->amount }}</td>
                        <td>{{ $investment->invested_at }}</td>
                        <td>
                            @if($investment->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                            @elseif($investment->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                            @else
                            <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>

                        <td>
                            <!-- View Details Button -->
                            <button class="btn btn-info btn-sm " data-bs-toggle="modal" data-bs-target="#viewModal{{ $investment->id }}">
                                View Details
                            </button>
                            
                            <!-- Approve Button -->
                            <form action="{{ route('investments.approve', $investment->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn btn-success btn-sm " type="submit" {{ $investment->status != 'pending' ? 'disabled' : '' }}>
                                    Approve
                                </button>
                            </form>
                            
                            <!-- Reject Button -->
                            <form action="{{ route('investments.reject', $investment->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn btn-danger btn-sm " type="submit" {{ $investment->status != 'pending' ? 'disabled' : '' }}>
                                    Reject
                                </button>
                            </form>

                             <a href="{{ route('investments.commissions', $investment->id) }}" class="btn btn-sm btn-primary">
                            View Commission
                            
                        </a>  
                        </td>
                    </tr>
                    @endforeach
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
@foreach($investments as $investment)
<!-- View Modal -->
<div class="modal fade" id="viewModal{{ $investment->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Investment Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Investor:</strong> {{ $investment->investor->name }}</p>
        <p><strong>Plan:</strong> {{ $investment->plan->name }}</p>
        <p><strong>Amount:</strong> ₹{{ number_format($investment->amount, 2) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($investment->status) }}</p>
        <p><strong>Invested At:</strong> {{ $investment->invested_at }}</p>

        @if($investment->payment_screenshot)
        <p><strong>Payment Screenshot:</strong></p>
        <img src="{{ asset('storage/' . $investment->payment_screenshot) }}" class="img-fluid rounded" style="max-height:300px;">
        @else
        <p><em>No screenshot uploaded.</em></p>
        @endif
      </div>
    </div>
  </div>
</div>
@endforeach

@endsection