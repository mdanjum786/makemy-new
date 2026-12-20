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
                            <h4 class="heading pt-0">Enquiry</h4>
                            <div class="section-inforamation">
                                <table class="table table-striped" id="my-properties">
                                    <thead>
                                        <tr>
                                            <th>S.NO</th>
                                            <th>Name</th>
                                            <th>contact_no</th>
                                            <th>email</th>
                                            <th>msg</th>
                                            <th>Date</th>
                                        </tr>
                                       
                                    </thead>
                                    <tbody>

                                        @if(count($enquiry_list))
                                       @php
                                        $i = 1;
                                       @endphp
                                        @foreach($enquiry_list as $property)
                                          
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$property['name']}}</td>
                                                <td>{{$property['contact_no']}}</td>
                                                <td>{{$property['email']}}</td>
                                                <td>{{$property['msg']}}</td>
                                                <td>{{ \Carbon\Carbon::parse($property['created_at'])->format('d-m-Y H:i') }}</td>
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