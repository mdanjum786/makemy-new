@extends('admin.layouts.master-layouts')
@section('title', 'View Course Curriculum')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Course Curriculum Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Course:</th>
                                <td>{{$courseCurriculum->course->name ?? 'N/A'}}</td>
                            </tr>
                            <tr>
                                <th>Title:</th>
                                <td>{{$courseCurriculum->title}}</td>
                            </tr>
                            <tr>
                                <th>Sort Order:</th>
                                <td>{{$courseCurriculum->sort_order}}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge badge-{{$courseCurriculum->is_active ? 'success' : 'danger'}}">
                                        {{$courseCurriculum->is_active ? 'Active' : 'Inactive'}}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{$courseCurriculum->created_at->format('M d, Y H:i')}}</td>
                            </tr>
                            <tr>
                                <th>Updated:</th>
                                <td>{{$courseCurriculum->updated_at->format('M d, Y H:i')}}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        @if($courseCurriculum->description)
                            <h6>Description:</h6>
                            <div class="border p-3">
                                {!! nl2br(e($courseCurriculum->description)) !!}
                            </div>
                        @endif
                    </div>
                </div>
                
                @if($courseCurriculum->additional_data)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6>Additional Information:</h6>
                            <table class="table table-bordered">
                                @foreach($courseCurriculum->additional_data as $key => $value)
                                    <tr>
                                        <th width="30%">{{ucfirst(str_replace('_', ' ', $key))}}:</th>
                                        <td>{{$value}}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                @endif
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <a href="{{route('admin.course-curriculum.edit', $courseCurriculum->id)}}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{route('admin.course-curriculum.index', ['course_id' => $courseCurriculum->course_id])}}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endSection();
