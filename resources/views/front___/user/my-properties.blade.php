@extends('front.layouts.front-userdashboard-layout')
@section('content')

<style type="text/css">
	  #preview {
            width: 200px;
            height: 200px;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }
        #preview img {
            max-width: 100%;
            max-height: 100%;
        }
        .success{
        	color:green;
        	font-size: 13px;
        }
        .error{
        	color:red;
        	font-size: 13px;
        }
</style>
 <div class="dashborad-box mb-0 stat">
                            <h4 class="heading pt-0">My Properties</h4>
                            <div class="section-inforamation">
                                <table class="table table-striped" id="my-properties">
                                    <thead>
                                        <tr>
                                            <th>S.NO</th>
                                            <th>Name</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                       
                                    </thead>
                                    <tbody>

                                        @if(count($properties))
                                       @php
                                        $i = 1;
                                       @endphp
                                        @foreach($properties as $property)
                                           @php
                                                $status =  $property['status']= 1 ? 'Active' : 'Inactive';
                                           @endphp
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td><a href="{{url('detail')}}/{{$property['slug']}}" target="_black">{{$property['name']}}</a></td>
                                                <td><img src="{{url('assets/images/property')}}/{{$property['feature_image']}}" width="100"></td>
                                                <td>{{$status}}</td>
                                                <td><a href="{{url('my-properties')}}/{{md5($property['id'])}}"><i class="fas fa-edit"></i></a></td>
                                            </tr>
                                            @endforeach
                                        @endif
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
@endsection
@push('scripts')
<script type="text/javascript">
	$(function(){
        let datatable = new DataTable('#my-properties');
		//$('#my-properties').DataTable();
		
	});
</script>
@endpush