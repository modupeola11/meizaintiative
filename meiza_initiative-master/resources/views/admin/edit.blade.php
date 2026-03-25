<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<meta name="csrf-token" value="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script>

@include('dashboard/partials/header')
            <div id="layoutSidenav_content">
                <main>
                   
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Edit news Details 
                    <div class="alert alert-info">
                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myModal" class="float-right">Edit News details here</button>
                    </div>
                    @if(session('success'))
                        <div alert class="alert alert-success" style="width: 100%">Update was successfully.</div>
                    @endif

                <div class="card-body">
                    @foreach($edit as $edit1)
                    <form method="POST" action="{{url('/edit', $edit1->id)}}" enctype="multipart/form-data">
                    {{ method_field('PUT') }}
                        @csrf
                        
                        <input type="hidden" class="form-control" name="author" value={{Auth::user()->name }} required /><br>

                        <select class="form-select" id="category" name="category" required>
                            <option data-display="Select Category" value={{$edit1->category}}>{{$edit1->category}}</option>
                            <option value="politics">Politics</option>
                            <option value="religion">Religion</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="Health">Health</option>
                            <option value="crime">Crime</option>
                            <option value="science">Science and Technology</option>
                            <option value="sport">Sports</option>
                            <option value="southwest">Southwest</option>
                            <option value="fashion">Fashion and Style</option>
                            <option value="opinion">Opinion</option>
                            <option value="literature">Literature</option>
                        </select><br>
                        
                        <label for="title">Title</label>
                        <input type="text" class="form-control" name="title" value={{$edit1->title }} required /><br>

                        <textarea id="detail" name="detail" required style="width: 100%">{{$edit1->detail}}</textarea>
                        <br><br>

                        <button type="submit" class="btn btn-primary bg-sm" style="font-size: 14px">Update</button>
                    </form>
                @endforeach
        
                </div>
            </div>
        </div>
                </main>
@include('dashboard/partials/footer')
        
<script>
            CKEDITOR.replace('detail');   
            function getData() {  
                //Get data written in first Editor   
                var editor_data = CKEDITOR.instances['detail'].getData();  
                //Set data in Second Editor which is written in first Editor  
                CKEDITOR.instances['detail'].setData(editor_data);  
            }  
    </script>
    </body>
</html>