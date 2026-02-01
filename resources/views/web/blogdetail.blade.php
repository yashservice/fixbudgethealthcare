@include('layouts.web.header') 

{{-- ================= SEO META TAGS ================= --}}
<style>
    .blog-description h2,
.blog-description h3 {
    margin-top: 30px;
    margin-bottom: 15px;
    font-weight: 700;
}

.blog-description p {
    margin-bottom: 16px;
}

.blog-description ul {
    padding-left: 20px;
}

.blog-description img {
    max-width: 100%;
    border-radius: 8px;
    margin: 15px 0;
}

.share-sticky {
    position: fixed;
    top: 40%;
    left: 15px;
    z-index: 999;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.share-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.share-btn.whatsapp { background: #25D366; }
.share-btn.facebook { background: #1877F2; }

</style>
@section('meta')
<title>{{ $blog->title }}</title>

<meta name="description"
      content="{{ \Illuminate\Support\Str::limit(strip_tags($blog->short_description), 160) }}">

<meta property="og:title" content="{{ $blog->title }}">
<meta property="og:description"
      content="{{ \Illuminate\Support\Str::limit(strip_tags($blog->short_description), 160) }}">
<meta property="og:image"
      content="{{ $blog->feature_image ? asset('public/'.$blog->feature_image) : asset('public/default-article.jpg') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="article">
@endsection

{{-- ================= PAGE CONTENT ================= --}}
 

 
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

 
 

 

{{-- ===== Title Bar ===== --}}
<section id="title-bar" class="bg-primary">
    <div class="container text-center py-5 text-white">
        <h1 class="fw-bold">{{ $blog->title }}</h1>
       <!--  <p class="mb-0">
            Home » Blog » <span class="opacity-75">{{ $blog->title }}</span>
        </p> -->
    </div>
</section>

<section class="bg-sec">
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                {{-- ===== Blog Card ===== --}}
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">

                        {{-- Featured Image --}}
                        @if($blog->feature_image)
                            <div class="mb-4 text-center">
                                <img src="{{ asset('public/'.$blog->feature_image) }}"
                                     class="img-fluid rounded-3 shadow-sm"
                                     alt="{{ $blog->title }}"
                                     style="max-height:420px;object-fit:cover;">
                            </div>
                        @endif

                        {{-- Meta --}}
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <span class="badge bg-success px-3 py-2">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ date('d M, Y', strtotime($blog->publish_date)) }}
                            </span>

                            <span class="text-muted small">
                                <i class="fas fa-book-open me-1"></i> Health Blog
                            </span>
                        </div>

                        {{-- Short Description --}}
                        @if($blog->short_description)
                            <p class="fs-5 text-muted mb-4 border-start border-4 border-success ps-3">
                                {{ $blog->short_description }}
                            </p>
                        @endif

                        <hr class="my-4">

                        {{-- Long Description --}}
                        <div class="blog-description fs-6 lh-lg">
                            {!! $blog->long_description !!}
                        </div>

                        {{-- ===== Next / Previous ===== --}}
                        <div class="d-flex justify-content-between mt-5 flex-wrap gap-3">

                            @if($previousBlog)
                                <a href="{{ url('blog/'.$previousBlog->slug) }}"
                                   class="btn btn-outline-secondary">
                                    ← {{ \Illuminate\Support\Str::limit($previousBlog->title, 40) }}
                                </a>
                            @else
                                <div></div>
                            @endif

                            @if($nextBlog)
                                <a href="{{ url('blog/'.$nextBlog->slug) }}"
                                   class="btn btn-outline-secondary">
                                    {{ \Illuminate\Support\Str::limit($nextBlog->title, 40) }} →
                                </a>
                            @endif

                        </div>

                    </div>
                </div>

                {{-- ===== Related Blogs ===== --}}
                @if($relatedBlogs->count())
                <hr class="my-5">

                <h3 class="fw-bold mb-4">Related Blogs</h3>

                <div class="row g-4">
                    @foreach($relatedBlogs as $rel)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                <img src="{{ $rel->feature_image ? asset('public/'.$rel->feature_image) : asset('public/default-article.jpg') }}"
                                     class="card-img-top"
                                     style="height:200px;object-fit:cover">

                                <div class="card-body">
                                    <h6 class="fw-bold">
                                        <a href="{{ url('blog/'.$rel->slug) }}" class="text-dark text-decoration-none">
                                            {{ \Illuminate\Support\Str::limit($rel->title, 60) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        {{ date('d M, Y', strtotime($rel->publish_date)) }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

            </div>
        </div>

    </div>
</section>

{{-- ===== Sticky Share Buttons ===== --}}
<div class="share-sticky">
    <a href="https://wa.me/?text={{ urlencode($blog->title.' '.url()->current()) }}"
       target="_blank" class="share-btn whatsapp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
       target="_blank" class="share-btn facebook">
        <i class="fab fa-facebook-f"></i>
    </a>
</div>

 
@include('layouts.web.footer')
