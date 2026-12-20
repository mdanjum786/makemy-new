
@extends('admin.layouts.master-layouts')
@section('title', 'Edit Course')

@section('content')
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
	<h5>Edit Course</h5>
	<a href="{{route('admin.course.list')}}" class="btn btn-primary">View Course</a>
	</div>

<hr>

<form class="form" id="add-property-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Name</label>
				<input type="text" name="name" class="form-control" placeholder="Property Name" value="{{$course['name'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Slug</label>
				<input type="text" name="slug" class="form-control" placeholder="Course Slug" value="{{$course['slug'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>

        <div class="form-group">
        <div class="form-row">
            <div class="col error-parent">
                <label>Feature</label>
               <select name="feature" class="form-control">
                   <option value="1" {{$course['feature'] == 1 ? 'selected' : '' }}>Yes</option>
                   <option value="0" {{$course['feature'] == 0 ? 'selected' : '' }}>No</option>
               </select>
            </div>
            <div class="col error-parent">
                <label>Tranding</label>
                  <select name="trending" class="form-control">
                   <option value="1" {{$course['trending'] == 1 ? 'selected' : '' }}>Yes</option>
                   <option value="0" {{$course['trending'] == 0 ? 'selected' : '' }}>No</option>
               </select>
                <div class="error-msg"></div>
            </div>
            
        </div>
    </div>
    <div class="form-group">
		<div class="form-row">
			
            <div class="col error-parent">
				<label>Category</label>
				<select name="category_id" id="property-category" class="form-control">
                    <option value="">Select Category</option>
                    @if(count($categories))
                    @foreach($categories as $category)
                    <option value="{{$category['id']}}" {{$course['category_id'] == $category['id'] ? 'selected' : '' }}>{{$category['name']}}</option>
                    @endforeach
                    @endif
                    
                </select>
				<div class="error-msg"></div>
			</div>
            <div class="col error-parent">
                <label>Instructor</label>
                <select name="instructor_id" class="form-control">
                    <option value="">Select Instructor</option>
                    @isset($instructors)
                    @foreach($instructors as $instructor)
                    <option value="{{$instructor['id']}}" {{$course['instructor_id'] == $instructor['id'] ? 'selected' : ''}}>{{$instructor['name']}}</option>
                    @endforeach
                    @endisset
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
				<div id="preview"><img src="{{url('assets/images/course')}}/{{$course['feature_image']}}"></div>
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
	

  <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Price</label>
				<input type="text" name="price" class="form-control" placeholder=" Price" value="{{$course['price'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			<div class="col error-parent">
				<label>Offer Price</label>
				<input type="text" name="offer_price" class="form-control" placeholder=" Offer Price" value="{{$course['offer_price'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Lession</label>
				<input type="text" name="lessions" class="form-control" placeholder=" No of lession" value="{{$course['lessions']}}">
				<div class="error-msg"></div>
			</div>
			<div class="col error-parent">
				<label>No Enroll Studenst</label>
				<input type="text" name="enroll_students" class="form-control" placeholder=" No of enroll student" value="{{$course['enroll_students'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>


    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
                <label>Course Description</label>
                <textarea name="description" id="description" class="form-control" rows="5">{{$course['description'] ?? '' }}</textarea>
                <div class="error-msg"></div>
			</div>
		</div>
	</div>
<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label> Status </label> 
				<select class="form-control" name="status">
					<option value="">Select Status</option>
					<option value="1" {{$course['status'] == 1 ? 'selected' : '' }}>Active</option>
					<option value="0" {{$course['status'] == 0 ? 'selected' :  '' }}>In Active</option>
				</select>
				<div class="error-msg"></div>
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
				<input type="text" name="meta_keywords" class="form-control" placeholder="Meta Keywords" value="{{$course['meta_keywords'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
    <div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Meta Description</label>
				<input type="text" name="meta_description" class="form-control" placeholder="Meta Description" value="{{$course['meta_description'] ?? '' }}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>



 



<!-- Course Curriculum Management Section -->
<div class="card mt-4">
    <div class="card-header">
        <h5>Course Curriculum Management</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-12">
                <button type="button" class="btn btn-success" id="add-curriculum-btn">
                    <i class="fas fa-plus"></i> Add Curriculum Item
                </button>
            </div>
        </div>
        
        <div id="curriculum-list">
            @if(isset($course['curriculums']) && count($course['curriculums']) > 0)
                @foreach($course['curriculums'] as $index => $curriculum)
                    <div class="curriculum-item card mb-3" data-id="{{$curriculum['id'] ?? ''}}">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-0">Curriculum Item #{{$index + 1}}</h6>
                                </div>
                                <div class="col-md-4 text-right">
                                    <button type="button" class="btn btn-sm btn-danger remove-curriculum">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Title <span class="text-danger">*</span></label>
                                        <input type="text" name="curriculum_title[]" class="form-control" 
                                               value="{{$curriculum['title'] ?? ''}}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sort Order</label>
                                        <input type="number" name="curriculum_sort_order[]" class="form-control" 
                                               value="{{$curriculum['sort_order'] ?? $index + 1}}" min="0">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="curriculum_description[]" class="form-control" rows="3">{{$curriculum['description'] ?? ''}}</textarea>
                            </div>
                            
                            <!-- Additional Fields -->
                            <div class="form-group">
                                <label>Additional Fields</label>
                                <div class="additional-fields-container">
                                    @if(isset($curriculum['additional_data']) && is_array($curriculum['additional_data']))
                                        @foreach($curriculum['additional_data'] as $key => $value)
                                            <div class="row additional-field-row mb-2">
                                                <div class="col-md-4">
                                                    <input type="text" name="curriculum_additional_key[]" class="form-control" 
                                                           placeholder="Field Name" value="{{$key}}">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" name="curriculum_additional_value[]" class="form-control" 
                                                           placeholder="Field Value" value="{{$value}}">
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="button" class="btn btn-sm btn-danger remove-additional-field">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-info add-additional-field">
                                    <i class="fas fa-plus"></i> Add Field
                                </button>
                            </div>
                            
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" name="curriculum_is_active[]" class="form-check-input" 
                                           value="1" {{($curriculum['is_active'] ?? true) ? 'checked' : ''}}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                            
                            <input type="hidden" name="curriculum_id[]" value="{{$curriculum['id'] ?? ''}}">
                        </div>
                    </div>
                @endforeach
            @endif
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
    
    <input type="hidden" name="id"   value="{{$course['id']}}" />
