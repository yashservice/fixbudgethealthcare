@include('layouts.web.header')

<div class="inner-header-section-area"
     style="background-image: url('{{ asset('public/web/assets/img/all-images/bg/bg9.png') }}');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;">

  <img src="{{asset('public/web/assets/img/elements/elements28.png')}}" alt="" class="elements28">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12">
        <div class="hero-header">
          <!-- <h1 class="text-anime-style-1">About Us</h1> -->
          <div class="space28"></div>
          <div class="space28"></div>
          <a href="#" class="bradecrumb">Home <i class="fa-solid fa-angle-right"></i>Blog's </a>
        </div> 
      </div>
    </div>
  </div>
</div>

<div>
   <!--  <section id="title-bar">
        <div class="container text-center py-5 text-white">
            <div class="row">
                <h1> Our Blog</h1>
                <p class="mb-0">Home » Our Blog</p>
            </div>
        </div>
    </section> -->
    <section id="blogs-section" class="bg-sec">
    <div class="container py-5 ">
        <div class="text-center w-7 ">
            <!-- <p class="sub-title">Our Blog</p> -->
            <h2 class="mb-4 w-100">Find the Right New Blog Fix Budget </h2>
        </div>
        <div class="row mt-md-1 gy-3 gx-2 gx-lg-4">

            @forelse($blog_list as $blog)
            <div class="col-md-4">
                <div class="card p-2 rounded">

                    <a href="{{ url('blog/'.$blog->slug) }}" class="blog-wrapper">
                        <div class="zoom-wrap">
                            @if($blog->feature_image)
                                <img src="{{ asset('public/'.$blog->feature_image) }}"
                                     alt="{{ $blog->slug }}" loading="lazy"
                                     class="w-100"
                                     style="height:250px;object-fit:cover;border-radius:4px;">
                            @else
                                <img src="{{ asset('public/default-article.jpg') }}"
                                     class="w-100"
                                     style="height:250px;object-fit:cover;">
                            @endif
                        </div>
                    </a>

                    <div class="blog-content p-3">
                        <a href="{{ url('blog/'.$blog->slug) }}">
                            <h3 class="my-3 fs-5">
                                {{ \Illuminate\Support\Str::limit($blog->title, 60) }}
                            </h3>
                        </a>

                        <div class="d-flex justify-content-between blog-info-bottom">
                            <span class="post-date">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="#20a3dc">
                                    <circle cx="10" cy="10" r="10"/>
                                </svg>
                                {{ date('d M, Y', strtotime($blog->publish_date)) }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p>No blogs found.</p>
            </div>
            @endforelse

        </div> 
    </div>
</section> 
</div> 

@include('layouts.web.footer')
