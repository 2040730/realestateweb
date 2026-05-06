@extends('admin.layouts.app')
@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/css/multi-select-tag.css">
@endsection
@section('content')
<style>
	.dropzone{
	border:2px dashed rgb(0, 135, 247) !important;
	}
</style>
<!-- Content Header (Page header) -->
<section class="content-header">
	<div class="container-fluid my-2">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Add Product Details </h1>
			</div>
			<div class="col-sm-6 text-right">
				<a href="{{route('products.index')}}" class="btn btn-primary">Back</a>
			</div>
		</div>
	</div>
	<!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
	<form action="" method="post" name="productForm" id="productForm">
		<!-- Default box -->
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-8">
					<div class="card mb-3">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12">
									<div class="mb-3">
										<label for="title">Product Title</label>
										<input type="text" name="title" id="title" class="form-control" placeholder="Title">
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="title">Slug</label>
										<input type="text" name="slug" id="slug" class="form-control" placeholder="slug">	
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="description">Product Description</label>
										<textarea name="description" id="description" cols="30" rows="10" class="summernote" placeholder="Description"></textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Product Images</h2>
							<div id="image" class="dropzone dz-clickable">
								<div class="dz-message needsclick">    
									<br>Drop files here or click to upload.<br><br>                                            
								</div>
							</div>
						</div>
					</div>
					<div class="row" id="product-gallery">
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Pricing</h2>
							<div class="row">
								<div class="col-md-12">
									<div class="mb-3">
										<label for="price">Price</label>
										<input type="text" name="price" id="price" class="form-control" placeholder="Price">	
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="compare_price">Compare at Price</label>
										<input type="text" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price">
										<p class="text-muted mt-3">
											To show a reduced price, move the product’s original price into Compare at price. Enter a lower value into Price.
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Features</h2>
							<div class="row">
								<div class="col-md-6">
									<div class="mb-3">
										<label for="sku">Project Type
										</label>
										<input type="text" name="sku" id="sku" class="form-control" placeholder="Project Type">	
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label for="barcode">Configurations
										</label>
										<input type="text" name="barcode" id="barcode" class="form-control" placeholder="Barcode">	
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="">Related Product</label>
										<select multiple class="related-product w-100"  name="related_products[]" id="related_products">
										</select>
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<div class="custom-control custom-checkbox">
											<input type="hidden" name="track_qty" value="No">
											<input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" value="Yes" checked>
											<label for="track_qty" class="custom-control-label">Track Quantity</label>
											<p class="error"></p>
										</div>
									</div>
									<div class="mb-3">
										<input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Qty">	
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-12">
						<div class="mb-3">
							<label for="description">Extra Product Details</label>
							<textarea name="material" id="material" cols="30" rows="10" class="summernote" placeholder="Description"></textarea>
						</div>
					</div>
					<div class="col-md-12">
						<div class="mb-3">
							<label for="description">Disclaimer</label>
							<textarea name="disclaimer" id="disclaimer" cols="30" rows="10" class="summernote" placeholder="Property Disclaimer"></textarea>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Product status</h2>
							<div class="mb-3">
								<select name="status" id="status" class="form-control">
									<option value="1">Active</option>
									<option value="0">Block</option>
								</select>
							</div>
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<h2 class="h4  mb-3">Product category</h2>
							<div class="mb-3">
								<label for="category">Category</label>
								<select name="category" id="category" class="form-control">
									<option value="">Select A Category</option>
									@if($categories->isNotEmpty())
									@foreach($categories as $category )
									<option value="{{ $category->id }}">{{ $category->name }}</option>
									@endforeach   
									@endif
								</select>
								<p class="error"></p>
							</div>
							<div class="mb-3">
								<label for="category">Sub category</label>
								<select name="sub_category" id="sub_category" class="form-control">
									<option value="">Select A Sub Category</option>
								</select>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Developer</h2>
							<div class="mb-3">
								<select name="brand" id="brand" multiple="true" class="multipleChosen2 form-control">
									<!-- <option value="">Select A Brand</option> -->
									@if($brands->isNotEmpty())
									@foreach($brands as $brand )
									<option value="{{ $brand->id }}">{{ $brand->name }}</option>
									@endforeach   
									@endif
								</select>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Location</h2>
							<div class="mb-3">
								<select name="stone" id="stone" multiple="true" class="multipleSelect2 form-control">
									<!-- <option value="">Select A Brand</option> -->
									@if($stones->isNotEmpty())
									@foreach($stones as $stone )
									<option value="{{ $stone->id }}">{{ $stone->name }}</option>
									@endforeach   
									@endif
								</select>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Best Seller</h2>
							<div class="mb-3">
								<select name="is_featured" id="is_featured" class="form-control">
									<option value="No">No</option>
									<option value="Yes">Yes</option>
								</select>
								<p class="error"></p>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Show on Home page</h2>
							<div class="mb-3">
								<select name="showHome" id="showHome" class="form-control">
									<option value="1">Yes</option>
									<option value="0">No</option>
								</select>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Project Area
							</h2>
							<div class="mb-3">
								<input type="text" name="color" id="color" class="form-control" placeholder="Project Area">
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Location
							</h2>
							<div class="mb-3">
								<input type="text" name="location" id="location" class="form-control" placeholder="Property Location">
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Developer
							</h2>
							<div class="mb-3">
								<input type="text" name="developer" id="developer" class="form-control" placeholder="Property Developer">
							</div>
						</div>
					</div>
					<!-- 
						<div class="card mb-3">
						    <div class="card-body">	
						        <h2 class="h4 mb-3">Product Material</h2>
						        <div class="mb-3">
						        <input type="text" name="material" id="material" class="form-control" placeholder="Product Material">
						
						        </div>
						    </div>
						</div> -->
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Starting Price
							</h2>
							<div class="mb-3">
								<input type="text" name="offer" id="offer" class="form-control" placeholder="Starting Price">
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Project Status
							</h2>
							<div class="mb-3">
								<input type="text" name="occasion" id="occasion" class="form-control" placeholder="Project Status
