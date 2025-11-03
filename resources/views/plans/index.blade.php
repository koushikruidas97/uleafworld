@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Plans</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Plans</span>
                </p>
            </div>
        </div>
    </div>
    @php
    $user = session('user');
    @endphp
   
    <div class="col-sm-12 mt-5 text-end">
        <a href="{{ asset('backend/pdf/Adrizaa-United-Agent-Plans.pdf') }}" target="_blank" class="btn btn-primary">
          <i class="fas fa-file-pdf "></i> View Agent Plan

        </a>
         @if ($user && $user->role === 'admin')
        <a href="{{ route('plans.create') }}" class="btn btn-primary">
            <i class="fas fa-solid fa-circle-plus"></i> Create New Plan
        </a>
         @endif
    </div>
   
     @if ($user && $user->role === 'admin')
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
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Reward Bonus (%)</th>
                            <th>Business Point(BP)</th>
                            <th>Locking Period(days)</th>
                            @if ($user && $user->role === 'admin')
                            <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plans as $plan)
                        <tr>
                            <td>{{ $plan->id }}</td>
                            <td>{{ $plan->name }}</td>
                            <td>{{ $plan->description }}</td>
                            <td>{{ $plan->min_investment }}</td>
                            <td>{{ $plan->roi_percentage }}</td>
                            <td>{{ $plan->bp }}</td>
                            <td>{{ $plan->duration_days }}</td>
                            @if ($user && $user->role === 'admin')
                            <td>
                                <a href="{{ route('plans.edit', $plan) }}" class="btn btn-primary">Edit</a> 
                                <!--<form action="{{ route('plans.destroy', $plan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this plan?');">-->
                                <!--    @csrf-->
                                <!--    @method('DELETE')-->
                                <!--    <button type="submit" class="btn btn-danger">Delete</button>-->
                                <!--</form>-->
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection