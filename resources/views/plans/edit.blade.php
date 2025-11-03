@extends('layouts.app')
@section('content')
<div class="col-sm-10">
    <div class="ban">
        <div class="left-ban">
            <div class="left-ban-text">
                <p><i class="fas fa-user-plus"></i> Edit Plan</p>
            </div>
        </div>
        <div class="right-ban">
            <div class="right-ban-text">
                <p>
                    <span class="parent-page" onclick="window.location.href='/dashboard'">Dashboard</span>
                    <span class="slash">/</span>
                    <span>Edit Plan</span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-sm-12 mt-5 text-end">
        <a href="{{ route('plans.index') }}" class="btn btn-primary">
            <i class="fas fa-long-arrow-alt-left"></i> Back to Plans List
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
                <h5 class="mb-0">Edit Plan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('plans.update', $plan) }}">
                @csrf
                @method('PUT')

                    <div class="form-group mb-3">
                        <label for="name">Name:</label>
                        <input type="text" name="name"  value="{{ old('name', $plan->name) }}" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="description">Description:</label>
                        <textarea name="description" class="form-control">{{ old('description', $plan->description) }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="min_investment">Amount:</label>
                        <input type="number" step="0.01" name="min_investment" value="{{ old('min_investment', $plan->min_investment) }}" class="form-control" required>
                    </div>

                   

                    <div class="form-group mb-3">
                        <label for="roi_percentage">Reward Bonus (%):</label>
                        <input type="number" step="0.01" name="roi_percentage" value="{{ old('roi_percentage', $plan->roi_percentage) }}" class="form-control" required>
                    </div>
                    
                     <div class="form-group mb-3">
                        <label for="bp">Business Point(BP)</label>
                        <input type="number" step="0.01" name="bp" value="{{ old('bp', $plan->bp) }}" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="duration_days">Locking Period (days):</label>
                        <input type="number" name="duration_days" value="{{ old('duration_days', $plan->duration_days) }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Create Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection