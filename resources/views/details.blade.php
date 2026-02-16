@extends('layouts.app')
@section('title')
    My Todo App
@endsection


<div class="card text-center mt-5">
        <div class="card-header bg-primary text-white">
       <h5 class="mb-0">TODO DETAILS</h5>
        </div>

        
        <div class="card-body">
            <h4 class="card-title  mb-3">{{$todos->name}}</h4>


            <p class="card-text text-muted mb-4">{{$todos->description}}.</p>

        <div>
            <a href="/edit/{{$todos->id}}"class="btn btn-primary me-2">Edit</a>


<a href="/delete/{{$todos->id}}" class="btn btn-danger">Delete</a>  


</div>
</div>
</div>
