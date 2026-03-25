<?php
use App\Models\RoomModel;
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<meta name="csrf-token" value="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script>

@include('admin/partials/header')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container">
                        <div class="alert alert-info">Meiza Initiative Dashboard</div>
                        <a href="#" class="btn btn-sm btn-success" style="font-family: calibri; font-size: 16px; color: white">
                        View all post below
                    </a>
                    
            @php
                $news= \App\Models\NewsModel::orderBy('created_at', 'DESC')->get();
            @endphp
            <div class="card mb-4">
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-hover table-bordered table-responsive" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Detail</th>
                                <th>Image</th>
                                <th>Date</th>
                                <th>Action</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($news as $new)
                            <tr>
                               <td>{{$new->author}}</td> 
                               <td>{{$new->category_name}}</td> 
                               <td>{{$new->title}}</td> 
                               <td>{!! Str::limit(html_entity_decode($new->detail), 100, '...') !!}</td> 
                               <td><img src='{{$new->image}}' style="width: 50; height: auto" /></td> 
                               <td>{{$new->created_at->diffForHumans()}}</td> 
                               <td>
                                <a href="{{url('/edit', $new->id)}}" class="btn btn-primary btn-sm" style="font-size: 9px">Edit</a>
                                <a href="{{url('/delete', $new->id)}}" class="btn btn-danger btn-sm" style="font-size: 9px">Delete</a>
                                </td>
                                <td><a href="" class="btn btn-primary btn-sm" style="font-size: 9px">View more</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
                </main>
    
@include('admin/partials/footer')
        