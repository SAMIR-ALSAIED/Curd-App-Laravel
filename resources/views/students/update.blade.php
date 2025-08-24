@extends('layouts.master')

@section('title') create Student @endsection


@section('content')

<div class="container my-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h2 class="text-center">Update Student</h2>

            <form action="{{route('student.update',["id"=>$student->id])}}" method="POST"   class="form  border p-3 my-5">
                @csrf
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" name="name" value="{{$student->name}}">
                  @error('name')
                      
                  <div class="alert alert-danger alert-dismissible fade show mt-1 text-center" role="alert">
                    <strong>{{$message}}</strong> 
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                  @enderror

                </div>
                <div class="mb-3">
                  <label for="exampleInputPassword1" class="form-label">phone</label>
                  <input type="number" class="form-control" name="phone"   value="{{$student->phone}}">

                  @error('phone')
                      
                  <div class="alert alert-danger alert-dismissible fade show mt-1 text-center" role="alert">
                    <strong>{{$message}}</strong> 
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                  @enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">address</label>
                    <input type="text" class="form-control" name="address"  value="{{$student->address}}">

                    @error('address')
                      
                    <div class="alert alert-danger alert-dismissible fade show mt-1 text-center" role="alert">
                      <strong>{{$message}}</strong> 
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @enderror
                  </div>
              
                <button type="submit" class=" bg-primary form-control text-white "><i class="fa-solid fa-pen-to-square"></i>update</button>
              </form>
        </div>
    </div>
</div>

@endsection