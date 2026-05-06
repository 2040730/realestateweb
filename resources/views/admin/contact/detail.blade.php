@extends('admin.layouts.app')
@section('content')
<section class="content-header">
	<div class="container-fluid my-2">
		<div class="row mb-2">
			<div class="col-sm-6">
			</div>
			<div class="col-sm-6 text-right">
				<a href="{{route('contacts.index')}}" class="btn btn-primary">Back</a>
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
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header pt-3">
                    <h1 class="h5 mb-3">Contact Response Detail</h1>

						<div class="row invoice-info">
								<div class="col-6 mb-3">
									<p class="mb-3">{{$contacts->name}}</p>
                                    <p class="mb-3">Phone : {{$contacts->phone}}</p>
                                    <p class="mb-3">Email : {{$contacts->email}}</p>
								</div>
                                <div class="col-6 mb-3">
                                        <h5>Request Message :</h5>
                                        <span>{{$contacts->message}}</span>
                                    </div>
								<div class="col-6 mb-3">
									<h5>Subject :</h5>
									<p>{{$contacts->subject}}</p>
								</div>
        
							</div>
					
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /.card -->
</section>
@endsection
@section('customJs')
<script></script>
@endsection