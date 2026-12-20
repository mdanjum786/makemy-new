
@extends('admin.layouts.master-layouts')
@section('title', 'Add Event')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>
<h3>Add Event</h3>
<hr>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-datetime-picker@2.5.11/jquery.datetimepicker.min.css">
<form class="form" id="edit-event-form">
	@csrf
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Event Title</label>
				<input type="text" name="event_name" class="form-control" placeholder="Event Title" value="{{$event['event_name']}}">
				<div class="error-msg"></div>
			</div>
			
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Start Date</label>
				<input type="text" name="start_date" id="start_date" class="form-control" value="{{date('Y/m/d H:i',$event['start_date'])}}" placeholder="Start Date">
				<div class="error-msg"></div>
			</div>
			<div class="col error-parent">
				<label>End Date</label>
				<input type="text" name="end_date" id="end_date" class="form-control" placeholder="End Date" value="{{date('Y/m/d H:i',$event['end_date'])}}">
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Venue</label>
				<textarea placeholder="Vanue" name="venue" rows="3" class="form-control">{{$event['venue'] ?? ''}}</textarea>
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label>Short Description</label>
				<textarea placeholder="Short Description" name="short_description" rows="3" class="form-control">{{$event['short_description']}}</textarea>
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label> Description</label>
				<textarea placeholder=" Description" name="description" rows="7" class="form-control">{{$event['description']}}</textarea>
				<div class="error-msg"></div>
			</div>
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col">
				<label> highlight(seperate with comma) </label>
				<input placeholder=" highlight " name="key_points"  class="form-control" placeholder="highlight" value="{{$event['key_points']}}">
			</div>
		</div>
	</div>
	<div class="form-group">
		<div class="form-row">
			<div class="col error-parent">
				<label> Status </label> 
				<select class="form-control" name="status">
					<option value="">Select Status</option>
					<option value="1" {{$event['status'] == 1 ? 'selected' : ''}}>Active</option>
					<option value="0"  {{$event['status'] == 0 ? 'selected' : ''}}>In Active</option>
				</select>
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
	<input type="hidden" name="id" value="{{$event['id']}}">
</form>
@endSection();
@push('custom-scripts')
   <script src="https://cdn.jsdelivr.net/npm/jquery-datetime-picker@2.5.11/build/jquery.datetimepicker.full.min.js"></script>
   <script type="text/javascript">
   	$(function(){
   		$('#end_date').datetimepicker();
   		$('#start_date').datetimepicker();
   		$(document).on('submit', '#edit-event-form', function(e){
   			e.preventDefault();
   			let _this = $(this);
   			$.ajax({
   				type:'POST',
   				url : "{{route('admin.event.update')}}",
   				data: _this.serialize(),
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
   						//$('#add-event-form')[0].reset();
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
   	});

   </script>
@endpush