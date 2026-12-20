
@extends('admin.layouts.master-layouts')
@section('title', 'Event List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>
<h3>Event List</h3>
<hr>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-datetime-picker@2.5.11/jquery.datetimepicker.min.css">
<table class="table table-striped" id="event-list-table">
	<thead>
		<tr>
			<th>S.No</th>
			<th>Title</th>
			<th>Start date</th>
			<th>End Date</th>
			<th>Status</th>
			<th>Action</th>
			
		</tr>
	</thead>
	<tbody>
		@if(count($events))
		@php
			$i = 1;
		@endphp
			@foreach($events as $event)
			<tr>
				<td>{{$i++;}}</td>
				<td>{{$event['event_name'] ?? ''}}</td>
				<td>{{ date('Y-M-d h:i a',$event['start_date']) ??  '' }}</td>
				<td>{{ date('Y-M-d h:i a',$event['end_date']) ??  ''}}</td>
				<td>{{ $event['status'] == 1 ? 'Active' : 'In Active'}}</td>
				<td>
					<a href="{{url('admin/event/edit/')}}/{{$event['id']}}"><i class="fas fa-edit"></i></a>
				</td>
			</tr>
			@endforeach
		@endif
	</tbody>
</table>
@endSection();
@push('custom-scripts')
   <script src="https://cdn.jsdelivr.net/npm/jquery-datetime-picker@2.5.11/build/jquery.datetimepicker.full.min.js"></script>
   <script type="text/javascript">
   	$(function(){
   		$('#event-list-table').DataTable();
   	});
   </script>
@endpush