@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-users"></i> Users List</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Users List</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="col-sm-12 mt-3">
        
        <form method="GET" action="{{ route('admin.income.index') }}" class="row g-2">
            <div class="col-md-3">
                <select name="search_by" class="form-control">
                    <option value="">Search By</option>
                    <option value="user_id" {{ request('search_by') == 'mem_code' ? 'selected' : '' }}>User ID</option>
                    <option value="name" {{ request('search_by') == 'mem_name' ? 'selected' : '' }}>Name</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="mem_name_id" class="form-control" value="{{ request('mem_name_id') }}" placeholder="Enter value">
            </div>
            <div class="col-md-2">
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100" type="submit"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>
    </div>
    
    <!-- Overall Bonus Totals -->
<div class="col-sm-12 mt-3">
    <div class="card shadow-sm border-success">
        <div class="card-body">
            <h5 class="mb-3"><i class="fas fa-chart-line"></i> Overall Income Summary</h5>
            <div class="row text-center">
                <div class="col-md-2 mb-2">
                    <div class="p-2 bg-primary text-white rounded">
                        Creative Matching<br>
                        <strong>₹{{ number_format($totalCreative, 2) }}</strong>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <div class="p-2 bg-info text-white rounded">
                        Awareness Reward<br>
                        <strong>₹{{ number_format($totalAwareness, 2) }}</strong>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    <div class="p-2 bg-warning text-dark rounded">
                        Personal Team<br>
                        <strong>₹{{ number_format($totalPersonal, 2) }}</strong>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    <div class="p-2 bg-secondary text-white rounded">
                        Global Team Level<br>
                        <strong>₹{{ number_format($totalGlobal, 2) }}</strong>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    <div class="p-2 bg-success text-white rounded">
                        Fast Track<br>
                        <strong>₹{{ number_format($totalFastTrack, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- User Table -->
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                
                @if(session('success'))
                    <div style="color:green">{{ session('success') }}</div>
                @endif

                <div class="tresponsive">
                    <table class="table table-striped table-hovered">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Parent User</th>
                                
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $member)
                            <tr>
                                <td>{{ $member->user_id }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->parent ? $member->parent->name : '-' }}</td>
                               

                               
                               <td>
                               <div class="btn-group" role="group" style="flex-wrap: wrap; gap: 5px;">

                                    <a href="{{ route('admin.creativeMatching', $member->id) }}" class="btn btn-sm btn-primary">
                                        Creative Matching Bonus<br>
                                        <small>(Total: ₹{{ number_format($member->creative_matching_total, 2) }})</small>
                                    </a>
                                
                                    <a href="{{ route('admin.awarenessReward', $member->id) }}" class="btn btn-sm btn-info">
                                        Awareness Reward<br>
                                        <small>(Total: ₹{{ number_format($member->awareness_total, 2) }})</small>
                                    </a>
                                
                                    <a href="{{ route('admin.personalTeam', $member->id) }}" class="btn btn-sm btn-warning">
                                        Personal Team Bonus<br>
                                        <small>(Total: ₹{{ number_format($member->personal_team_total, 2) }})</small>
                                    </a>
                                
                                    <a href="{{ route('admin.globalTeamLevel', $member->id) }}" class="btn btn-sm btn-secondary">
                                        Global Team Level<br>
                                        <small>(Total: ₹{{ number_format($member->global_team_total, 2) }})</small>
                                    </a>
                                
                                    <a href="{{ route('admin.fastTrack', $member->id) }}" class="btn btn-sm btn-success">
                                        Fast Track Bonus<br>
                                        <small>(Total: ₹{{ number_format($member->fast_track_total, 2) }})</small>
                                    </a>
                                     <div class="btn btn-sm btn-danger">
                                        <strong>💰 Total Income: ₹{{ number_format($member->total_income, 2) }}</strong>
                                    </div>
                                     <div class="btn btn-sm btn-warning">
                                        <strong>💰 Working Wallet: ₹{{ number_format($member->working_wallet, 2) }}</strong>
                                    </div>
                                </div>
                                
                                <!-- 🧮 User's Total Income -->
                               


                            </td>
                            
                            

                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No users found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $users->withQueryString()->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
