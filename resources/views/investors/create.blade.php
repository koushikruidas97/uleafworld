@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Investor</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Investor</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-5 text-end">
        <a href="{{ route('investors.index') }}" class="btn btn-primary">
            <i class="fas fa-long-arrow-alt-left"></i> Back to Investors List
        </a>
    </div>
    <div class="col-sm-12 mt-4 mbr-5">
        @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Create Investor</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('investors.store') }}">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="name">Name:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Password:</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="agent_id">Assign Agent:</label>
                        <select name="agent_id" class="form-control" required>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Create Investor</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection