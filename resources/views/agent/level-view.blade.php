@extends('layouts.app')

@section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> Level View</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
          <span class="slash">/</span>
          <span>Level View</span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">My Team Overview</h5>
      </div>

      <div class="card-body">

        <div class="row mb-3">
          <div class="col-md-6">
            <button class="btn btn-info">
              My Directs: <span class="badge badge-light">{{ $directMembers->count() }}</span>
            </button>
            <button class="btn btn-warning">
              My Team: <span class="badge badge-light">{{ $teamMembers->count() }}</span>
            </button>
          </div>
        </div>

        @if(!empty($levelStats))
        <div class="table-responsive mt-3">
          <table class="table table-bordered table-hover table-dark">
            <thead class="text-center">
              <tr>
                <th>Level</th>
                <th>Total Members</th>
                <th>Active</th>
                <th>Inactive</th>
                <th>Business (₹)</th>
                <th>Estimated Income</th>
                <th>Level Open</th>
                <th>Required Directs</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($levelStats as $stat)
              <tr class="text-center">
                <td>Level - {{ $stat['level'] }}</td>
                <td><span class="badge badge-primary">{{ $stat['total'] }}</span></td>
                <td><span class="badge badge-success">{{ $stat['active'] }}</span></td>
                <td><span class="badge badge-danger">{{ $stat['inactive'] }}</span></td>
                <td>{{ $stat['business'] }}</td>
                <td>{{ $stat['income'] }}</td>
                <td>
                  @if($stat['open'] == 'Yes')
                    <span class="badge badge-success">Yes</span>
                  @else
                    <span class="badge badge-danger" data-toggle="tooltip" title="Required {{ $stat['required'] }} directs to unlock">
                      No
                    </span>
                  @endif
                </td>
                <td>
                  @if($stat['required'] > 0)
                    <span class="text-warning">Required {{ $stat['required'] }}</span>
                  @else
                    <span class="text-success">No Requirement</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="mt-4 text-danger">No data found for levels.</div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Optional: Bootstrap Tooltip Activation -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    $('[data-toggle="tooltip"]').tooltip();
  });
</script>

@endsection
