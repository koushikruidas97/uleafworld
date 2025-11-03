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
        <form method="GET" action="{{ route('agents.index') }}" class="row g-2">
            <div class="col-md-3">
                <select name="search_by" class="form-control">
                    <option value="">Search By</option>
                    <option value="mem_code" {{ request('search_by') == 'mem_code' ? 'selected' : '' }}>User ID</option>
                    <option value="mem_name" {{ request('search_by') == 'mem_name' ? 'selected' : '' }}>Name</option>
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

    <!-- User Table -->
    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                @if(session('success'))
                    <div style="color:green">{{ session('success') }}</div>
                @endif

                <div class="tresponsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Parent User</th>
                                <th>Created by</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $member)
                            <tr>
                                <td>{{ $member->user_id }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->parent ? $member->parent->name : '-' }}</td>
                                <td>{{ $member->creator ? $member->creator->name : '-' }}</td>

                                <td>
                                    @if($member->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Blocked</span>
                                    @endif
                                </td>
                               <td>
                                    <a href="{{ route('admin.users.edit', $member->id) }}" class="btn btn-sm btn-info">Edit</a>
                                
                                    <form action="{{ route('agents.toggleStatus', $member->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm {{ $member->is_active ? 'btn-danger' : 'btn-success' }}" type="submit">
                                            {{ $member->is_active ? 'Block' : 'Activate' }}
                                        </button>
                                    </form>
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
                    {{ $members->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
