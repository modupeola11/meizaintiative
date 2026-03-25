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
            @php
            $news_count= \App\Models\NewsModel::all();
            $user= \App\Models\User::all();

                $news= \App\Models\NewsModel::orderBy('created_at', 'DESC')->limit(5)->get();
            @endphp

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="alert alert-info">Hi! {{Auth::user()->name}} Welcome to Stars and Glitz Communication Dashboard</div>
                        
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><b>Total Nos of Post:</b> {{$news_count->count()}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body"><b>Trending News:</b></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body"><b>Nos of users:</b> {{$user->count()}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body"><b>Current Admin:</b> {{Auth::user()->name}}</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                    </div>
                                </div>
                            </div>
                        </div>
                        

            <div class="card mb-4">
                <div class="card-body">
                  <div class="alert alert-info"><a hhref="#" class="btn btn-primary btn-sm" style="color: white">
                    Top five post</a>
                  </div>
                    <table id="datatablesSimple" class="table table-hover table-bordered table-responsive" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Detail</th>
                                <th>Image</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($news as $new)
                            <tr>
                               <td>{{$new->author}}</td> 
                               <td>{{$new->category}}</td> 
                               <td>{{$new->title}}</td> 
                               <td>{!! Str::limit(html_entity_decode($new->detail), 100, '...') !!}</td> 
                               <td><img src='{{$new->image}}' style="width: 50px; height: auto" /></td> 
                               <td>{{$new->created_at->diffForHumans()}}</td> 
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>


        </div>
       </main>
        
       @include('admin/partials/footer')