">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="pb-5 pt-3">
				<button type="submit" class="btn btn-primary">Save Product Details</button>
				<a href="{{route('products.index')}}" class="btn btn-outline-dark ml-3">Cancel</a>
			</div>
	</form>
	</div>
	<!-- /.card -->
</section>
@endsection
@section('customJs')
<script>
	$("#productForm").submit(function(event){
		  	event.preventDefault();
	
	        var formArray = $(this).serializeArray();
		  	$.ajax({
		  		url: '{{route("products.store")}}',
		  		type: 'post',
		  		data: formArray,
		  		datatype: 'json',
	            success:function(response){
	
	                if(response['status'] == true){
	                    
	                    $(".error").removeClass('invalid-feedback').html('');
	                    $("input[type='text'], select, input[type='number']").removeClass('is-invalid');
	
	
	                    window.location.href="{{route('products.index')}}";
	                }
	                else{
	                    var errors = response['errors'];
	                    $(".error").removeClass('invalid-feedback').html('');
	                    $("input[type='text'], select, input[type='number']").removeClass('is-invalid');
	
	                    $.each(errors, function(key,value){
	                        $(`#${key}`).addClass('is-invalid')
	                        .siblings('p')
	                        .addClass('invalid-feedback')
	                        .html(value);
	                    });
	                }
	
	            },
	            error: function(){
	                console.log("Something went wrong");
	            }
	        });
	});
	
	
	$("#category").change(function(){
	    var category_id = $(this).val();
	    $.ajax({
		  		url: '{{route("products-subcategories.index")}}',
		  		type: 'get',
		  		data: {category_id:category_id},
		  		datatype: 'json',
	            success: function(response){
	                // console.log(response);
	                $("#sub_category").find("option").not(":first").remove();
	                $.each(response["subCategories"],function(key,item){
	                    $("#sub_category").append(`<option value= '${item.id}'> ${item.name} </option>`);
	                    
	                });
	            },
	            error: function(){
	                console.log("Something went wrong");
	            }
	            
	        });
	   });
	
	
	   $('.related-product').select2({
			ajax: {
				url: '{{ route("products.getProducts") }}',
				dataType: 'json',
				tags: true,
				multiple: true,
				minimumInputLength: 3,
				processResults: function (data) {
					return {
						results: data.tags
					};
				}
			}
		});
	
	
	// for auto slug
	
	$("#title").change(function(){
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
	      url:  "{{ route('temp-images.create') }}",
	      maxFiles: 10,
	      paramName: 'image',
	      addRemoveLinks: true,
	      acceptedFiles: "image/jpeg,image/png,image/gif,image/webp",
	      headers: {
	          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	      }, success: function(file, response){
	        // $("#image_id").val(response.image_id);
	        //   console.log(response);
	
	
	      var html = `<div class="col-md-3" id="image-row-${response.image_id}">
	        <div class="card">
	        <input type="hidden" name="image_array[]" value="${response.image_id}">
	          <img width="200" height="200" src="${response.ImagePath1}" class="card-img-top" alt="">
	          <div class="card-body">
	                <a href="javascript:void(0)" onclick="deleteImage(${response.image_id})" class="btn btn-danger">Delete</a>
	          </div>
	          </div>
	        </div>`;
	        $("#product-gallery").append(html);
	      },
	      complete:function(file){
	        this.removeFile(file);
	      }
	   });
	
	   function deleteImage(id) {
	    $("#image-row-"+id).remove();
	   }
 $(document).ready(function(){
  //Chosen
  $(".multipleChosen2").select2({
      placeholder_text_multiple: "What's your rating" //placeholder
	});
  //Select2
  $(".multipleSelect2").select2({
		placeholder: "What's your rating" //placeholder
	});
});
</script>
<script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag@3.0.1/dist/js/multi-select-tag.js"></script>
<script>
	// new MultiSelectTag('brand');
</script>
@endsection