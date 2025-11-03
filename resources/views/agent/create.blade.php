@extends('layouts.app') @section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> New member</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>New member</span>
        </p>
      </div>
    </div>
  </div>
  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Create New Member</h5>
      </div>
      <div class="card-body">
        <div class="form-panel">
          <div class="row">
            {{-- Success Message --}} @if (session('success'))
            <div style="color: green; font-weight: bold; margin-bottom: 10px">
              {{ session('success') }}
            </div>
            @endif {{-- Error Messages --}} @if ($errors->any())
            <div style="color: red; margin-bottom: 10px">
              <ul style="margin: 0; padding-left: 20px">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            @endif

            <div class="col-lg-12">
              <form id="frmAdd" action="/agent/submit" method="post">
                  @csrf
                <div class="row">
                  <div class="col-lg-12">
                    <div class="title-2 mb-4">Introducer Details</div>
                  </div>

                  <div class="form-group col-md-4 col-sm-6">
                    <label>Introducer Code*</label>
                    <input
                      type="text"
                      name="intro"
                      id="intro"
                      class="form-control"
                      value="{{$userData->user_id}}"
                      data-rule-required="true"
                    />
                  </div>

                  <div class="form-group col-md-4 col-sm-6" id="introSection">
                    <label>Introducer Name</label>
                    <input
                      type="text"
                      name="intro_name"
                      value="{{$userData->name}}"
                      class="form-control"
                      readonly="readonly"
                    />
                  </div>

                  <div class="col-lg-12">
                    <div class="title-2 mb-4">Personal Details</div>
                  </div>

                  <div class="form-group col-md-3 col-sm-6">
                    <label>Name*</label>
                    <input
                      type="text"
                      name="name"
                      class="form-control"
                      data-rule-required="true"
                    />
                  </div>

                  <div class="form-group col-md-3 col-sm-6">
                    <label>Mobile No.*</label>
                    <input
                      type="text"
                      name="mobile"
                      id="mobile"
                      class="form-control"
                      maxlength="10"
                      data-rule-required="true"
                      data-rule-digits="true"
                      data-rule-minlength="10"
                      data-rule-maxlength="10"
                    />
                  </div>

                  <div class="form-group col-md-3 col-sm-6">
                    <label>Email ID</label>
                    <input
                      type="email"
                      name="email"
                      id="email"
                      class="form-control"
                    />
                  </div>
                  
                   <div class="form-group col-md-3 col-sm-6">
                        <label for="side" class="form-label">Side</label>
                        <select type="password" class="form-control" id="side" name="side">
                            <option class="None">None</option>
                            <option class="Left">Left</option>
                            <option class="Right">Right</option>
                        </select>
                    </div>

                  <div class="form-group col-md-4 col-sm-6">
                    <label>PAN No.</label>
                    <input
                      type="text"
                      name="pan_no"
                      id="pan_no"
                      class="form-control"
                      maxlength="10"
                      data-rule-digits="true"
                      data-rule-minlength="10"
                      data-rule-maxlength="10"
                    />
                  </div>
                  <div class="form-group col-md-4 col-sm-6">
                    <label>Country*</label>
                    <select
                      name="country"
                      id="country"
                      class="form-control"
                      required=""
                    >
                      <option value="">- - - Select - - -</option>
                      <option value="India">India</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4 col-sm-6" id="state_select">
                    <label>State*</label>
                    <select name="state_select" class="form-control">
                      <option value="">- - - Select - - -</option>
                      <option value="Andaman and Nicobar Islands">
                        Andaman and Nicobar Islands
                      </option>
                      <option value="Andhra Pradesh">Andhra Pradesh</option>
                      <option value="Arunachal Pradesh">
                        Arunachal Pradesh
                      </option>
                      <option value="Assam">Assam</option>
                      <option value="Bihar">Bihar</option>
                      <option value="Chandigarh">Chandigarh</option>
                      <option value="Chhattisgarh">Chhattisgarh</option>
                      <option value="Dadra and Nagar Haveli">
                        Dadra and Nagar Haveli
                      </option>
                      <option value="Daman and Diu">Daman and Diu</option>
                      <option value="Delhi">Delhi</option>
                      <option value="Goa">Goa</option>
                      <option value="Gujarat">Gujarat</option>
                      <option value="Haryana">Haryana</option>
                      <option value="Himachal Pradesh">Himachal Pradesh</option>
                      <option value="Jammu and Kashmir">
                        Jammu and Kashmir
                      </option>
                      <option value="Jharkhand">Jharkhand</option>
                      <option value="Karnataka">Karnataka</option>
                      <option value="Kenmore">Kenmore</option>
                      <option value="Kerala">Kerala</option>
                      <option value="Lakshadweep">Lakshadweep</option>
                      <option value="Madhya Pradesh">Madhya Pradesh</option>
                      <option value="Maharashtra">Maharashtra</option>
                      <option value="Manipur">Manipur</option>
                      <option value="Meghalaya">Meghalaya</option>
                      <option value="Mizoram">Mizoram</option>
                      <option value="Nagaland">Nagaland</option>
                      <option value="Narora">Narora</option>
                      <option value="Natwar">Natwar</option>
                      <option value="Odisha">Odisha</option>
                      <option value="Pondicherry">Pondicherry</option>
                      <option value="Punjab">Punjab</option>
                      <option value="Rajasthan">Rajasthan</option>
                      <option value="Sikkim">Sikkim</option>
                      <option value="Tamil Nadu">Tamil Nadu</option>
                      <option value="Telangana">Telangana</option>
                      <option value="Tripura">Tripura</option>
                      <option value="Uttar Pradesh">Uttar Pradesh</option>
                      <option value="Uttarakhand">Uttarakhand</option>
                      <option value="Vaishali">Vaishali</option>
                      <option value="West Bengal">West Bengal</option>
                    </select>
                  </div>
                  <div
                    class="form-group col-md-4 col-sm-6"
                    id="state_single"
                    style="display: none"
                  >
                    <label>State*</label>
                    <input
                      type="text"
                      name="state_single"
                      id="state"
                      class="form-control"
                    />
                  </div>
                  <div class="col-md-12 mt-3">
                    <button
                      type="submit"
                      name="submit"
                      id="submit"
                      value="Save"
                      class="btn btn-danger col-md-2 col-sm-3"
                    >
                      Save
                    </button>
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
