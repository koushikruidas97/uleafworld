@extends('layouts.app') @section('content')
<div class="col-sm-10">
  <div class="ban">
    <div class="left-ban">
      <div class="left-ban-text">
        <p><i class="fas fa-user-plus"></i> View member</p>
      </div>
    </div>
    <div class="right-ban">
      <div class="right-ban-text">
        <p>
          <span class="parent-page" onclick="window.location.href='/dashboard'"
            >Dashboard</span
          >
          <span class="slash">/</span>
          <span>View member</span>
        </p>
      </div>
    </div>
  </div>
  <div class="col-sm-12 mt-4 mbr-5">
    <div class="card shadow">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">View Member</h5>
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
                            <a href="{{ route('member.mydirect') }}" class="btn btn-info">
                                My Direct : <span class="badge badge-light">{{ $directMembers->count() }}</span>
                            </a>
                        
                            <a href="{{ route('member.myteam') }}" class="btn btn-warning">
                                My Team : <span class="badge badge-light">{{ $teamMembers->count() }}</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-lg-12">
                        <form id="frmAdd" action="{{ route('view.member') }}" method="post"> 
                        @csrf
                        	<div class="row">  
                        	    <div class="form-group col-md-4 col-sm-6">	
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" required="" checked="checked" name="search_by" value="mem_code" class="form-check-input">
                                            Member Code
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                        <input type="radio" required="" checked="checked" name="search_by" value="mem_name" class="form-check-input">
                                            Member Name
                                        </label>
                                    </div>
                                </div>  
                                <div class="form-group col-md-4 col-sm-6">
                                <label>Member Code/Name</label>
                                <input type="text" name="mem_name_id" class="form-control" value="">
                                </div>
                            </div>    
                            <div class="row mt-5">  
                                <div class="form-group col-md-4 col-sm-6">
                                <input type="date" name="start_date" value="" class="dp-1 datepicker form-control" placeholder="From Date">
                                </div>
                                <div class="form-group col-md-1 col-sm-1 text-center p-1">To</div>
                                <div class="form-group col-md-4 col-sm-6">
                                <input type="date" name="end_date" value="" class="dp-1 datepicker form-control" placeholder="To Date">
                                </div>      
                                <div class="form-group col-md-3 col-sm-6">
                                    <button type="submit" name="submit" id="submit" class="btn btn-danger">Search</button>
                                </div>
                            </div>
                        </form>
                        @if(isset($members) && $members->count())
                        <div class="table-responsive mt-4">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>#</th>
                                        <th>Member Code</th>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Email</th>
                                        <th>Joining Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($members as $i => $member)
                                        <tr>
                                            <td>{{ $members->firstItem() + $i }}</td>
                                            <td>{{ $member->user_id }}</td>
                                            <td>{{ $member->name }}</td>
                                            <td>{{ $member->mobile }}</td>
                                            <td>{{ $member->email }}</td>
                                            <td>{{ \Carbon\Carbon::parse($member->created_at)->format('d-m-Y') }}</td>
                                            <td>
                                                @if($member->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        
                            <div class="d-flex justify-content-center">
                                {{ $members->links() }}
                            </div>
                        </div>
                        @else
                            <div class="mt-4 text-danger">No downline members found.</div>
                        @endif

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
