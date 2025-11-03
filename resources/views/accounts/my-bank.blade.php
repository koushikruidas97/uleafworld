@extends('layouts.app') @section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> My Bank</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>My Bank</span>
        </p>
      </div>
    </div>
  </div>
  <div class="col-sm-12 mt-4 mbr-5">
   
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">My Bank</h5>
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
              <form id="frmEdit" action="/agent/bankUpdate" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-6">
                      <label>IFSC*</label>
                      <input type="text" name="ifsc" id="ifsc" value="{{ old('ifsc', $bankData->ifsc) }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-6">
                      <label>Bank Name*</label>
                      <input type="text" name="bnk_nm" id="bnk_nm" value="{{ old('bnk_nm', $bankData->bnk_nm) }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-6">
                      <label>Branch*</label>
                      <input type="text" name="branch" id="brnch_nm" value="{{ old('branch', $bankData->branch) }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-6">
                      <label>A/C Number*</label>
                      <input type="text" name="acc_no" class="form-control" value="{{ old('acc_no', $bankData->acc_no) }}" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-6">
                      <label>A/C Holder Name*</label>
                      <input type="text" name="acc_nm" class="form-control" value="{{ old('acc_nm', $bankData->acc_nm) }}" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-6">
                      <label>A/C Type</label>
                      <select name="acc_type" class="form-control">
                        <option value="">Select</option>
                        <option value="current" {{ old('acc_type', $bankData->acc_type) == 'current' ? 'selected' : '' }}>Current</option>
                        <option value="savings" {{ old('acc_type', $bankData->acc_type) == 'savings' ? 'selected' : '' }}>Savings</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-6">
                      <label>PAN Number*</label>
                      <input type="text" name="pan_no" value="{{ old('pan_no', $bankData->pan_no) }}" class="form-control" maxlength="10" minlength="10" required>
                    </div>
                    <div class="col-md-12 mt-3">
                      <button type="submit" class="btn btn-danger col-md-2 col-sm-3">Save</button>
                    </div>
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
