@extends('layouts.app') @section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> New password</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>New password</span>
        </p>
      </div>
    </div>
  </div>
  <div class="col-sm-12 mt-4 mbr-5">
   
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Change password</h5>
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
             <form id="frmAdd" action="/agent/passwordUpdate" method="post">
                 @csrf
            	<div class="row">
                    <div class="form-group col-md-4 col-sm-6">
                        <label>Current Password*</label>
                        <input type="password" name="cur_pwd" id="cur_pwd" class="form-control" data-rule-required="true">
                        <div id="current_password"></div>
                    </div>
                    
                    <div class="form-group col-md-4 col-sm-6">
                        <div class="form-group">
                            <label>New Password*</label>
                            <input type="password" name="new_pwd" id="new_pwd" class="form-control" data-rule-required="true">
                        </div> 
                    </div>  
                    
                    <div class="form-group col-md-4 col-sm-6">
                        <div class="form-group">
                            <label>Confirm Password*</label>
                            <input type="password" name="conf_pwd" id="conf_pwd" class="form-control" data-rule-required="true">
                            <div id="confirm_password"></div>
                        </div> 
                    </div>  
                    <div class="col-md-12 mt-3">
                    	<button type="submit" name="submit" id="submit" value="Save" class="btn btn-danger col-md-2 col-sm-3">Save</button>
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
