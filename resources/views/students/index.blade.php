@extends('layouts.master')

@section('title') All Students @endsection

@section('content')

<div class="container">
    <div class="row">
        <div class="col-12 my-5">
            <div class="">
                <h2 class="text-center">All Student</h2>
                <a href="{{route('student.create')}}" class=" btn btn-primary mb-3"><i class="fa-solid fa-user-plus"></i> Add Student</a>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show  text-center" role="alert">
              <strong>{{session('success')}}</strong> 
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('delete'))
            <div class="alert alert-danger alert-dismissible fade show  text-center" role="alert">
              <strong>{{session('delete')}}</strong> 
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <table class="table text-center table-bordered table-hover">
                <thead>
                  <tr>
                    <th class="bg-secondary text-white">#</th>
                    <th class="bg-secondary text-white">name</th>
                    <th class="bg-secondary text-white">phone</th>
                    <th class="bg-secondary text-white">address</th>
                    <th class="bg-secondary text-white">time</th>
                    <th class="bg-secondary text-white">action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($students as $student )
                    
                  <tr>
                    <td >{{$loop->iteration}}</td>
                    <td>{{$student->name}}</td>
                    <td>0{{$student->phone}}</td>
                    <td>{{$student->address}}</td>
                
                  
                    <td>{{$student->created_at	}}</td>
                    <td>
                        <a href="{{route('student.edit',["id" => $student->id])}}" class=" btn btn-info"><i class="fa-solid fa-pen-to-square"></i>edit</a>
                        <a href="{{route('student.delete',["id" => $student->id ])}}" class=" btn btn-danger"><i class="fa-solid fa-trash"></i>delete</a>
                    </td>
                  </tr>
                  @endforeach
               
                </tbody>
              </table>
        </div>
    </div>
</div>
    
@endsection