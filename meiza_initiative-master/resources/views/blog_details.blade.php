<base href='/public'>
@include('partials/header')
  <main class="main">
<div class="container-fluid">
    <section id="features" class="features section">

      <div class="container">
        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">

          <div class="tab-pane fade active show" id="features-tab-1">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>{{$news->title}}.</h3>
                <p class="fst-italic">
                 {{$news->detail}}
                </p>
                <p style="font-size: 12px; font-family: raleway">
                  Author: {{$news->author}} | {{ $news->created_at->diffForHumans() }}
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="{{$news->image}}" alt="" class="img-fluid">
              </div>
            </div>
          </div><!-- End Tab Content Item -->

        </div>

      </div>

    </section><!-- /Features Section -->



  </main>

 @include('partials/footer')
 {!! $shareComponent !!}
