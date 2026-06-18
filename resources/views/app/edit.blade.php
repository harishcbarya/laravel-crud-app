@extends('index')


@section('content')
     <div class="container mt-4">
             <h2>Insert</h2>
             <!-- @if ($errors->any())
                 <strong>Error Name:</strong>
                  <ul>  
                 @foreach ($errors->all() as $error )
                    <li>{{$error}}</li>
                @endforeach
                 </ul>
             @endif -->
             
             <div class="container">
                <form action="{{ route('update', $data->id)}}" method="post" class="form-group" enctype="multipart/form-data">
                    @csrf
                <div class="row mt-4">
                    <div class="col-6">

                    <div class="form-group">
                        <label for="">First</label>
                        <input type="text" name="first" placeholder="First" id="" class="form-control" value="{{$data->first}}">
                    </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                        <label for="">last</label>
                        <input type="text" name="last" placeholder="Last" id="" class="form-control" value="{{$data->last}}">
                    </div>
                    </div>

                </div>
                <div class="row mt-4">
                    <div class="col-6">
                        <label for="">Cell</label>
                        <input type="number" name="cell" placeholder="Cell" class="form-control" id="" value="{{$data->cell}}">
                    </div>
                    <div class="col-6">
                        <label for="">Email</label>
                        <input type="email" name="email" placeholder="Email" class="form-control" id="" value="{{$data->email}}">
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <label for="">Insert Image</label>
                        <input type="file" name="picture" class="form-control" id="" value="{{$data->picture}}">
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-6">
                        <button href="{{url('/')}}"  class="form-control" type="submit">Back</button>
                    </div>
                    <div class="col-6">
                        <button class="form-control" type="submit">Update</button>
                        <!-- <a type="button" class="form-control" type="submit">Update</a> -->
                    </div>
                </div>
             </form>   
            
             </div>
             </div>    
@endsection