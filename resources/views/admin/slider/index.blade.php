
@extends('admin.layouts.master-layouts')
@section('title', 'Slider List')

@section('content')
<style type="text/css">
	.error-msg{
		color:red;
		font-weight: 500;
	}
</style>

	<div style="display:flex;justify-content: space-between;">
	<h5>Slider List</h5>
	<a href="{{route('admin.slider.add')}}" class="btn btn-primary">Add Slider</a>
	</div>

<hr>

<table class="table table-striped" id="category-list">
    <thead>
        <tr>
            <th>No</th>
            <th>title</th>
            <th>Sub Title</th>
            <th>Button Text</th>
             <th>Button Url</th>
    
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
                <td>{{$row['title'] ?? '' }}</td>
                <td>{{$row['sub_title'] ?? '' }}</td>
                <td>{{$row['btn_text'] ?? ''}}</td>
                  <td>{{$row['btn_url'] ?? ''}}</td>
                <td><img src="{{url('assets/images/slider')}}/{{$row['image']}}" alt="" width="50"></td>
                <td class="status-text">{{($row['status'] == 1) ? 'Active'  : 'In Active' }}</td>
                <td>
					<a href="{{url('admin/slider/edit')}}/{{$row['id']}}"><i class="fas fa-edit"></i></a>
					<a href="javascript:void(0);" style="color:red" data-id="{{$row['id']}}"><i class="fas fa-trash"></i></a>
					<a href="javascript:void(0);" class="change-status" data-id="{{$row['id']}}"><i class="fas fa-solid {{$row['status'] == 1 ? 'fa-toggle-on' : 'fa-toggle-off'}}"></i></a>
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
      $(document).on('click', '.change-status',function(){
        let id = $(this).data('id');
        console.log('id ', id);
        let _this = $(this);
        $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
        $.ajax({
          type:'POST',
          url:"{{route('admin.update-slider-status')}}",
          data:{id:id},
          success:function(res){
            if(res.p_status){
              _this.find('i').removeClass('fa-toggle-off')
              _this.find('i').addClass('fa-toggle-on')
              _this.closest('tr').find('.status-text').text('Active')
            }else{
               _this.find('i').removeClass('fa-toggle-on')
              _this.find('i').addClass('fa-toggle-off')
              _this.closest('tr').find('.status-text').text('In Active')
            }
                Swal.fire({
              icon: "success",
              title: "Success",
              text: res.msg,
             // footer: '<a href="#">Why do I have this issue?</a>'
            });

          }
        });
      });

   		$('#category-list').DataTable();
   	

   	});

   </script>
@endpush