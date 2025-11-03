@extends('layouts.app') @section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> Profile</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>Profile</span>
        </p>
      </div>
    </div>
  </div>
  <div class="col-sm-12 mt-4 mbr-5">
   
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">My Profile</h5>
      </div>
      <div class="card-body">
        <div class="form-panel">
          <div class="row">
              {{-- Success Message --}}
                @if (session('success'))
                  <div style="color: green; font-weight: bold; margin-bottom: 10px;">
                    {{ session('success') }}
                  </div>
                @endif
                
                {{-- Error Messages --}}
                @if ($errors->any())
                  <div style="color: red; margin-bottom: 10px;">
                    <ul style="margin: 0; padding-left: 20px;">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

            <div class="col-lg-12">
              <form
                id="frmEdit"
                action="/agent/profileUpdate"
                method="post"
                enctype="multipart/form-data"
              >
                @csrf
                <div class="row">
                    <!-- Name (Disabled) -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Name*</label>
                        <input type="text" name="name" class="form-control" value="{{ $profileData->name ?? '' }}" disabled />
                    </div>
            
                    <!-- Guardian Name -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Father/Guardian Name*</label>
                        <input type="text" name="gurdian" class="form-control" value="{{ $profileData->gurdian ?? '' }}" />
                    </div>
            
                    <!-- Date of Birth -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Date of Birth*</label>
                        <input type="date" name="dob" class="form-control" value="{{ $profileData->dob ?? '' }}" />
                    </div>
            
                    <!-- Mobile (Disabled) -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Mobile*</label>
                        <input type="text" name="mobile" class="form-control" value="{{ $profileData->mobile ?? '' }}"/>
                    </div>
            
                    <!-- Email -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Email ID*</label>
                        <input type="email" name="email" class="form-control" value="{{ $profileData->email ?? '' }}" disabled />
                    </div>
            
                    <!-- Gender -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Gender*</label>
                        <select name="gender" class="form-control">
                            <option value="">Select</option>
                            <option value="male" {{ $profileData->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $profileData->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
            
                    <!-- Country -->
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Country*</label>
                        <select name="country" class="form-control">
                            <option value="">- - - Select - - -</option>
                            <option value="India" {{ $profileData->country == 'India' ? 'selected' : '' }}>India</option>
                            <option value="USA" {{ $profileData->country == 'USA' ? 'selected' : '' }}>USA</option>
                            <option value="UK" {{ $profileData->country == 'UK' ? 'selected' : '' }}>UK</option>
                            <!-- Add more countries as needed -->
                        </select>
                    </div>
            
                    <!-- State (Dropdown or Text) -->
                    <div class="form-group col-md-4 col-sm-6" id="state_select">
                        <label>State*</label>
                        <select name="state_select" class="form-control">
                            <option value="">- - - Select - - -</option>
                            @php
                                $states = ['Jharkhand', 'Bihar', 'West Bengal', 'Maharashtra', 'Delhi', 'Karnataka'];
                            @endphp
                            @foreach ($states as $state)
                                <option value="{{ $state }}" {{ $profileData->state == $state ? 'selected' : '' }}>{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Optional: If using text input for state -->
                    <div class="form-group col-md-4 col-sm-6" id="state_single" style="display: none">
                        <label>State*</label>
                        <input type="text" name="state_single" class="form-control" value="{{ $profileData->state ?? '' }}" />
                    </div>
            
                    <!-- Submit -->
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-danger col-md-2 col-sm-3">Save</button>
                    </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
