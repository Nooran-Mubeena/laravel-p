@extends('layouts.layout')
@section('content')





<div class="content container-fluid">

<div class="page-header">
<div class="row align-items-center">
<div class="col-sm-12">
<div class="page-sub-header">
<h3 class="page-title">Brand</h3>
<ul class="breadcrumb">
<li class="breadcrumb-item"><a href="students.html">Brands</a></li>
<li class="breadcrumb-item active">Edit brands</li>
</ul>
</div>
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="card comman-shadow">
<div class="card-body">
<form action="{{ route('brands.update', $brand->id) }}" method="POST">
@csrf
@method('PUT')
<div class="row">
<div class="col-12">
<h5 class="form-title student-info">Brand Information <span><a href="javascript:;"><i class="feather-more-vertical"></i></a></span></h5>
</div>
<div class="col-md-6 col-sm-4">
<div class="form-group local-forms">
<label>Brand <span class="login-danger">*</span></label>
<input class="form-control" type="text" placeholder="Enter Brand Name" name="name" value="{{ $brand->name }}">
@error('name')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
</div>
<div class="col-md-6 col-sm-4">
<div class="form-group local-forms">
<label>description <span class="login-danger">*</span></label>
<input class="form-control" type="text" placeholder="Enter Description" name="description" value="{{ $brand->description }}">
@error('description')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>
</div>


<div class="col-12">
<div class="student-submit">
<button type="submit" class="btn btn-primary">Submit</button>
</div>
</div>
</div>
</form>

</div>

</div>
</div>
</div>
</div>

@endsection