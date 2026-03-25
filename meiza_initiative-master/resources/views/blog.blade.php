@include('partials/header')
<br><br>
  <main class="main">
<div class="container-fluid">
            <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">

        <p>Blog Post</p>
      </div><!-- End Section Title -->

      <style>
        #a{
          color: #50C878;
        }
      </style>

      @php
          $news= \App\Models\NewsModel::orderBy('created_at', 'DESC')->get();
      @endphp

      <div class="container">

        <div class="row gy-4">

        @foreach($news as $new)
          <div class="col-6 col-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-header bg-white text-success"  style="font-size: 14px; font-family: raleway; font-weight: 700; text-align: center">
                {{$new->title}}
              </div>
              <div class="card-body">
                <img src='{{$new->image}}' style="width: 100%; height: auto" />
              </div>
              <div class="card-footer bg-white">
                <p  style="font-size: 14px; font-family: raleway"> 
                  {!! Str::limit(html_entity_decode($new->detail), 100, '...') !!}<hr>
                  <span style="font-family: raleway; font-weight: 700; font-size: 12px;">
                     Author: {{$new->author}} <br> {{ $new->created_at->diffForHumans() }}
                  </span>
                  <i><a href=" {{url('/blog-detail', $new->id)}}" class="btn btn-link text-success" style="font-family: raleway; font-weight: 500; font-size: 12px; text-decoration: none">
                   Read More
                  </a></i>
                </p>

              </div>
            </div>
          </div>
        @endforeach

        </div>

      </div>

    </section><!-- /Services Section -->

    </div>
  </main>

 @include('partials/footer')