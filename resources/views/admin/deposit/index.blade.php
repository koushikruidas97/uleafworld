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
              <div class="table-panel">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="title-2 mb-4">
                      <a href="myfund-request" class="btn btn-info"
                        >New Request</a
                      >
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-12">
                    <div class="table-responsive">
                      <table
                        class="table table-bordered table-custom table-hover"
                      >
                        <thead>
                          <tr>
                            <th>Sl.</th>
                            <th>Amount</th>
                            <th>INR</th>
                            <th>Date</th>
                            <th>Payment Details</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1.</td>
                            <td>$ 100.00</td>
                            <td>Rs. 9000.00</td>
                            <td>09-07-2025</td>
                            <td>
                              <a
                                href="#"
                                data-toggle="modal"
                                data-target="#myModalFR686e5eba36818"
                                class="text-white"
                              >
                                <i class="fa fa-search"></i> View
                              </a>
                              <!-- Modal -->
                              <div
                                id="myModalFR686e5eba36818"
                                class="modal fade"
                                role="dialog"
                                aria-hidden="true"
                                style="display: none"
                              >
                                <div class="modal-dialog">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title">
                                        Payment Details
                                      </h5>
                                      <button
                                        type="button"
                                        class="close text-white"
                                        data-dismiss="modal"
                                      >
                                        ×
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                      <div class="table-responsive">
                                        <table
                                          class="table table-bordered table-hover table-dark"
                                        >
                                          <tbody>
                                            <tr>
                                              <td>Transaction ID</td>
                                              <td></td>
                                            </tr>
                                            <tr>
                                              <td>Name</td>
                                              <td></td>
                                            </tr>
                                            <tr>
                                              <td>Mobile</td>
                                              <td></td>
                                            </tr>
                                            <tr>
                                              <td>From Upi Address</td>
                                              <td></td>
                                            </tr>
                                            <tr>
                                              <td>To Upi Address</td>
                                              <td></td>
                                            </tr>
                                            <tr>
                                              <td>Date</td>
                                              <td>01-01-1970</td>
                                            </tr>
                                            <!-- <tr><td>Time</td><td></td></tr>-->
                                          </tbody>
                                        </table>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                            <td>
                              <span class="badge badge-warning">Request</span
                              ><br />
                            </td>
                          </tr>
                        </tbody>
                      </table>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
