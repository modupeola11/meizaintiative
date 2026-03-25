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
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid"><br>
                        @php
                            $cats= \App\Models\Category::orderBy('created_at', 'DESC')->get();
                        @endphp
                            @if(session('success'))
                                <div alert class="alert alert-success" style="width: 100%">Post saved successfully.</div>
                            @endif

                            <h6>Post blog information</h6>
                            
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <strong>There were some problems with your input:</strong>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                        <form action="/post_news" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" class="form-control" name="author" value={{Auth::user()->name }} required /><br>

                                            <select class="form-select" id="category_name" name="category_name" required>
                                            <option value="">-- select option -- </option>
                                               @foreach($cats as $cat)
                                                <option value="{{$cat->category_name}}">{{$cat->category_name}}</option>
                                                @endforeach
                                            </select><br>
                                            
                                            <label for="title">Title</label>
                                            <input type="text" class="form-control" id="title"  name="title" value="{{ old('title') }}"  required /><br>

                                            <textarea id="detail" name="detail" required style="width: 100%; color: black" placeholder="Please, enter details here..."></textarea>
                                            <br>

                                            <label for="product_image">Upload Image</label>
                                            <input type="file" id="image" class="form-control" name="image" required /><br>
                                            <button type="submit" class="btn btn-primary bg-sm" id="save" name="save">Save</button>
                                        </form>
                                        
                                        </div>
                                    </div>
                                </main>
                            </div>
                        </div>
@include('admin/partials/footer')

    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
            // CKEDITOR.replace('detail');   
            // function getData() {  
            //     //Get data written in first Editor   
            //     var editor_data = CKEDITOR.instances['detail'].getData();  
            //     //Set data in Second Editor which is written in first Editor  
            //     CKEDITOR.instances['detail'].setData(editor_data);  
            // }  



    // var category_name= $("#category_name").val();

$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#save').click(function (event) {
        event.preventDefault();

        let formData = new FormData();
        formData.append('category_name', $('#category_name').val());
        formData.append('title', $('#title').val());
        formData.append('detail', $('#detail').val());
        formData.append('image', $('#image')[0].files[0]);
        formData.append('author', "{{ Auth::user()->name }}");

        $.ajax({
            url: "/post_news",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function () {
                alert("Post created successfully");
                $('#categoryForm')[0].reset();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorList = '';

                    $.each(errors, function (key, value) {
                        errorList += '<li>' + value[0] + '</li>';
                    });

                    $('#formErrors').removeClass('d-none');
                    $('#errorList').html(errorList);
                } else {
                    alert('An unexpected error occurred. Please try again.');
                }
            }

        });
    });
}); -->


		
	</script>
    </body>
</html>