@extends('layouts.app')

@section('content')
        <!--**********************************
    Sidebar end
***********************************-->
        <!--**********************************
	Content body start
***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                <div class="row">
                    	<!-- Button trigger modal -->
							
							<!-- Modal -->
							<div class="modal fade" id="exampleModalpopover">
								<div class="modal-dialog modal-dialog-centered" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">Add Roles</h5>
											<button type="button" class="btn-close" data-bs-dismiss="modal">
											</button>
										</div>
										<div class="modal-body">
							    <form class="myform" action="{{ route('store.Role') }}" method="POST">
                        @csrf
                        <input type="hidden" name="edit_id" id="id" />
                        <div class="mb-3">
                            <label for="title" class="form-label"> Name</label>
                            <input type="text" name="name" class="form-control" id="name" />
                        </div>
              
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success save-btn">
                </div>
                </form>
						
									</div>
								</div>
							</div>
                     <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Restaurants </h4>
                        <a href="User/create" class="btn btn-primary">Create</a>
                        {{-- <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#exampleModalpopover">Create</button> --}}
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center     " style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Cnic</th>
                                        <th>Contact</th>
                                        <th>Roles</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                        {{-- <td><img class="rounded-circle" width="35" src="public/assets/images/profile/small/pic1.jpg" alt=""></td> --}}
                                        @foreach($User as $item)
                                         <tr>
                                              <td class="id">{{ $item->id }}</td>
                                              <td class="name">{{ $item->name }}</td>
                                              <td class="name">{{ $item->email }}</td>
                                              <td class="name">{{ $item->cnic }}</td>
                                              <td class="name">{{ $item->contact }}</td>
                                              <td class="name">  {{ $item->roles->first()->name ?? 'No Role' }}</td>
                                              <td class="name">
                                                {{-- {{$item->restaurant->status ?? ''}} --}}
                                                @if($item->restaurant->status == 'active')
                                                      <span class="badge light badge-success">

                                                <i class="fa fa-circle text-success me-1"></i>
                                                {{$item->restaurant->status }}
                                            </span>
                                                @elseif($item->restaurant->status == 'suspended')
 <span class="badge light badge-danger">

                                                <i class="fa fa-circle text-danger me-1"></i>
                                                    {{$item->restaurant->status ?? ''}} 
                                            </span>
                                            @else
 <span class="badge light badge-warning">

                                                <i class="fa fa-circle text-warning me-1"></i>
                                                    {{$item->restaurant->status ?? ''}} 
                                            </span>
                                            @endif
                                               </td>
                                               
                                        <td>
                                       <div class=" align-items-center gap-1">

    <!-- Edit -->
    {{-- <a href="#"
       class="btn btn-primary shadow btn-xs sharp edit-btn"
       data-url="{{ route('store.User') }}">
        <i class="fa fa-pencil"></i>
    </a> --}}

    <!-- Delete -->
    {{-- <a href="#"
       class="btn btn-danger shadow btn-xs sharp"
       data-url="{{ route('delete.User', $item->id) }}"
       data-msg="Are you sure you want to delete this District"
       data-method="get"
       onclick="logoutAndDeleteFunction(this)">
        <i class="fa fa-trash"></i>
    </a> --}}
<a href="{{ route('User.edit', $item->id) }}"
       class="btn btn-success shadow btn-xs sharp"
     
     >
       <i class="fa fa-edit"></i>
    </a>
    <a href="{{ route('restaurant.show.analytics', $item->restaurant->id) }}" class="btn btn-success shadow btn-xs sharp">
    <i class="fa fa-eye"></i>
</a>
    <!-- Dropdown (3 dots) -->
    {{-- <div class="dropdown">
        <a href="#" class="btn btn-light shadow btn-xs sharp"
           data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-ellipsis-v"></i>
        </a>

        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="#"> view profile</a>
            <a class="dropdown-item" href="#"> Reject Profile</a>
        </div>
    </div> --}}

</div>
												
                                        </td>	
                                    </tr>

                                        @endforeach
                                    
                                 											
                                 
                                 
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
                </div>
               
            </div>
        </div>
        <!--**********************************
	Content body end
***********************************-->
        <!--**********************************
    Footer start
***********************************-->
       @endsection