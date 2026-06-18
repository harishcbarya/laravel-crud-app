@extends('index')

@section('content')
<div class="container mt-4">
             <h2>Insert</h2>
             <!-- @if ($errors->any())
                    <div style="color: white; background: red; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                        <strong>Show Error:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif -->


                @session('success')
                    <div class="alert alert-success">{{ $value }}</div>                    
                @endsession
             <div class="container">
                <form action="{{ route('insertdata') }}" method="post" enctype="multipart/form-data" >
                    @csrf
                <div class="row mt-4">
                    <div class="col-6">
                    <div class="form-group">
                        <label for="">First</label>
                        <input type="text" name="first" placeholder="First" id="" class="form-control">
                        @error('first')
                            <span >{{$message}}</span>
                        @enderror
                    </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                        <label for="">last</label>
                        <input type="text" name="last" placeholder="Last" id="" class="form-control">
                        @error('last')
                            <span >{{$message}}</span>                            
                        @enderror
                    </div>
                    </div>

                </div>
                <div class="row mt-4">
                    <div class="col-6">
                        <label for="">Cell</label>
                        <input type="number"  name="cell" placeholder="Cell" class="form-control" id="">
                        @error('cell')
                            <span >{{$message}}</span>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label for="">Email</label>
                        <input type="email" name="email" placeholder="Email" class="form-control" id="">
                        @error('email')
                            <span >{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <label for="">Insert Image</label>
                        <input type="file" name="picture" class="form-control" id="">
                        @error('image')
                            <span >{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-6">
                        <button type="submit" class="form-control" id="btn">Back</button>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="form-control" id="btn">Insert</button>
                    </div>
                </div>
             </form>   
            
             </div>
             </div>    
@endsection