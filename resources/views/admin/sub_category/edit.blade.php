@extends('admin.layouts.app')
@section('content')
	<!-- Content Header (Page header) -->
   <section class="content-header">					
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Edit Sub Category</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{route('sub-categories.index')}}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">
                  <form action="" method="put" name="subCategoryForm" id="subCategoryForm">
						<div class="card">
							<div class="card-body">								
								<div class="row">
                                    <div class="col-md-12">
										<div class="mb-3">
											<label for="name">Category</label>
											<select name="category" id="category" class="form-control">
												<option value="">Select a category</option>
                                    @if($categories->isNotEmpty())
                                    @foreach($categories as $category )
                                       <option {{ ($subCategory->category_id == $category->id) ? 'selected' : ''}}
										 value="{{ $category->id }}"> {{ $category->name }} </option>
                                    @endforeach   
                                    @endif
                                  </select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" value="{{$subCategory->name}}" name="name" id="name"  class="form-control" placeholder="Name" required>	
											<p></p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="email">SEO URL(allowed character 'A-Z, a-z, 0-9,')</label>
											<input type="text" value="{{$subCategory->slug}}" name="slug" id="slug" class="form-control" placdeholder="slug" required>	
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
                     @if(!empty($category->image))
                     <div>
                        <img width="250" height="200" src="{{asset('uploads/subcategory/' .$subCategory->image)}}" alt="">
                     </div>
                     @endif
                  </div>
                           <div class="col-md-6">
										<div class="mb-3">
											<label for="email">Status</label>
                                 <select name="status" id="status" class="form-control">
                                    <option {{($subCategory->status == 1) ? 'selected' : ''}}
										  value="1"> Active </option>
                                    <option {{($subCategory->status == 0) ? 'selected' : ''}}
										  value="0"> Deactive </option>
                                 </select>
								 <p></p>
										</div>
									</div>									
								</div>
							</div>	
							<div class="col-md-6">
                     <div class="mb-3">
                        <label for="status">Show on Home Page</label>
                        <select name="showHome" id="showHome" class="form-control">
                           <option {{($subCategory->showHome == 'Yes') ? 'selected' : ''}} value="Yes">Yes</option>
                           <option {{($subCategory->showHome == 'No') ? 'selected' : ''}} value="No">No</option>
                        </select>
                     </div>
                  </div>						
						</div>
						<div class="pb-5 pt-3">
							<button type="submit" class="btn btn-primary">Update</button>
							<a href="{{route('sub-categories.index')}}" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
				    </form>	
					</div>
					<!-- /.card -->
				</section>
				<!-- /.content -->
@endsection
@section('customJs')

<script>

 $("#subCategoryForm").submit(function(event){
   	event.preventDefault();
   	var element = $("#subCategoryForm");
   	$.ajax({
   		url: '{{ route("sub-categories.update",$subCategory->id) }}',
   		type: 'put',
   		data: element.serializeArray(),
   		datatype: 'json',
   		success: function(response){
   
   			
   			// 
   
   			if (response["status"] == true){
   
   				window.location.href="{{route('sub-categories.index')}}";
   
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