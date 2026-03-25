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

                $user= \App\Models\User::all();
            @endphp

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="alert alert-light">
                            Hi! {{Auth::user()->name}}</div>
                    
                    <div class="card mb-12">
                        <div class="card-body">
                            <table id="datatablesSimple" class="table table-hover table-bordered table-responsive" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Date Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user as $users)
                                    <tr>
                                    <td>{{$users->id}}</td> 
                                    <td>{{$users->name}}</td> 
                                    <td>{{$users->email}}</td> 
                                    <td>{{$users->created_at}}</td> 
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>


        </div>
       </main>
        
       @include('admin/partials/footer')
