@extends('index')

@section('content')

  <div class="container mt-4">
            @session('success')
            <div class="alert alert-danger">
                {{$value}}
            </div>
            @endsession
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">S.no</th>
                            <th scope="col">First</th>
                            <th scope="col">Last</th>
                            <th scope="col">Cell No </th>
                            <th scope="col">Email </th>
                            <th scope="col">Picture</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($data as $item )
                        <tr>
                            <th scope="row">{{$item->id}}</th>
                            <td>{{$item->first}}</td>
                            <td>{{$item->last}}</td>
                            <td>{{$item->cell}}</td>
                            <td>{{$item->email}}</td>
                            <!-- <td>{{$item->picture}}</td> -->
                             <td>
                                @if ($item->picture)
                                    <img src="{{ asset('assets/images/' . $item->picture) }}" alt="{{$item->picture}}" style="height:30px; width: 30px;">
                                @else
                                <span>No Image</span>
                                @endif
                             </td>
                            <td>
                                <!-- <button class="btn btn-danger">Delete</button> -->
                                <a href="{{url('delete/'.$item->id)}}" class="btn btn-danger">Delete</a>
                                <!-- <button class="btn btn-primary">Update</button> -->
                                 <a href="{{url('edit/'.$item->id)}}" class="btn btn-primary" type="submit"> Edit</a>
                            </td>
                        </tr>
                    @endforeach

                        
                   
                    </tbody>
                </table>
            </div>

@endsection