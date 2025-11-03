@extends('layouts.app')
@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-trophy"></i>  Achievers</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
          <span class="slash">/</span>
          <span>Fast Track Achievers</span>
        </p>
      </div>
    </div>
  </div>

  <div class="card mt-4 shadow">
    <div class="card-header bg-danger text-white">
      <h5 class="mb-0">Fast Track Achievers List</h5>
    </div>
    <div class="card-body">
      <!-- Date Filter -->
      <form method="GET" class="row mb-4">
        <div class="col-md-4">
          <label>From Date</label>
          <input type="date" name="from_date" value="{{ request('from_date', $from->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-4">
          <label>To Date</label>
          <input type="date" name="to_date" value="{{ request('to_date', $to->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-primary w-100">Filter</button>
        </div>
      </form>

      @if($achievers->count())
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="bg-dark text-white">
            <tr>
              <th>#</th>
              <th>Member Code</th>
              <th>Name</th>
              <th>Package Amount</th>
              <th>Earned Amount</th>
              <th>Max Earning</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Updated At</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($achievers as $i => $achiever)
            <tr>
              <td>{{ $achievers->firstItem() + $i }}</td>
              <td>{{ $achiever->user->user_id ?? $achiever->user_id }}</td>
              <td>{{ $achiever->user->name ?? 'N/A' }}</td>
              <td>₹{{ number_format($achiever->package_amount, 2) }}</td>
              <td>₹{{ number_format($achiever->earned_amount, 2) }}</td>
              <td>₹{{ number_format($achiever->max_earning, 2) }}</td>
              <td>
                @if($achiever->active)
                  <span class="badge bg-success">Active</span>
                @else
                  <span class="badge bg-secondary">Inactive</span>
                @endif
              </td>
              <td>{{ \Carbon\Carbon::parse($achiever->created_at)->format('d-m-Y H:i') }}</td>
              <td>{{ \Carbon\Carbon::parse($achiever->updated_at)->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-center mt-3">
        {{ $achievers->links() }}
      </div>
      @else
      <p class="text-danger mt-3">No achievers found for the selected date range.</p>
      @endif
    </div>
  </div>
</div>
@endsection
