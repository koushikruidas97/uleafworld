@extends('layouts.app')

@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-users"></i> Investor List</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Investor List</span>
                </p>
            </div>
        </div>
    </div>

    @php
        $user = session('user');
    @endphp

    <div class="col-sm-12 mt-3">
        <div class="card br-primary">
            <div class="card-body">
                <div class="tresponsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Investor ID</th>
                                <th>Investor Name</th>
                                <th>Email</th>
                                <th>Added By Agent</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($investors as $investor)
                                <tr>
                                    <td>{{ $investor->user->user_id ?? 'N/A' }}</td>
                                    <td>{{ $investor->user->name ?? 'N/A' }}</td>
                                    <td>{{ $investor->user->email ?? 'N/A' }}</td>
                                    <td>
                                        {{ $investor->parent && $investor->parent->user ? $investor->parent->user->name : 'N/A' }}
                                    </td>
                                    <td>
                                        @if ($user && $user->role === 'admin')
                                            <a href="{{ route('investor.investments', $investor->user_id) }}" class="btn btn-sm btn-primary my-1">
                                                View Investment
                                            </a>
                                        @elseif ($user && $user->role === 'agent')
                                            <a href="{{ route('investor.agentinvestments', $investor->user_id) }}" class="btn btn-sm btn-primary my-1">
                                                View Investment
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
