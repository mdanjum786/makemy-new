
@extends('admin.layouts.master-layouts')
@section('title', 'Client List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
	<h5>Clinet List</h5>
	<a href="{{route('admin.client.add')}}" class="btn btn-primary">Add Client</a>
	</div>

<hr>

<table class="table table-striped" id="category-list">
    <thead>
        <tr>
            <th>No</th>
           
           
            <th>Image</th>
             <th>Status</th>
          
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @if(count($list))
            @php
                $i = 1;
            @endphp
            @foreach($list as $row)
           <tr>
                <td>{{$i++}}</td>
                
                <td><img src="{{url('assets/images/client')}}/{{$row['image']}}" width="150"/></td>
                <td>{{$row['status'] == 1 ? 'Active' : 'In Active'}}</td>
                <td>
        
                    <a href="javascript:void(0);" style="color:red" data-id="{{$row['id']}}"><i class="fas fa-trash"></i></a>
                    <a href="javascript:void(0);" data-id="{{$row['id']}}"><i class="fas fa-solid fa-toggle-off"></i></a>
                </td>
           </tr>
           @endforeach
        @endif
    </tbody>

</table>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">
   	$(function(){
   		$('#category-list').DataTable();
   	
   	});

   </script>
@endpush