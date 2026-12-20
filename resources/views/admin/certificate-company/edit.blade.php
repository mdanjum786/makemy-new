@extends('admin.layouts.master-layouts')
@section('title', 'Edit Company')
@section('content')
@include('admin.certificate-company.form', ['company' => $company])
@endsection
