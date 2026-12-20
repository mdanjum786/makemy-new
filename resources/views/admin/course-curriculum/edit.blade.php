@extends('admin.layouts.master-layouts')
@section('title', 'Edit Course Curriculum')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Edit Course Curriculum</h5>
            </div>
            <div class="card-body">
                <form action="{{route('admin.course-curriculum.update', $courseCurriculum->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="course_id">Course <span class="text-danger">*</span></label>
                                <select name="course_id" id="course_id" class="form-control @error('course_id') is-invalid @enderror" required>
                                    <option value="">Select Course</option>
                                    @foreach($courses as $course)
                                        <option value="{{$course->id}}" {{$courseCurriculum->course_id == $course->id ? 'selected' : ''}}>{{$course->name}}</option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <span class="error-msg">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sort_order">Sort Order</label>
                                <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{old('sort_order', $courseCurriculum->sort_order)}}" min="0">
                                @error('sort_order')
                                    <span class="error-msg">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{old('title', $courseCurriculum->title)}}" required>
                        @error('title')
                            <span class="error-msg">{{$message}}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{old('description', $courseCurriculum->description)}}</textarea>
                        @error('description')
                            <span class="error-msg">{{$message}}</span>
                        @enderror
                    </div>
                    
                    <!-- Additional Fields Section -->
                    <div class="form-group">
                        <label>Additional Fields</label>
                        <div id="additional-fields">
                            @if($courseCurriculum->additional_data)
                                @foreach($courseCurriculum->additional_data as $key => $value)
                                    <div class="row additional-field-row mt-2">
                                        <div class="col-md-4">
                                            <input type="text" name="additional_field_keys[]" class="form-control" placeholder="Field Name" value="{{$key}}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="additional_field_values[]" class="form-control" placeholder="Field Value" value="{{$value}}">
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-danger remove-field">Remove</button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row additional-field-row">
                                    <div class="col-md-4">
                                        <input type="text" name="additional_field_keys[]" class="form-control" placeholder="Field Name (e.g., Duration, Level)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="additional_field_values[]" class="form-control" placeholder="Field Value">
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-danger remove-field">Remove</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-success mt-2" id="add-field">Add More Fields</button>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{old('is_active', $courseCurriculum->is_active) ? 'checked' : ''}}>
                            <label for="is_active" class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Update Curriculum</button>
                        <a href="{{route('admin.course-curriculum.index', ['course_id' => $courseCurriculum->course_id])}}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endSection();

@push('custom-scripts')
   
   <script type="text/javascript">
   	$(function(){
      
      // Add more fields functionality
      $('#add-field').on('click', function() {
          var fieldHtml = `
              <div class="row additional-field-row mt-2">
                  <div class="col-md-4">
                      <input type="text" name="additional_field_keys[]" class="form-control" placeholder="Field Name (e.g., Duration, Level)">
                  </div>
                  <div class="col-md-4">
                      <input type="text" name="additional_field_values[]" class="form-control" placeholder="Field Value">
                  </div>
                  <div class="col-md-4">
                      <button type="button" class="btn btn-danger remove-field">Remove</button>
                  </div>
              </div>
          `;
          $('#additional-fields').append(fieldHtml);
      });
      
      // Remove field functionality
      $(document).on('click', '.remove-field', function() {
          $(this).closest('.additional-field-row').remove();
      });
      
      // Process additional fields before form submission
      $('form').on('submit', function() {
          var additionalData = {};
          $('.additional-field-row').each(function() {
              var key = $(this).find('input[name="additional_field_keys[]"]').val();
              var value = $(this).find('input[name="additional_field_values[]"]').val();
              if (key && value) {
                  additionalData[key] = value;
              }
          });
          
          // Add hidden inputs for additional data
          $('input[name^="additional_field"]').remove();
          for (var key in additionalData) {
              $('<input>').attr({
                  type: 'hidden',
                  name: 'additional_fields[' + key + ']',
                  value: additionalData[key]
              }).appendTo('form');
          }
      });

   	});

   </script>
@endpush
