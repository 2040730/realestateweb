@extends('admin.layouts.app')

@section('content')


	<!-- Content Header (Page header) -->
    <section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Contact Us Response</h1>
							</div>

						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">
                        @include('admin.message')
						<div class="card">
                        <form action="" method="get">
							<div class="card-header">
                                <div class="card-title">
                                    <button type="button" onclick="window.location.href='{{route("contacts.index") }}'" class="btn btn-default btn-sm">Reset</button>
                                </div>
								<div class="card-tools">
									<div class="input-group input-group" style="width: 250px;">
										<input value="{{Request::get('keyword')}}" type="text" name="keyword" class="form-control float-right" placeholder="Search">
					
										<div class="input-group-append">
										  <button type="submit" class="btn btn-default">
											<i class="fas fa-search"></i>
										  </button>
										</div>
									  </div>
								</div>
                             </form> 
							</div>
                         
							<div class="card-body table-responsive p-0">								
								<table class="table table-hover text-nowrap">
									<thead>
										<tr>
											<th width="60">ID</th>
											<th>Name</th>
											<th>Subject</th>
											<th>Message</th>
                                            <th width="100">Email</th>
											<th width="100">Mobile</th>
										</tr>
									</thead>
									<tbody>
                                        @if($contacts->isNotEmpty())
                                        @foreach($contacts as $contact)

                                        <tr>
											<td>{{$contact->id}}</td>
											<td> <a href="{{route('contacts.detail', [$contact->id])}}">{{$contact->name}} </a></td>
											<td>{{$contact->subject}}</td>
                                            <td>{{$contact->message}}</td>
                                            <td>{{$contact->phone}}</td>
                                            <td>{{$contact->email}}</td>
											
										</tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="5">Records Not Found</td>
                                        </tr>

                                        @endif
										
									
									</tbody>
								</table>										
							</div>
							<div class="card-footer clearfix">
                                {{$contacts->links()}}
								{{-- <ul class="pagination pagination m-0 float-right">
								  <li class="page-item"><a class="page-link" href="#">«</a></li>
								  <li class="page-item"><a class="page-link" href="#">1</a></li>
								  <li class="page-item"><a class="page-link" href="#">2</a></li>
								  <li class="page-item"><a class="page-link" href="#">3</a></li>
								  <li class="page-item"><a class="page-link" href="#">»</a></li>
								</ul> --}}
							</div>
						</div>
					</div>
					<!-- /.card -->
				</section>
				<!-- /.content -->

@endsection
@section('customJs')
<script>
	

</script>
@endsection