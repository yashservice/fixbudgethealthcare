<!--===== FOOTER AREA STARTS =======-->
<div
  class="vl-footer4-section-area"
  style="
     
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    background-color: #335fab;
  "
>
  <div class="container">
    <div class="row">
      <div class="col-lg-5 col-md-6">
        <div class="footer-description-area">
          <img src="{{ asset('public/logo.jpeg') }}" alt="Fix Budget Health Care" />
          <div class="space24"></div>
          <p style="text-align: justify;">
            Fix Budget Health Care is a service-based social initiative aimed at freeing the common people of Chhattisgarh from the troubles they face during medical treatment. This is not a company but a public welfare campaign where we help patients without charging any fees.
          </p>
          <div class="space28"></div>
          <div class="footer-form-area d-none">
            <form id="subscribeForm">
              <input type="email" name="email" placeholder="Enter Your Email" required />
              <button type="submit" class="vl-btn4">
                Subscribe Now
                <span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                    <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M11 0.25C5.06294 0.25 0.25 5.06294 0.25 11C0.25 16.9371 5.06294 21.75 11 21.75C16.9371 21.75 21.75 16.9371 21.75 11C21.75 5.06294 16.9371 0.25 11 0.25ZM10 7C9.5955 7 9.2309 7.24364 9.0761 7.61732C8.92134 7.99099 9.0069 8.42111 9.2929 8.70711L10.5858 10L7.29289 13.2929C6.90237 13.6834 6.90237 14.3166 7.29289 14.7071C7.68342 15.0976 8.31658 15.0976 8.70711 14.7071L12 11.4142L13.2929 12.7071C13.5789 12.9931 14.009 13.0787 14.3827 12.9239C14.7564 12.7691 15 12.4045 15 12V8C15 7.44772 14.5523 7 14 7H10Z"
                      fill="white"
                    />
                  </svg>
                </span>
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg col-md-6">
        <div class="space30 d-md-none d-block"></div>
        <div class="footer-widget-area foot-padding1">
          <h3>Quick Links</h3>
          <ul>
            <li><a href="#">About Us</a></li>
            <li><a href="{{ route('web.hospitals') }}">Our Hospital</a></li> 
            <li><a href="{{ route('web.diagnostics') }}">Our Diagnostics</a></li>
            <li><a href="{{ route('web.bloglist') }}">Blog</a></li> 
            <li><a href="#">Contact Us</a></li>
          </ul>
        </div>
      </div>

      <div class="col-lg col-md-6">
        <div class="space30 d-lg-none d-block"></div>
        <div class="footer-widget-area foot-padding2">
          <h3>Popular Packages</h3>
          <ul>
            @php $departments = DB::table("departments")->select("id", "name", "description")->where("is_deleted", 0)->orderBy("Name", "ASC")->limit('5')->get(); 
            @endphp
                    @foreach ($departments as $department) 
              <li>
                  <a href="{{ route('web.department.packages', [$department->id]) }}">
                      {{ $department->name }}
                  </a>
              </li>
            @endforeach
            
          </ul>
        </div>
      </div>

      <div class="col-lg col-md-6">
        <div class="space30 d-lg-none d-block"></div>
        <div class="footer-widget-area">
          <h3>Contact Us</h3>
          <ul>
            <li class="d-none">
              <a href="tel:+">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <g clip-path="url(#clip0_5825_4343)">
                        <path d="M4.32688 1.17598C4.79912 1.27359 5.1752 1.59087 5.40887 2.01006L6.15321 3.34544C6.42738 3.83727 6.65811 4.25117 6.80878 4.61098C6.96862 4.99266 7.06355 5.36904 7.02016 5.78518C6.97676 6.20131 6.80622 6.55001 6.57107 6.8905C6.3494 7.21148 6.03823 7.56888 5.66848 7.99356L4.57431 9.25038C4.37824 9.47563 4.2802 9.58821 4.27124 9.72896C4.26228 9.86971 4.34263 9.98996 4.50333 10.2304C5.87299 12.2796 7.71894 14.1262 9.76983 15.497C10.0103 15.6577 10.1305 15.738 10.2712 15.7291C10.412 15.7201 10.5247 15.6221 10.7498 15.426L12.0067 14.3318C12.4314 13.962 12.7888 13.6509 13.1098 13.4292C13.4502 13.194 13.799 13.0235 14.2151 12.9801C14.6312 12.9367 15.0077 13.0317 15.3893 13.1915C15.7491 13.3422 16.163 13.5729 16.6547 13.847L17.9902 14.5915C18.4094 14.8251 18.7267 15.2012 18.8243 15.6734C18.9229 16.1505 18.7775 16.6302 18.4562 17.0244C17.2904 18.4547 15.4227 19.3654 13.4633 18.9701C12.259 18.7272 11.0707 18.3225 9.63342 17.4982C6.74558 15.842 4.15636 13.2514 2.50212 10.367C1.67786 8.92963 1.2731 7.74134 1.03015 6.53696C0.634898 4.5776 1.54559 2.70987 2.9759 1.54412C3.37009 1.22284 3.84971 1.07736 4.32688 1.17598Z" fill="#ffffff"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3062 1.54C11.4337 1.0978 11.8957 0.842779 12.3379 0.970388C15.5607 1.90041 18.099 4.43862 19.0292 7.66132C19.1567 8.1035 18.9017 8.56545 18.4596 8.69304C18.0174 8.8207 17.5554 8.5657 17.4278 8.1235C16.6565 5.45101 14.5483 3.34295 11.8757 2.57171C11.4336 2.4441 11.1786 1.98219 11.3062 1.54ZM10.7947 5.47187C10.9747 5.04825 11.4639 4.85066 11.8876 5.03055C13.2723 5.6186 14.381 6.72725 14.969 8.11199C15.1489 8.53562 14.9513 9.02487 14.5277 9.20479C14.1041 9.38462 13.6148 9.18704 13.4349 8.76345C13.0157 7.77614 12.2234 6.9839 11.2361 6.56463C10.8125 6.38474 10.6149 5.8955 10.7947 5.47187Z" fill="#ffffff"></path>
                      </g>
                      <defs>
                        <clipPath id="clip0_5825_4343">
                          <rect width="20" height="20" fill="white"></rect>
                        </clipPath>
                      </defs>
                    </svg>  
              </a>
              <a href="tel: ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                      <g clip-path="url(#clip0_5825_4343)">
                        <path d="M4.32688 1.17598C4.79912 1.27359 5.1752 1.59087 5.40887 2.01006L6.15321 3.34544C6.42738 3.83727 6.65811 4.25117 6.80878 4.61098C6.96862 4.99266 7.06355 5.36904 7.02016 5.78518C6.97676 6.20131 6.80622 6.55001 6.57107 6.8905C6.3494 7.21148 6.03823 7.56888 5.66848 7.99356L4.57431 9.25038C4.37824 9.47563 4.2802 9.58821 4.27124 9.72896C4.26228 9.86971 4.34263 9.98996 4.50333 10.2304C5.87299 12.2796 7.71894 14.1262 9.76983 15.497C10.0103 15.6577 10.1305 15.738 10.2712 15.7291C10.412 15.7201 10.5247 15.6221 10.7498 15.426L12.0067 14.3318C12.4314 13.962 12.7888 13.6509 13.1098 13.4292C13.4502 13.194 13.799 13.0235 14.2151 12.9801C14.6312 12.9367 15.0077 13.0317 15.3893 13.1915C15.7491 13.3422 16.163 13.5729 16.6547 13.847L17.9902 14.5915C18.4094 14.8251 18.7267 15.2012 18.8243 15.6734C18.9229 16.1505 18.7775 16.6302 18.4562 17.0244C17.2904 18.4547 15.4227 19.3654 13.4633 18.9701C12.259 18.7272 11.0707 18.3225 9.63342 17.4982C6.74558 15.842 4.15636 13.2514 2.50212 10.367C1.67786 8.92963 1.2731 7.74134 1.03015 6.53696C0.634898 4.5776 1.54559 2.70987 2.9759 1.54412C3.37009 1.22284 3.84971 1.07736 4.32688 1.17598Z" fill="#ffffff"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3062 1.54C11.4337 1.0978 11.8957 0.842779 12.3379 0.970388C15.5607 1.90041 18.099 4.43862 19.0292 7.66132C19.1567 8.1035 18.9017 8.56545 18.4596 8.69304C18.0174 8.8207 17.5554 8.5657 17.4278 8.1235C16.6565 5.45101 14.5483 3.34295 11.8757 2.57171C11.4336 2.4441 11.1786 1.98219 11.3062 1.54ZM10.7947 5.47187C10.9747 5.04825 11.4639 4.85066 11.8876 5.03055C13.2723 5.6186 14.381 6.72725 14.969 8.11199C15.1489 8.53562 14.9513 9.02487 14.5277 9.20479C14.1041 9.38462 13.6148 9.18704 13.4349 8.76345C13.0157 7.77614 12.2234 6.9839 11.2361 6.56463C10.8125 6.38474 10.6149 5.8955 10.7947 5.47187Z" fill="#ffffff"></path>
                      </g>
                      <defs>
                        <clipPath id="clip0_5825_4343">
                          <rect width="20" height="20" fill="white"></rect>
                        </clipPath>
                      </defs>
                    </svg> 
              </a>
            </li>
            <li>
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 384 512" fill="#fff" style="vertical-align: middle; margin-right: 6px;color:#fff !important;">
                  <path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67a24 24 0 0 1-39.464 0zM192 272a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/>
                </svg> 
               Raipur
              </a>
            </li>
            <li>
              <a href="mailto:contact@fixbudgethealthcare.com">
                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 512 512" fill="#13707f" style="vertical-align: middle; margin-right: 6px;">
                    <path d="M502.3 190.8 327.4 338.2c-15.9 13.1-39 13.1-54.9 0L9.7 190.8C3.9 186.1 0 179.1 0 171.5V80c0-26.5 21.5-48 48-48h416c26.5 0 48 21.5 48 48v91.5c0 7.6-3.9 14.6-9.7 19.3zM480 128l-192 160L96 128H480zM0 240.8l164.9 136.2c24.5 20.2 59.7 20.2 84.2 0L512 240.8V432c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V240.8z"/>
                  </svg> 
                  info@fixbudgethealthcare.com
              </a>
            </li>
          </ul>
          <div class="space20"></div>
          <ul class="social-links"> 
            <li><a href=" "><i class="fa-brands fa-facebook-f"></i></a></li>
            <li><a href=" "><i class="fa-brands fa-linkedin-in"></i></a></li>
            <li><a href=" "><i class="fa-brands fa-instagram"></i></a></li>
            <li><a href=" "><i class="fa-brands fa-youtube"></i></a></li>
          </ul>
        </div>
      </div>
    </div>

     
    <div class="col-lg-12">
      <div class="copyright-area">
        <a href="#">© Copyright <?= date('Y') ?> Fix Budget Health Care. All Rights Reserved.</a>
        <ul>
          <li><a href=" ">Sitemap</a></li> 
        </ul>
      </div>
    </div>
  </div>
</div>
<!--===== FOOTER AREA ENDS =======-->

<!--===== JS SCRIPT LINK =======-->
<script src="{{ asset('public/web/assets/js/plugins/bootstrap.min.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/fontawesome.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/aos.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/gsap.min.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/ScrollTrigger.min.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/Splitetext.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/SmoothScroll.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/sidebar.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/magnific-popup.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/mobilemenu.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/owlcarousel.min.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/nice-select.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/waypoints.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/slick-slider.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/circle-progress.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/swiper.js')}}"></script>
<script src="{{ asset('public/web/assets/js/plugins/counter.js')}}"></script>
<script src="{{ asset('public/web/assets/js/main.js')}}"></script>  

</body>
</html>
