@extends('layouts.layout')
@section('content')



@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}

    </div>
@endif
<div class="content container-fluid">

<div class="page-header">
<div class="row">
<div class="col">
<h3 class="page-title">Data Tables</h3>
<ul class="breadcrumb">
<li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
<li class="breadcrumb-item active">Data Tables</li>
</ul>
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="card">
<div class="card-header">
<h5 class="card-title mb-2">Default Datatable</h5>
<p class="card-text">
This is the most basic example of the datatables with zero configuration. Use the <code>.datatable</code> class to initialize datatables.
</p>
</div>
<div class="card-body">
<div class="table-responsive">
<table class="datatable table table-stripped">
<thead>
<tr>
<th>id</th>
<th>Name</th>
<th>Description</th>
<th>Actions</th>

</tr>
</thead>


<tbody>

@foreach($brands as $brand)
    <tr>
        <td>{{ $brand->id }}</td>
        <td>{{ $brand->name }}</td>
        <td>{{ $brand->description }}</td>
        <td>
            <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-sm btn-info">Edit</a>
           <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" style="display: inline;">
            @csrf
             @method('DELETE')  
             <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
           </form>
        </td>
    </tr>       
@endforeach

</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
@endsection