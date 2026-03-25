<?php
use App\Models\RoomModel;
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script>

@include('admin/partials/header')


<!-- <div class="container mt-3">
    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#myModal">
        Create Category
    </button>
</div> -->

<!-- The Modal -->
<div class="modal fade" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <p class="text-success" style="font-family: raleway">Create category below</p>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <!-- Modal body -->
      <div class="modal-body">
        <form>
             <label for="">Category Name</label>
            <input type="text" class="form-control" id="category_name" placeholder="Category Name" required ><br>
            <button type="submit" class="btn btn-sm btn-success form-control" id="save">save</button>
        </form>
        
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>



            <div id="layoutSidenav_content">
                <main>
                    <div class="container">
                        <br><br>
                        @if (Session::has('success'))
                            <div class="alert alert-success">
                                <ul>
                                    <li>{{ Session::get('success') }}</li>
                                </ul>
                            </div>
                        @endif
                        <a href="#" class="btn btn-sm btn-success"  data-bs-toggle="modal" data-bs-target="#myModal" 
                        style="font-family: calibri; font-size: 16px; color: white">
                        View all category below
                    </a>
                    
            @php
                $cats= \App\Models\Category::orderBy('created_at', 'DESC')->get();
            @endphp
            <div class="card mb-4">
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-hover table-bordered table-responsive" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cats as $cat)
                            <tr>
                               <td>{{$cat->category_name}}</td>  
                               <td>{{$cat->created_at->diffForHumans()}}</td> 
                               <td>
                                <a href="{{url('/edit', $cat->id)}}" class="btn btn-primary btn-sm" style="font-size: 9px">Edit</a>
                                <a href="{{url('/delete', $cat->id)}}" class="btn btn-danger btn-sm" style="font-size: 9px">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
                </main>
    


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

	<script>

    var category_name= $("#category_name").val();

    $(document).ready(function(){
       $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#save').click(function(event){
             var category_name= $('#category_name').val();
            //   event.preventDefault()
                $.ajax({
                    url: "/category",
                    type: "POST",
                    data: {
                        category_name: category_name, 
                        },
                    success: function(){
                        alert("category created successfully")
                    },
                    error: function(){
                        alert("Failure to create category")
                    }

                });

        })
            
    })

		
	</script>
@include('admin/partials/footer')
        