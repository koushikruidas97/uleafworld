@extends('layouts.app')
@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-users"></i> My Teams</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
          <span class="slash">/</span>
          <span>My Team Members</span>
        </p>
      </div>
    </div>
  </div>

  <div class="card mt-4 shadow">
    <div class="card-header bg-warning text-dark">
      <h5 class="mb-0">My Team Members ({{ $teamMembers->total() }})</h5>
    </div>
    <div class="card-body">
      <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Back
      </a>

      @if($teamMembers->count())
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="bg-dark text-white">
            <tr>
              <th>#</th>
              <th>Member Code</th>
              <th>Name</th>
              <th>Mobile</th>
              <th>Email</th>
              <th>Sponsor ID</th>
              <th>Joining Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($teamMembers as $i => $member)
            <tr>
              <td>{{ $teamMembers->firstItem() + $i }}</td>
              <td>{{ $member->user_id }}</td>
              <td>{{ $member->name }}</td>
              <td>{{ $member->mobile }}</td>
              <td>{{ $member->email }}</td>
              <td>{{ $member->sponsor_id }}</td>
              <td>{{ \Carbon\Carbon::parse($member->created_at)->format('d-m-Y') }}</td>
              <td>
                @if($member->is_active)
                  <span class="badge bg-success">Active</span>
                @else
                  <span class="badge bg-danger">Inactive</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-center mt-3">
        {{ $teamMembers->links() }}
      </div>
      @else
      <p class="text-danger mt-3">No team members found.</p>
      @endif
    </div>
  </div>
</div>
@endsection
