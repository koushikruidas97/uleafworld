@extends('layouts.app') @section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> Withdraw</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>Withdraw</span>
        </p>
      </div>
    </div>
  </div>

  <div class="col-sm-12 mt-4 mbr-5">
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
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Working Balance</h5>
      </div>
      <div class="card-body">
        <div class="form-panel">
          <div class="row">
            <div class="col-lg-12">
              <div class="title-2 mb-4">
                <span class="btn btn-danger">
                    Working Balance : <i class="fa fa-inr"></i> {{ $user->working_wallet ?? 0.00 }}

                </span>

              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <form id="frmAdd" action="/agent/withdraw" method="post">
                  @csrf
                <input type="hidden" id="usd_rate" value="88" />
                <div class="row">
                  <div class="form-group col-md-6 col-sm-6">
                    <label>Wallet *</label>
                    <select
                      class="form-control"
                      name="wallet_name"
                      id="wallet"
                      required=""
                    >
                      <option value="">---Select---</option>
                      <option value="working" selected="">
                        Working Wallet
                      </option>
                      <!--<option value="roi" selected>Trade Wallet</option>-->
                    </select>
                    <!--<p>Trade wallet will be open on Monday</p>-->
                  </div>

                  <div class="form-group col-md-6 col-sm-6">
                    <label>Amount*</label>
                    <input
                      type="text"
                      name="amount"
                      id="amount"
                      class="form-control"
                      data-rule-required="true"
                      data-rule-number="true"
                    />
                    <div id="usdAmount"></div>
                  </div>

                  <div class="form-group col-md-12 col-sm-12">
                    <label>Select the Payment Method</label><br />
                    <label>
                      <input
                        type="radio"
                        name="pay_through"
                        value="bank"
                        checked=""
                        required=""
                      /><img src="{{asset('backend/images/bank.png')}}" />
                    </label>
                  </div>

                  <div class="form-group col-md-4 col-sm-4">
                    <label>Bank Name*</label>
                    <input
                      type="text"
                      name="bank_name"
                      value="{{ $user->bnk_nm ?? '' }}"
                      class="form-control"
                      placeholder="Enter Bank Name"
                      data-rule-required="true"
                    />
                  </div>

                  <div class="form-group col-md-4 col-sm-4">
                    <label>Account Name*</label>
                    <input
                      type="text"
                      name="acc_name"
                      value="{{ $user->bnk_nm ?? '' }}"
                      class="form-control"
                      placeholder="Enter A/c Name"
                      data-rule-required="true"
                    />
                  </div>

                  <div class="form-group col-md-4 col-sm-4">
                    <label>Account No.*</label>
                    <input
                      type="text"
                      name="acc_no"
                      value="{{ $user->acc_no ?? '' }}"
                      class="form-control"
                      placeholder="Enter A/c No."
                      data-rule-required="true"
                    />
                  </div>

                  <div class="form-group col-md-4 col-sm-4">
                    <label>IFSC Code*</label>
                    <input
                      type="text"
                      name="ifsc"
                      value="{{ $user->ifsc ?? '' }}"
                      class="form-control"
                      placeholder="Enter IFSC Code"
                      data-rule-required="true"
                    />
                  </div>

                  <div class="form-group col-md-4 col-sm-4">
                    <label>PAN No.</label>
                    <input
                      type="text"
                      name="pan_no"
                      value="{{ $user->pan_no ?? '' }}"
                      class="form-control"
                      placeholder="Enter PAN No."
                      readonly=""
                    />
                  </div>

                  <div class="col-md-12 mt-3">
                    <input
                      type="hidden"
                      name="redeem_with"
                      value="inr"
                      readonly=""
                      data-rule-required="true"
                    />
                    <button
                      type="submit"
                      name="submit"
                      id="submit"
                      value="Proceed"
                      class="btn btn-danger col-md-2 col-sm-3"
                    >
                      Proceed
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
