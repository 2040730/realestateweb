@extends('admin.layouts.app')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css">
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
				<h1>Update Product Details </h1>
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
										<input type="text" value="{{$product->title}}" name="title" id="title" class="form-control" placeholder="Title">
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="title">Slug</label>
										<input type="text" value="{{$product->slug}}" name="slug" id="slug" class="form-control" placeholder="slug">	
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="description">Product Description</label>
										<textarea name="description" id="description" cols="30" rows="10" class="summernote" placeholder="Description">{{$product->description}}</textarea>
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

                     @if($productImages->isNotEmpty())
                     @foreach($productImages as $image)


                     <div class="col-md-3" id="image-row-{{$image->id}}">
                      <div class="card">
                        <input type="hidden" name="image_array[]" value="{{$image->id}}">
                        <img width="200" height="200" src="{{asset('uploads/products/' .$image->image)}}" class="card-img-top" alt="">
                        <div class="card-body">
                                <a href="javascript:void(0)" onclick="deleteImage({{$image->id}})" class="btn btn-danger">Delete</a>
                        </div>
                     </div>
	                 </div>


                     @endforeach
                     @endif


					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Pricing</h2>
							<div class="row">
								<div class="col-md-12">
									<div class="mb-3">
										<label for="price">Price</label>
										<input type="text" value="{{$product->price}}" name="price" id="price" class="form-control" placeholder="Price">	
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="compare_price">Compare at Price</label>
										<input type="text" value="{{$product->compare_price}}" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price">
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
										<label for="sku">Project Type</label>
										<input type="text" value="{{$product->sku}}" name="sku" id="sku" class="form-control" placeholder="Project Type">	
										<p class="error"></p>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label for="barcode">Configuration</label>
										<input type="text" value="{{$product->barcode}}" name="barcode" id="barcode" class="form-control" placeholder="Barcode">	
									</div>
								</div>
								<div class="col-md-12">
										<div class="mb-3">
											<label for="">Related Product</label>
											<select multiple class="related-product w-100"  name="related_products[]" id="related_products">

											@if(!empty($relatedProducts))

											@foreach($relatedProducts as $relProduct)
											<option selected value="{{$relProduct->id}}">{{$relProduct->title}}</option>
											@endforeach
											@endif
											</select>
											<p class="error"></p>
										</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<div class="custom-control custom-checkbox">
											<input type="hidden" name="track_qty" value="No">
											<input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" value="Yes" {{($product->track_qty == 'Yes') ? 'checked' : '' }}>
											<label for="track_qty" class="custom-control-label">Track Quantity</label>
											<p class="error"></p>
										</div>
									</div>
									<div class="mb-3">
										<input type="number" value="{{$product->qty}}" min="0" name="qty" id="qty" class="form-control" placeholder="Qty">	
									</div>
								</div>
								<div class="col-md-12">
									<div class="mb-3">
										<label for="description">Extra Product Description</label>
										<textarea name="material" id="material" cols="30" rows="10" class="summernote" placeholder="Description">{{$product->material}}</textarea>
									</div>
								</div>
								<div class="col-md-12">
						<div class="mb-3">
							<label for="description">Disclaimer</label>
							<textarea name="disclaimer" id="disclaimer" cols="30" rows="10" class="summernote" placeholder="Property Disclaimer">{{$product->disclaimer}}</textarea>
						</div>
					</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Product status</h2>
							<div class="mb-3">
								<select name="status" id="status" class="form-control">
								<option {{($product->status == 1) ? 'selected' : ''}} value="1">Active</option>
								<option {{($product->status == 0) ? 'selected' : ''}} value="0">Block</option>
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
									<option {{($product->category_id == $category->id) ? 'selected' : ''}} value="{{ $category->id }}">{{ $category->name }}</option>
									@endforeach   
									@endif
								</select>
								<p class="error"></p>
							</div>
							<div class="mb-3">
								<label for="category">Sub category</label>
								<select name="sub_category" id="sub_category" class="form-control">
									<option value="">Select A Sub Category</option>
									@if($subCategories->isNotEmpty())
									@foreach($subCategories as $subCategory )
									<option {{($product->sub_category_id == $subCategory->id) ? 'selected' : ''}} value="{{ $subCategory->id }}">{{ $subCategory->name }}</option>
									@endforeach   
									@endif
								</select>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Product Brand</h2>
							<div class="mb-3">
								<select name="brand" id="brand" multiple="true" class="form-control multipleChosen2">
									<option value="">Select A Brand</option>
									@if($brands->isNotEmpty())
									@foreach($brands as $brand )
									<option {{($product->brand_id == $brand->id) ? 'selected' : ''}} value="{{ $brand->id }}">{{ $brand->name }}</option>
									@endforeach   
									@endif
								</select>
							</div>
						</div>
						<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Product Gemstones</h2>
							<div class="mb-3">
								<select name="stone" id="stone" class="multipleSelect2 form-control" multiple="true">
									<!-- <option value="">Select A Brand</option> -->
									@if($stones->isNotEmpty())
									@foreach($stones as $stone )
									<option {{($product->stone_id == $stone->id) ? 'selected' : ''}} value="{{ $stone->id }}">{{ $stone->name }}</option>
									@endforeach   
									@endif
								</select>
							</div>
						</div>
					</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Best Seller</h2>
							<div class="mb-3">
								<select name="is_featured" id="is_featured" class="form-control">
								<option {{($product->is_featured == 'No') ? 'selected' : ''}} value="No"> No </option>
								<option {{($product->is_featured == 'Yes') ? 'selected' : ''}} value="Yes"> Yes </option>                                                
								</select>
								<p class="error"></p>
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Show on Homepage</h2>
							<div class="mb-3">
                        <select name="showHome" id="showHome" class="form-control">
						   <option {{($product->showHome == 'Yes') ? 'selected' : ''}} value="Yes">Yes</option>
                           <option {{($product->showHome == 'No') ? 'selected' : ''}} value="No">No</option>
                        </select>
								<p class="error"></p>
							</div>
						</div>
					</div>
					
					
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Project Area</h2>
							<div class="mb-3">
								<input type="text" value="{{$product->color}}" name="color" id="color" class="form-control" placeholder="Project Area">
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Location
							</h2>
							<div class="mb-3">
								<input type="text" value="{{$product->location}}" name="location" id="location" class="form-control" placeholder="Property Location">
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Property Developer
							</h2>
							<div class="mb-3">
								<input type="text" value="{{$product->developer}}" name="developer" id="developer" class="form-control" placeholder="Property Developer">
							</div>
						</div>
					</div>
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Starting Price</h2>
							<div class="mb-3">
								<input type="text" value="{{$product->offer}}" name="offer"  id="offer" class="form-control" placeholder="Starting Price">
							</div>
						</div>
					</div>
					<!--                                 
						<div class="card mb-3">
						    <div class="card-body">	
						        <h2 class="h4 mb-3">Product Material</h2>
						        <div class="mb-3">
						        <input type="text" value="{{$product->material}}" name="material"  id="material" class="form-control" placeholder="Product Material">
						
						        </div>
						    </div>
						</div> -->
					<div class="card mb-3">
						<div class="card-body">
							<h2 class="h4 mb-3">Project Status</h2>
							<div class="mb-3">
								<input type="text" value="{{$product->occasion}}" name="occasion" id="occasion" class="form-control" placeholder="Project Type">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="pb-5 pt-3">
				<button type="submit" class="btn btn-primary">Update Product Details</button>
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
		  		url: '{{route("products.update", $product->id)}}',
		  		type: 'put',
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
	      url:  "{{ route('product-images.update') }}",
	      maxFiles: 1,
	      paramName: 'image',
		  params: {'product_id': '{{$product->id}}'},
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
		   if(confirm("Are you sure you want to delete image? ")){
			  $.ajax({
				url: '{{route("product-images.destroy" )}}',
				type: 'delete',
				data: {id:id},
				success: function(response){
					if(response.status == true){
						alert(response.message);
					}else{
						alert(response.message);
					}
				}
			
		      });

	        }
		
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
@endsection