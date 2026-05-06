@extends('admin.layouts.app')
@section('content')
<!-- Content Header (Page header) -->
<!-- Content Header (Page header) -->
<section class="content-header">
	<div class="container-fluid my-2">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Edit Brand</h1>
			</div>
			<div class="col-sm-6 text-right">
				<a href="{{route('stones.index')}}" class="btn btn-primary">Back</a>
			</div>
		</div>
	</div>
	<!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
	<!-- Default box -->
	<div class="container-fluid">
    <form action="" method="post"  name="editStoneForm" id="editStoneForm">
		<div class="card">
			<div class="card-body">
				<div class="row">
					<div class="col-md-6">
						<div class="mb-3">
							<label for="name">Name</label>
							<input type="text" value="{{$stone->name}}" name="name" id="name" class="form-control" placeholder="Name">
                            <p></p>	
						</div>
					</div>
					<div class="col-md-6">
						<div class="mb-3">
							<label for="email">Slug</label>
							<input type="text" value="{{$stone->slug}}" name="slug" id="slug" class="form-control" placeholder="Slug">	
                            <p></p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="mb-3">
							<input type="hidden" id="image_id" name="image_id" value="">
							<label for="status">Featured Image</label>
							<div id="image" class="dropzone dz-clickable" style="border: 2px dashed rgb(0, 135, 247)">
								<div class="dz-message needsclick">    
									<br>Drop files here or click to upload.<br><br>                                            
								</div>
							</div>
						</div>
                        <img width="250" src="{{asset('uploads/stones/' .$stone->image)}}" alt="">

					</div>

                    <div class="col-md-6">
							<div class="mb-3">
								<label for="email">Status</label>
								<select name="status" id="status" class="form-control">
									<option {{($stone->status == 1) ? 'selected' : ''}} value="1">Active</option>
									<option {{($stone->status == 0) ? 'selected' : ''}} value="0">Deactive</option>
								</select>
								<p></p>
							</div>
							<div class="col-md-12">
                     <div class="mb-3">
                        <label for="status">Show on Home Page</label>
                        <select name="showHome" id="showHome" class="form-control">
                           <option {{($stone->showHome == 'Yes') ? 'selected' : ''}} value="Yes">Yes</option>
                           <option {{($stone->showHome == 'No') ? 'selected' : ''}} value="No">No</option>
                        </select>
                     </div>
                  </div>
						</div>

                        <div class="col-md-12 mt-4">
                     <div class="mt-3">
                        <label for="name">Description</label>
                        <textarea name="description" id="description" cols="30" rows="10" class="summernote" placeholder="Description">{{$stone->description}}</textarea>
                        <p></p>
                     </div>
                  </div>



				</div>
			</div>
		</div>

		<div class="pb-5 pt-3">
			<button class="btn btn-primary">Update</button>
			<a href="{{route('stones.index')}}" class="btn btn-outline-dark ml-3">Cancel</a>
		</div>

</form>
	</div>
	<!-- /.card -->
</section>
<!-- /.content -->
@endsection
@section('customJs')
<script>

$("#editStoneForm").submit(function(event){
	  	event.preventDefault();
	  	var element = $(this);
	  	$.ajax({
	  		url: '{{ route("stones.update", $stone->id)}}',
	  		type: 'put',
	  		data: element.serializeArray(),
	  		datatype: 'json',
	  		success: function(response){
	  
	  			
	  			// 
	  
	  			if (response["status"] == true){
	  
	  				window.location.href="{{route('stones.index')}}";
	  
	  				 $("#name").removeclass('is-invalid').siblings('p').removeclass('invalid-feedback').html("");
	  
	  				 $("#slug").removeclass('is-invalid').siblings('p').removeclass('invalid-feedback').html("");
	  
	  
	  			}else{
	  
	  
	  				var errrors = response['errors'];
	  			if (errors['name']){
	  
	  				$("#name").addclass('is-invalid').siblings('p').addclass('invalid-feedback').html(errors['name']);
	  
	  			}else{
	  				$("#name").removeclass('is-invalid').siblings('p').removeclass('invalid-feedback').html("");
	  			}
	  			if (errors['slug']){
	  
	                   $("#slug").addclass('is-invalid').siblings('p').addclass('invalid-feedback').html(errors['slug']);
	  
	                 }else{
	  				$("#slug").removeclass('is-invalid').siblings('p').removeclass('invalid-feedback').html("");
	  			}
	  			}
	  			// 
	  
	  		}, error: function(jqXHR, exception){
	  			console.log("Something went wrong");
	  		}
	  	})
	  
	  });


$("#name").change(function(){
	  	element = $(this);
	  
	  	$.ajax({
	  		url: '{{ route('getSlug') }}',
	  		type: 'get',
	  		data: {title: element.val()},
	  		datatype: 'json',
	  		success: function(response){
	  			if (response["status"] == true) {
	  				$("#slug").val(response["slug"]);
	  			}
	  	
	  		}
	  	});
	  });






	Dropzone.autoDiscover = false;    
	const dropzone = $("#image").dropzone({ 
	  init: function() {
	      this.on('addedfile', function(file) {
	          if (this.files.length > 1) {
	              this.removeFile(this.files[0]);
	          }
	      });
	  },
	  url:  "{{ route('temp-images.create') }}",
	  maxFiles: 1,
	  paramName: 'image',
	  addRemoveLinks: true,
	  acceptedFiles: "image/jpeg,image/png,image/gif,image/webp",
	  headers: {
	      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	  }, success: function(file, response){
	    $("#image_id").val(response.image_id);
	    //   console.log(response);
	  }
	});
	
	
</script>
@endsection