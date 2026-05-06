@extends('admin.layouts.app')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
   <div class="container-fluid my-2">
      <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Create Blog</h1>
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
      <form action="" method="post" id="blogForm" name="blogForm">
         <div class="card">
            <div class="card-body">
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Name" required>	
                        <p></p>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="slug">Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" required>	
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
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                           <option value="1">Active</option>
                           <option value="0">Deactive</option>
                        </select>
                     </div>
                     
                  </div>
                  <div class="col-md-6">
                  <div class="mb-3">
                        <label for="name">Blog Short heading</label>
                        <input type="text" name="heading" id="heading" class="form-control" placeholder="Name">	
                        <p></p>
                     </div>
                  </div>
                  <div class="col-md-6">
                  <div class="mb-3">
                        <label for="name">Banner Image</label>
                        <input type="file" name="banner_image" id="banner_image" class="form-control" placeholder="Name">	
                        <p></p>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="mt-3">
                        <label for="name">Short Description</label>
                        <textarea name="short_description" id="short_description" cols="30" rows="10" class="summernote" placeholder="Short Description"></textarea>
                        <p></p>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mt-3">
                        <label for="name">Long Description</label>
                        <textarea name="long_description" id="long_description" cols="30" rows="10" class="summernote" placeholder="Long Description"></textarea>
                        <p></p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="pb-5 pt-3">
            <button type="submit" class="btn btn-primary">Create</button>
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
   $("#blogForm").submit(function(event){
   	event.preventDefault();
   	var element = $(this);
   	$.ajax({
   		url: '{{route('blogs.store')}}',
   		type: 'post',
   		data: element.serializeArray(),
   		datatype: 'json',
   		success: function(response){
   
   			
   			// 
   
   			if (response["status"] == true){
   
   				window.location.href="{{route('categories.index')}}";
   
   				$("#name").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
   
   				$("#slug").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
   
   
   			}else{
   
   
   				var errrors = response['errors'];
   			if (errors['name']){
   
   				$("#name").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['name']);
   
   			}else{
   				$("#name").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
   			}
   			if (errors['slug']){
   
                    $("#slug").addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['slug']);
   
                  }else{
   				$("#slug").removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html("");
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