</form>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">

    
$(document).ready(function() {
    $(document).on('input', '[name]', function(){
        $(this).closest('.error-parent').find('.error-msg').html('');
    });
    
});
   	$(function(){




   		$('#description').summernote({
            height:300,
            
        })
        
   		$(document).on('submit', '#add-property-form', function(e){
   			e.preventDefault();
   			var formData = new FormData(this);
            formData.append('amenity', $('#amenities').val())
			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.course.update')}}",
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

        // Curriculum Management JavaScript
        let curriculumIndex = {{isset($course['curriculums']) ? count($course['curriculums']) : 0}};
        
        // Add new curriculum item
        $('#add-curriculum-btn').on('click', function() {
            curriculumIndex++;
            const curriculumHtml = `
                <div class="curriculum-item card mb-3" data-id="">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="mb-0">Curriculum Item #${curriculumIndex}</h6>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-sm btn-danger remove-curriculum">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Title <span class="text-danger">*</span></label>
                                    <input type="text" name="curriculum_title[]" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sort Order</label>
                                    <input type="number" name="curriculum_sort_order[]" class="form-control" 
                                           value="${curriculumIndex}" min="0">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="curriculum_description[]" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <!-- Additional Fields -->
                        <div class="form-group">
                            <label>Additional Fields</label>
                            <div class="additional-fields-container">
                            </div>
                            <button type="button" class="btn btn-sm btn-info add-additional-field">
                                <i class="fas fa-plus"></i> Add Field
                            </button>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" name="curriculum_is_active[]" class="form-check-input" value="1" checked>
                                <label class="form-check-label">Active</label>
                            </div>
                        </div>
                        
                        <input type="hidden" name="curriculum_id[]" value="">
                    </div>
                </div>
            `;
            $('#curriculum-list').append(curriculumHtml);
        });
        
        // Remove curriculum item
        $(document).on('click', '.remove-curriculum', function() {
            $(this).closest('.curriculum-item').remove();
            updateCurriculumNumbers();
        });
        
        // Add additional field
        $(document).on('click', '.add-additional-field', function() {
            const fieldHtml = `
                <div class="row additional-field-row mb-2">
                    <div class="col-md-4">
                        <input type="text" name="curriculum_additional_key[]" class="form-control" placeholder="Field Name">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="curriculum_additional_value[]" class="form-control" placeholder="Field Value">
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-sm btn-danger remove-additional-field">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            $(this).siblings('.additional-fields-container').append(fieldHtml);
        });
        
        // Remove additional field
        $(document).on('click', '.remove-additional-field', function() {
            $(this).closest('.additional-field-row').remove();
        });
        
        // Update curriculum numbers
        function updateCurriculumNumbers() {
            $('.curriculum-item').each(function(index) {
                $(this).find('h6').text(`Curriculum Item #${index + 1}`);
            });
        }
        
        // Handle curriculum data before form submission
        $('#add-property-form').on('submit', function() {
            // Process curriculum data
            const curriculumData = [];
            $('.curriculum-item').each(function() {
                const item = $(this);
                const additionalData = {};
                
                // Collect additional fields
                item.find('.additional-field-row').each(function() {
                    const key = $(this).find('input[name="curriculum_additional_key[]"]').val();
                    const value = $(this).find('input[name="curriculum_additional_value[]"]').val();
                    if (key && value) {
                        additionalData[key] = value;
                    }
                });
                
                curriculumData.push({
                    id: item.find('input[name="curriculum_id[]"]').val(),
                    title: item.find('input[name="curriculum_title[]"]').val(),
                    description: item.find('textarea[name="curriculum_description[]"]').val(),
                    sort_order: item.find('input[name="curriculum_sort_order[]"]').val(),
                    is_active: item.find('input[name="curriculum_is_active[]"]').is(':checked'),
                    additional_data: additionalData
                });
            });
            
            // Add curriculum data to form
            $('<input>').attr({
                type: 'hidden',
                name: 'curriculum_data',
                value: JSON.stringify(curriculumData)
            }).appendTo(this);
        });
   	});

   </script>
@endpush