
  @extends('front.layouts.front-userdashboard-layout')
@section('content')
<link rel="stylesheet" href="{{asset('assets')}}/plugins/sweetalert2/sweetalert2.min.css">
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/summernote/summernote-bs4.min.css">
  <link rel="stylesheet" href="{{asset('assets')}}/plugins/select2/css/select2.min.css">
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
    .img-preview {
        display: flex;
         
            margin: 10px;
        }
        .remove-icon {
            cursor: pointer;
            color: red;
            margin-left: 10px;
        }
</style>
<style>
        #preview {
            width: 200px;
            height: 200px;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }
        img {
            max-width: 100%;
            max-height: 100%;
        }
    </style>
	<div style="display:flex;justify-content: space-between;">
	<h5>Edit Property</h5>
	<a href="{{route('front.my-properties')}}" class="btn btn-primary">View Property</a>
	</div>

<hr>

<form class="form" id="add-property-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Name</label>
				<input type="text" name="name" class="form-control" placeholder="Property Name" value="{{$property['name'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Slug</label>
				<input type="text" name="slug" class="form-control" placeholder="Property Slug" value="{{$property['slug'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Price</label>
				<input type="text" name="price" class="form-control" placeholder="Property Price" value="{{$property['price'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Type</label>
				<select name="type" id="property-type" class="form-control">
                    <option value="" >Select Type</option>
                    <option value="rent" {{$property['type'] == 'rent' ? 'selected' : '' }}>Rent</option>
                    <option value="sale" {{$property['type'] == 'sale' ? 'selected' : '' }}>Sale</option>
                </select>
				<div class="error-msg"></div>
			</div>
            <div class="col error-parent">
				<label>Category</label>
				<select name="category_id" id="property-category" class="form-control">
                    <option value="">Select Category</option>
                    @if(count($categories))
                    @foreach($categories as $category)
                    <option value="{{$category['id']}}" {{$property['category_id'] == $category['id'] ? 'selected' : '' }}>{{$category['name']}}</option>
                    @endforeach
                    @endif
                    
                </select>
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Feature Image</label>
				<input type="file" name="feature_image" id="fileInput" class="form-control"  accept="image/*">
				<div id="preview"><img src="{{url('assets/images/property')}}/{{$property['feature_image']}}"></div>
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Select Location</label>
                <select name="region_id" id="select-region" class="form-control">
                    <option value="" data-id="">Select Location</option>
                    @if(count($regions))
                    @foreach($regions as $region)
                    <option value="{{$region['id']}}" data-id="{{$region['location']['id']}}" {{$property['region_id'] == $region['id'] ? 'selected' : '' }}>
                        ({{$region['location']['name'] ?? '' }}){{$region['name'] ?? ''}}
                    </option>
                    @endforeach
                    @endif
                </select>
				
				<div class="error-msg"></div>
			</div>
            <div class="col error-parent">
				<label>Select Developer</label>
                <select name="developer_id" id="developer" class="form-control">
                    <option value="">Select Developer</option>
                    @if(count($developers))
                    @foreach($developers as $dev)
                    <option value="{{$dev['id']}}" {{$property['developer_id'] == $dev['id'] ? 'selected' : '' }}>
                       {{$dev['name'] ?? ''}}
                    </option>
                    @endforeach
                    @endif
                </select>
				
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>

    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>Properties Description</label>
                <textarea name="description" id="description" class="form-control" rows="5">{{$property['description'] ?? '' }}</textarea>
                <div class="error-msg"></div>
			</div>
		</div>
	</div>

    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>Amenities</label>
                <select name="amenites[]" id="amenities" class="form-control" multiple>
                        @if(count($amenities))
                        @php
                            $pro_amenity = array_column($property['amenities'],'id');
                           
                        @endphp
                        @foreach($amenities as $amenity)
                        @php
                           $selected = '';
                        @endphp
                        @if(in_array($amenity['id'], $pro_amenity))
                        @php
                           $selected = 'selected';
                        @endphp
                        @endif
                        <option value="{{$amenity['id']}}" {{ $selected }}>{{$amenity['name']}}</option>
                        @endforeach
                        @endif
                </select>
                <div class="error-msg"></div>
			</div>
		</div>
	</div>
    
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>No of beds</label>
                    <input type="text" name="bed" class="form-control" placeholder="No of beds" value="{{$property['bed'] ?? '' }}" />
                <div class="error-msg"></div>
			</div>
            <div class="col error-parent">
                <label>No of Bath</label>
                    <input type="text" name="bath" class="form-control" placeholder="No of Bath" value="{{$property['bath'] ?? '' }}"/>
                <div class="error-msg"></div>
			</div>
            <div class="col error-parent">
                <label>No of Garage</label>
                    <input type="text" name="garage" class="form-control" placeholder="No of Garage" value="{{$property['garage'] ?? '' }}" />
                <div class="error-msg"></div>
			</div>
		</div>
	</div>

    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>Size(Sq Ft)</label>
                    <input type="text" name="size" class="form-control" placeholder="size" value="{{$property['size'] ?? '' }}" />
                <div class="error-msg"></div>
			</div>
           
            <div class="col error-parent">
                <label>Status</label>
                  <select name="status" id="status-daa" class="form-control">
                        <option value="">Select Status</option>
                        <option value="1" {{$property['status'] == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{$property['status'] == 0 ? 'selected' : '' }}>In Active</option>
                  </select>
                <div class="error-msg"></div>
			</div>
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>Payment Plan(20:50:30)</label>
                <input type="text" name="payment_plan" placeholder="20:50:30" class="form-control" value="{{$property['payment_plan'] ?? '' }}">
                <div class="error-msg"></div>
			</div>
            <div class="col error-parent">
                <label>Floor Plan</label>
                <input type="file" name="floor_plan" placeholder="Floor Plan" class="form-control">
                <div class="error-msg"></div>
			</div>
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>Image Gallery</label>
                <input type="file" name="image_gal[]" id="imageInput"  class="form-control" multiple>
                <div id="imagePreview" class=" mt-3">
                    @if(isset($property['galleries']) && count($property['galleries']))
                    @foreach($property['galleries'] as $gal)
                        <img src="{{url('assets/images/property')}}/{{$gal['image']}}" width="100" class="image-preview" />
                    @endforeach
                    @endif
                </div>
                <div class="error-msg"></div>
			</div>
		</div>
	</div>

    <div class="card">
        <div class="card-header">
          <h3>Frequently Asked Questions</h3>
        </div>
        <div class="card-body">
            <div id="faq-section">
            @if(!empty($property['faq']))
                @php
                $property['faq'] = json_decode($property['faq'], true);
                $i = 1;
                @endphp
              @foreach($property['faq'] as $faq)
             
            <div class="form-group">
                <div class="form-row">
                    <div class="col">
                    <div class="faq-item mb-2">
                        <input type="text" placeholder="Question" name="faq[question][]" class="faq-question form-control mb-2" value="{{$faq['question']}}" />

                        <textarea placeholder="Answer"  name="faq[answer][]" class="faq-answer form-control" rows="3">{{$faq['answer']}}</textarea>
                        
                    </div>
                    <div>
                   
                    @if($i > 1)
                    <div  style="display:flex">
                    <button  type="button"  class="btn btn-info add-faq" style="margin-right:10px">Add FAQ</button>
                    <button type="button"class="remove-faq btn btn-danger" >Remove</button>
                    </div>
                    @else
                    <button  type="button"  class="btn btn-info add-faq">Add FAQ</button>
                    @endif
                    </div>
                    
                    </div>
                </div>
            </div>
            @php
            $i++;
            @endphp
            @endforeach
            @else
            <div class="form-group">
                <div class="form-row">
                    <div class="col">
                    <div class="faq-item mb-2">
                        <input type="text" placeholder="Question" name="faq[question][]" class="faq-question form-control mb-2"  />

                        <textarea placeholder="Answer"  name="faq[answer][]" class="faq-answer form-control" rows="3"></textarea>
                        
                    </div>
                    <div>
                    <button  type="button"  class="btn btn-info add-faq">Add FAQ</button>
                    </div>
                    
                    </div>
                </div>
            </div>
            @endif
        
                
            </div>
        </div>
    </div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Title</label>
				<input type="text" name="meta_title" class="form-control" placeholder="Meta Title" value="{{$property['meta_title'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Keywords</label>
				<input type="text" name="meta_keywords" class="form-control" placeholder="Meta Keywords" value="{{$property['meta_keywords'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Description</label>
				<input type="text" name="meta_description" class="form-control" placeholder="Meta Description" value="{{$property['meta_description'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>



 



	<div class="form-group">
		<div class="form-row">
			<div class="col">
				<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-submit">
			</div>
		</div>
	</div>
    <input type="hidden" name="location_id"  id="id-location" value="{{$property['location_id']}}" />
    <input type="hidden" name="id"   value="{{$property['id']}}" />
</form>
@endSection();
@push('scripts')

<script src="{{asset('assets')}}/plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="{{asset('assets')}}/plugins/summernote/summernote-bs4.min.js"></script>
<script src="{{asset('assets')}}/plugins/select2/js/select2.min.js"></script>
   
   <script type="text/javascript">

    
$(document).ready(function() {
    $(document).on('input', '[name]', function(){
        $(this).closest('.error-parent').find('.error-msg').html('');
    });
    $(document).on('click', '.add-faq', function() {
        $('#faq-section').append(`
           <div class="form-group">
                <div class="form-row">
                    <div class="col">
                    <div class="faq-item mb-2">
                        <input type="text" placeholder="Question"  name="faq[question][]" class="faq-question form-control mb-2"  />

                        <textarea placeholder="Answer"  name="faq[answer][]" class="faq-answer form-control" rows="3"></textarea>
                        
                    </div>
                    <div  style="display:flex">
                    <button  type="button"  class="btn btn-info add-faq" style="margin-right:10px">Add FAQ</button>
                    <button type="button"class="remove-faq btn btn-danger" >Remove</button>
                    </div>
                    
                    </div>
                </div>
            </div>
        `);
    });

    $(document).on('click', '.remove-faq', function() {
        $(this).closest('.form-group').remove();
    });
});
   	$(function(){




$('#imageInput').on('change', function() {
    
    const files = this.files;
    for (let i = 0; i < files.length; i++) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#imagePreview').append(`<img src="${e.target.result}" width="100" class="image-preview">
             </div>
            `);
        }
        reader.readAsDataURL(files[i]);
    }
});

        $('#amenities').select2({
            placeholder: "Select Amenities",
            allowClear: true
        });
   		$('#description').summernote({
            height:300,
            
        })
        $(document).on('change', '#select-region', function(){
            let location_id = $(this).find('option:selected').data('id');
            console.log('test  ',location_id );
            $('#id-location').val(location_id);
            
           // alert('location_id' + location_id);
        });
   		$(document).on('submit', '#add-property-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
            formData.append('amenity', $('#amenities').val())
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('front.update_property')}}",
   				data: formData,
				cache: false,
				contentType: false,
				processData: false,
   				beforeSend:function(){
   					$('.btn-submit').prop('disabled', true);
   					$('.btn-submit').val('Please Wait...');
   				},
   				success:function(res){
   					//Swal.fire(res.msg);
   					if(res.status){
   						Swal.fire({
						  icon: "success",
						  title: "Success",
						  text: res.msg,
						 // footer: '<a href="#">Why do I have this issue?</a>'
						});
   						// $('#add-property-form')[0].reset();
						// $('#preview').html('Image Preview')
   					}else{
   						Swal.fire({
						  icon: "error",
						  title: "Oops...",
						  text: res.msg,
						 // footer: '<a href="#">Why do I have this issue?</a>'
						});
   						if(res.errors){
   							$.each(res.errors, function(name, error){
								console.log(name, error);
								_this.find(`[name="${name}"]`)
								.closest('.error-parent')
								.find('.error-msg').html(error[0]);
							});
   						}
   					}
   				},
   				complete:function(){
   					$('.btn-submit').prop('disabled', false);
   					$('.btn-submit').val('Submit');
   				}
   			});	
   		});

		   $('#fileInput').on('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview').html('<img src="' + e.target.result + '" alt="Image Preview">');
                }
                reader.readAsDataURL(file);
            } else {
                $('#preview').html('Image Preview');
            }
        });
   	});

   </script>
@endpush