@include('layouts.web.header')

<!-- Page content here -->
<!--===== HERO AREA STARTS =======-->
@if(isset($ad_list) && $ad_list->count())
  <div
    class="hero4-section-area"
    style="
      background-image: url('{{ asset('public/web/assets/img/all-images/bg/bg3.png') }}');
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
    "
  >         
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
      
      <!-- Carousel Indicators (Dots) -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>

      <!-- Carousel Images -->
      <div class="carousel-inner">
        @foreach($ad_list as $index => $ad)
            @if($ad->photo)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <img src="{{ asset('public/'.$ad->photo) }}"
                         class="d-block w-100"
                         alt="{{ $ad->ad_name }}"
                         style="max-height:350px;object-fit:cover;">

                    
                </div>
            @endif
        @endforeach
      </div>

      <!-- Navigation Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
@endif
    <!--===== HERO AREA ENDS =======-->


    <!--===== ABOUT AREA STARTS =======-->
    <div class="about4-section-area sp5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-5">
            <div class="about-images-area"> 
                <img src="{{ asset('public/web/assets/img/about/about_us.jpg') }}" alt="Fix Budget Health Care" />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="about4-heading heading4">
              <h5
                class="vl-section-subtitle"
                data-aos="fade-left"
                data-aos-duration="800"
              >
               Fix Budget Health Care  <span> | </span>About Us 
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="13"
                  height="8"
                  viewBox="0 0 13 8"
                  fill="none"
                >
                  <path
                    d="M0.667969 4.00033H11.049M8.00137 7.33366L11.3346 4.00033L8.0013 0.666992"
                    stroke="#02015A"
                    stroke-width="1.5"
                  />
                </svg>
              </h5>
              <div class="space24"></div>
              <h4 class="vl-section-title text-anime-style-3">
                Smart Health Care Advice
              </h4>
              <div class="space24"></div>
              <p data-aos="fade-left" data-aos-duration="900" class="text-justify">
                
                <h2>हम आपके साथ हैं – हर कदम पर, शुरुआत से लेकर इलाज पूरा होने तक।</h2>
                <p class="text-start pb-2">Fix Budget Health Care एक सेवा-आधारित सामाजिक पहल है, जिसका उद्देश्य छत्तीसगढ़ के आम लोगों को इलाज के दौरान आने वाली परेशानियों से मुक्ति दिलाना है। यह कोई कंपनी नहीं बल्कि एक जनसेवा अभियान है, जहाँ हम बिना किसी शुल्क के मरीजों की मदद करते हैं।.</p>
                <p class="text-start pb-3">हम समझते हैं कि जब कोई आम आदमी बीमार होता है, तो वह न सिर्फ बीमारी से लड़ता है, बल्कि अस्पतालों की लूट, बिलिंग की पारदर्शिता की कमी, दलालों की ठगी और इलाज के सही निर्णय न ले पाने जैसी कई परेशानियों से जूझता है।</p>
                <p class="text-start pb-3">Fix Budget Health Care इन सभी समस्याओं का समाधान बनकर खड़ा है।</p>
              </p>
 

              <div class="m-list-area">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <ul class="m-list">
                            <li><img src="{{ asset('public/web/assets/img/icons/check10.svg')}}" alt=""> मरीज और उसके परिवार को सही जानकारी देना कि कहाँ जाएँ, क्या करें</li>
                            <li><img src="{{ asset('public/web/assets/img/icons/check10.svg')}}" alt=""> सही अस्पताल तक पहुँच बनाना</li>

                            <li><img src="{{ asset('public/web/assets/img/icons/check10.svg')}}" alt=""> इलाज से पहले संभावित खर्च की जानकारी देना</li>
                            <li><img src="{{ asset('public/web/assets/img/icons/check10.svg')}}" alt=""> इलाज के दौरान कोई छुपा खर्च न हो यह सुनिश्चित करना</li>

                            <li><img src="{{ asset('public/web/assets/img/icons/check10.svg')}}" alt=""> दलालों और एजेंटों से मरीज को बचाना</li>
                            <li><img src="{{ asset('public/web/assets/img/icons/check10.svg')}}" alt=""> इलाज की हर प्रक्रिया को पारदर्शी और समझने योग्य बनाना</li>
                        </ul>
                    </div>

                    
                </div>
            </div>
              
            </div>
          </div>
        </div>  
      </div>
    </div>

    <div class="team4-section-area sp2 d-none">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 m-auto">
            <div class="heading4 text-center space-margin60">
              <h5 class="vl-section-subtitle">
               Achievements
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="13"
                  height="8"
                  viewBox="0 0 13 8"
                  fill="none"
                >
                  <path
                    d="M0.667969 4.00033H11.049M8.00137 7.33366L11.3346 4.00033L8.0013 0.666992"
                    stroke="#02015A"
                    stroke-width="1.5"
                  />
                </svg>
              </h5>
              <div class="space24"></div>
              <h2 class="vl-section-title text-anime-style-3">
                Excellence That Speaks Through Our Achievements
              </h2>
            </div>
          </div>
        </div>

          <div class="row g-4 mt-2">
            <div class="col-md-4 col-6">
                <div class="stats-card" data-aos="fade-up" data-aos-duration="1000">
                    <h2><span class="counter"> </span>+</h2>
                    <p>Satisfied Patients</p>
                </div>
            </div>

            <div class="col-md-4 col-6">
                <div class="stats-card" data-aos="fade-up" data-aos-duration="1100">
                    <h2><span class="counter"> </span>+</h2>
                    <p>Joint Replacements</p>
                </div>
            </div>

            <div class="col-md-4 col-6">
                <div class="stats-card" data-aos="fade-up" data-aos-duration="1200">
                    <h2><span class="counter"> </span>+</h2>
                    <p>Spine Surgeries</p>
                </div>
            </div>

            <div class="col-md-4 col-6">
                <div class="stats-card" data-aos="fade-up" data-aos-duration="1300">
                    <h2><span class="counter"> </span>+</h2>
                    <p>Accidental & Trauma Cases</p>
                </div>
            </div>

            <div class="col-md-4 col-6">
                <div class="stats-card" data-aos="fade-up" data-aos-duration="1400">
                    <h2><span class="counter"> </span>+</h2>
                    <p>Years of Legacy</p>
                </div>
            </div>

            <div class="col-md-4 col-6">
                <div class="stats-card" data-aos="fade-up" data-aos-duration="1500">
                    <h2><span class="counter"> </span>+</h2>
                    <p>OPD Consultations Monthly</p>
                </div>
            </div>
        </div>
      </div>
    </div>

    <div class="vl-blog-4-area sp10">
          <div class="container">
            <div class="row">
              <div class="col-lg-5 m-auto">
                <div
                  class="vl-blog-1-section-box heading4 text-center space-margin60"
                >
                  <h5 class="vl-section-subtitle">
                    Frequently Asked Questions
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="13"
                      height="8"
                      viewBox="0 0 13 8"
                      fill="none"
                    >
                      <path
                        d="M0.667969 4.00033H11.049M8.00137 7.33366L11.3346 4.00033L8.0013 0.666992"
                        stroke="#02015A"
                        stroke-width="1.5"
                      />
                    </svg>
                  </h5>
                  <div class="space24"></div>
                  <h3 class="vl-section-title text-anime-style-3">Got Questions? We Have Answers!</h3>
                </div>
              </div>
            </div>

        <div class="accordion-area">
          <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h4 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                     Fix Budget क्या है?
                  </button>
                </h4>
                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample" style="">
                  <div class="accordion-body">
                    <p>यह एक सामाजिक सेवा मंच है जो बिना शुल्क लिए मरीजों को इलाज की सही जानकारी और फिक्स रेट में इलाज की सुविधा देता है।</p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h4 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    इलाज में क्या-क्या शामिल है?
                  </button>
                </h4>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample" style="">
                  <div class="accordion-body">
                      <p>अस्पताल का चार्ज, डॉक्टर फीस, बेड चार्ज, ऑपरेशन चार्ज – सब तय रेट में शामिल होंगे। दवाइयों और जांच पर छूट दी जाएगी।</p>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h4 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                     क्या यह अस्पताल है? 
                  </button>
                </h4>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                      <p>नहीं, हम कोई अस्पताल नहीं हैं। हम मरीज और अच्छे अस्पतालों के बीच एक सेवा भावना से भरा हुआ सेतु हैं।</p>
                  </div>
                </div>
              </div> 
            </div>
        </div>
      </div>
    </div>
   

    

    <!--===== SERVICE AREA STARTS =======-->
    <div class="service-benefites-section-area sp10">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 m-auto">
            <div class="heading4 text-center space-margin60">
              <h5 class="vl-section-subtitle">
               Fix Budget Health Care <span> | </span> Why Choose Us
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="13"
                  height="8"
                  viewBox="0 0 13 8"
                  fill="none"
                >
                  <path
                    d="M0.667969 4.00033H11.049M8.00137 7.33366L11.3346 4.00033L8.0013 0.666992"
                    stroke="#02015A"
                    stroke-width="1.5"
                  />
                </svg>
              </h5>
              <div class="space24"></div>
              <h3 class="vl-section-title text-anime-style-3">
                Your Premier Choice for Exceptional Healthcare
              </h3>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <div class="benefites-box">
              <div class="star">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  class="keyframe5"
                  width="75"
                  height="80"
                  viewBox="0 0 75 80"
                  fill="none"
                >
                  <path
                    d="M74.0861 24.6187L68.8392 15.3742C68.5025 14.7708 68.0485 14.2406 67.5038 13.8147C66.9591 13.3888 66.3346 13.0757 65.6671 12.8939C64.9995 12.7121 64.3023 12.6651 63.6164 12.7559C62.9304 12.8466 62.2696 13.0731 61.6725 13.4222L48.0834 21.5111V5.33333C48.0957 3.9317 47.55 2.58254 46.5661 1.58243C45.5822 0.582328 44.2407 0.0131427 42.8366 0H31.9582C30.554 0.0131427 29.2125 0.582328 28.2286 1.58243C27.2448 2.58254 26.699 3.9317 26.7113 5.33333V21.5111L13.1116 13.4293C12.5145 13.0803 11.8536 12.8537 11.1677 12.763C10.4817 12.6723 9.78452 12.7192 9.11698 12.901C8.44944 13.0828 7.82499 13.3959 7.28027 13.8218C6.73555 14.2477 6.28152 14.7779 5.94482 15.3813L0.708663 24.6187C0.010396 25.8424 -0.17966 27.2905 0.179256 28.6524C0.538172 30.0143 1.41748 31.1817 2.62859 31.904L16.4136 40L2.62146 48.096C1.41156 48.8195 0.533753 49.9873 0.176194 51.3492C-0.181366 52.711 0.0097817 54.1585 0.708663 55.3813L5.95194 64.6258C6.28864 65.2292 6.74267 65.7594 7.28739 66.1853C7.83212 66.6112 8.45656 66.9243 9.1241 67.1061C9.79165 67.2879 10.4888 67.3348 11.1748 67.2441C11.8607 67.1534 12.5216 66.9268 13.1187 66.5778L26.7113 58.4889V74.6667C26.7207 76.0783 27.2866 77.4294 28.2866 78.4276C29.2866 79.4258 30.6402 79.9907 32.0544 80H42.7404C44.1546 79.9907 45.5082 79.4258 46.5082 78.4276C47.5081 77.4294 48.0741 76.0783 48.0834 74.6667V58.4889L61.6832 66.5849C62.2802 66.934 62.9411 67.1605 63.6271 67.2512C64.313 67.342 65.0102 67.295 65.6778 67.1132C66.3453 66.9314 66.9698 66.6184 67.5145 66.1924C68.0592 65.7665 68.5132 65.2363 68.8499 64.6329L74.0968 55.3884C74.795 54.1647 74.9851 52.7166 74.6262 51.3547C74.2673 49.9928 73.388 48.8254 72.1768 48.1031L58.3847 40L72.1768 31.904C73.3861 31.1799 74.2632 30.0118 74.6201 28.65C74.977 27.2882 74.7853 25.8411 74.0861 24.6187Z"
                    fill="#ECE8FF"
                  />
                </svg>
              </div>
              <div class="row">
                <div
                  class="col-lg-6 col-md-6"
                  data-aos="fade-up"
                  data-aos-duration="900"
                >
                  <div class="benefites-widget-boxarea">
                    <div class="icons">
                      <img src="public/web/assets/img/icons/hero-icon3.svg" alt="" />
                    </div>
                    <div class="content-area">
                      <a href="service-single.html" class="title"
                        >Compassionate Care</a
                      >
                      <div class="space16"></div>
                      <p>
                        Our team prioritizes compassionate and personalized
                        care, ensuring that every patient feels valued and
                        heard.
                      </p>
                      <div class="space28"></div>
                      <a href="#" class="readmore"
                        >Learn More
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          viewBox="0 0 16 16"
                          fill="none"
                        >
                          <g clip-path="url(#clip0_5927_10791)">
                            <path
                              fill-rule="evenodd"
                              clip-rule="evenodd"
                              d="M7.99992 0.833008C4.04188 0.833008 0.833252 4.04163 0.833252 7.99967C0.833252 11.9577 4.04188 15.1663 7.99992 15.1663C11.958 15.1663 15.1666 11.9577 15.1666 7.99967C15.1666 4.04163 11.958 0.833008 7.99992 0.833008ZM7.33325 5.33301C7.06359 5.33301 6.82052 5.49543 6.71732 5.74455C6.61415 5.99367 6.67119 6.28042 6.86185 6.47108L7.72379 7.33301L5.52851 9.52827C5.26817 9.78861 5.26817 10.2107 5.52851 10.4711C5.78887 10.7314 6.21097 10.7314 6.47133 10.4711L8.66659 8.27581L9.52852 9.13774C9.71919 9.32841 10.0059 9.38547 10.2551 9.28227C10.5042 9.17907 10.6666 8.93601 10.6666 8.66634V5.99967C10.6666 5.63149 10.3681 5.33301 9.99992 5.33301H7.33325Z"
                              fill="#02015A"
                            />
                          </g>
                          <defs>
                            <clipPath id="clip0_5927_10791">
                              <rect width="16" height="16" fill="white" />
                            </clipPath>
                          </defs></svg
                      ></a>
                    </div>
                  </div>
                </div>

                <div
                  class="col-lg-6 col-md-6"
                  data-aos="fade-up"
                  data-aos-duration="1000"
                >
                  <div class="benefites-widget-boxarea">
                    <div class="icons">
                      <img src="public/web/assets/img/icons/hero-icon4.svg" alt="" />
                    </div>
                    <div class="content-area">
                      <a href="service-single.html" class="title"
                        >Experienced Professionals</a
                      >
                      <div class="space16"></div>
                      <p>
                        With years of experience and expertise, our medical
                        professionals are dedicated to delivering the highest
                        standard of care.
                      </p>
                      <div class="space28"></div>
                      <a href="#" class="readmore"
                        >Learn More
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          viewBox="0 0 16 16"
                          fill="none"
                        >
                          <g clip-path="url(#clip0_5927_10791)">
                            <path
                              fill-rule="evenodd"
                              clip-rule="evenodd"
                              d="M7.99992 0.833008C4.04188 0.833008 0.833252 4.04163 0.833252 7.99967C0.833252 11.9577 4.04188 15.1663 7.99992 15.1663C11.958 15.1663 15.1666 11.9577 15.1666 7.99967C15.1666 4.04163 11.958 0.833008 7.99992 0.833008ZM7.33325 5.33301C7.06359 5.33301 6.82052 5.49543 6.71732 5.74455C6.61415 5.99367 6.67119 6.28042 6.86185 6.47108L7.72379 7.33301L5.52851 9.52827C5.26817 9.78861 5.26817 10.2107 5.52851 10.4711C5.78887 10.7314 6.21097 10.7314 6.47133 10.4711L8.66659 8.27581L9.52852 9.13774C9.71919 9.32841 10.0059 9.38547 10.2551 9.28227C10.5042 9.17907 10.6666 8.93601 10.6666 8.66634V5.99967C10.6666 5.63149 10.3681 5.33301 9.99992 5.33301H7.33325Z"
                              fill="#02015A"
                            />
                          </g>
                          <defs>
                            <clipPath id="clip0_5927_10791b">
                              <rect width="16" height="16" fill="white" />
                            </clipPath>
                          </defs></svg
                      ></a>
                    </div>
                  </div>
                </div>

                <div
                  class="col-lg-6 col-md-6"
                  data-aos="fade-up"
                  data-aos-duration="1100"
                >
                  <div class="benefites-widget-boxarea">
                    <div class="icons">
                      <img src="public/web/assets/img/icons/hero-icon2.svg" alt="" />
                    </div>
                    <div class="content-area">
                      <a href="service-single.html" class="title"
                        >Patient-Centered Approach</a
                      >
                      <div class="space16"></div>
                      <p>
                        Patient-Centered Approach Your health and well-being are
                        our top priorities, and we are to partnering with you on
                        your healthcare journey.
                      </p>
                      <div class="space28"></div>
                      <a href="#" class="readmore"
                        >Learn More
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          viewBox="0 0 16 16"
                          fill="none"
                        >
                          <g clip-path="url(#clip0_5927_10791)">
                            <path
                              fill-rule="evenodd"
                              clip-rule="evenodd"
                              d="M7.99992 0.833008C4.04188 0.833008 0.833252 4.04163 0.833252 7.99967C0.833252 11.9577 4.04188 15.1663 7.99992 15.1663C11.958 15.1663 15.1666 11.9577 15.1666 7.99967C15.1666 4.04163 11.958 0.833008 7.99992 0.833008ZM7.33325 5.33301C7.06359 5.33301 6.82052 5.49543 6.71732 5.74455C6.61415 5.99367 6.67119 6.28042 6.86185 6.47108L7.72379 7.33301L5.52851 9.52827C5.26817 9.78861 5.26817 10.2107 5.52851 10.4711C5.78887 10.7314 6.21097 10.7314 6.47133 10.4711L8.66659 8.27581L9.52852 9.13774C9.71919 9.32841 10.0059 9.38547 10.2551 9.28227C10.5042 9.17907 10.6666 8.93601 10.6666 8.66634V5.99967C10.6666 5.63149 10.3681 5.33301 9.99992 5.33301H7.33325Z"
                              fill="#02015A"
                            />
                          </g>
                          <defs>
                            <clipPath id="clip0_5927_10791c">
                              <rect width="16" height="16" fill="white" />
                            </clipPath>
                          </defs></svg
                      ></a>
                    </div>
                  </div>
                </div>

                <div
                  class="col-lg-6 col-md-6"
                  data-aos="fade-up"
                  data-aos-duration="1200"
                >
                  <div class="benefites-widget-boxarea">
                    <div class="icons">
                      <img src="public/web/assets/img/icons/hero-icon1.svg" alt="" />
                    </div>
                    <div class="content-area">
                      <a href="service-single.html" class="title"
                        >Advanced Technology</a
                      >
                      <div class="space16"></div>
                      <p>
                        We utilize cutting-edge technology and medical
                        advancements to provide accurate diagnoses and effective
                        treatments.
                      </p>
                      <div class="space28"></div>
                      <a href="#" class="readmore"
                        >Learn More
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          viewBox="0 0 16 16"
                          fill="none"
                        >
                          <g clip-path="url(#clip0_5927_10791)">
                            <path
                              fill-rule="evenodd"
                              clip-rule="evenodd"
                              d="M7.99992 0.833008C4.04188 0.833008 0.833252 4.04163 0.833252 7.99967C0.833252 11.9577 4.04188 15.1663 7.99992 15.1663C11.958 15.1663 15.1666 11.9577 15.1666 7.99967C15.1666 4.04163 11.958 0.833008 7.99992 0.833008ZM7.33325 5.33301C7.06359 5.33301 6.82052 5.49543 6.71732 5.74455C6.61415 5.99367 6.67119 6.28042 6.86185 6.47108L7.72379 7.33301L5.52851 9.52827C5.26817 9.78861 5.26817 10.2107 5.52851 10.4711C5.78887 10.7314 6.21097 10.7314 6.47133 10.4711L8.66659 8.27581L9.52852 9.13774C9.71919 9.32841 10.0059 9.38547 10.2551 9.28227C10.5042 9.17907 10.6666 8.93601 10.6666 8.66634V5.99967C10.6666 5.63149 10.3681 5.33301 9.99992 5.33301H7.33325Z"
                              fill="#02015A"
                            />
                          </g>
                          <defs>
                            <clipPath id="clip0_5927_10791d">
                              <rect width="16" height="16" fill="white" />
                            </clipPath>
                          </defs></svg
                      ></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--===== SERVICE AREA ENDS =======-->

 
   

    <!--===== BLOG AREA STARTS =======-->
    <div class="vl-blog-4-area sp10">
      <div class="container">
        <div class="row">
          <div class="col-lg-5 m-auto">
            <div
              class="vl-blog-1-section-box heading4 text-center space-margin60"
            >
              <h5 class="vl-section-subtitle">
               Fix Budget Health Care <span> | </span>Our Blogs
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="13"
                  height="8"
                  viewBox="0 0 13 8"
                  fill="none"
                >
                  <path
                    d="M0.667969 4.00033H11.049M8.00137 7.33366L11.3346 4.00033L8.0013 0.666992"
                    stroke="#02015A"
                    stroke-width="1.5"
                  />
                </svg>
              </h5>
              <div class="space24"></div>
              <h2 class="vl-section-title text-anime-style-3">From Our Blog</h2>
            </div>
          </div>
        </div>
        <div class="row">
        @forelse($blog_list as $blog)
          <div
            class="col-lg-4 col-md-6"
            data-aos="fade-left"
            data-aos-duration="900"
          >
            <div class="vl-blog-1-item">
              <div class="vl-blog-1-thumb image-anime">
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
              <div class="vl-blog-1-content">
                <div class="vl-blog-meta">
                  <ul>
                    <li>
                      <a href="#">Articles</a>
                    </li>
                  </ul>
                </div>
                <div class="space16"></div>
                <h4 class="vl-blog-1-title">
                    <a href="{{ url('blog/'.$blog->slug) }}">
                        <h3 class="my-3 fs-5">
                            {{ \Illuminate\Support\Str::limit($blog->title, 60) }}
                        </h3>
                    </a>
                </h4>
                <div class="space28"></div>
                <div class="vl-blog-1-icon">
                  <a href="{{ url('blog/'.$blog->slug) }}" class="learnmore"
                    >Read More<svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="16"
                      height="16"
                      viewBox="0 0 16 16"
                      fill="none"
                    >
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M7.99992 0.833496C4.04188 0.833496 0.833252 4.04212 0.833252 8.00016C0.833252 11.9582 4.04188 15.1668 7.99992 15.1668C11.958 15.1668 15.1666 11.9582 15.1666 8.00016C15.1666 4.04212 11.958 0.833496 7.99992 0.833496ZM7.33325 5.3335C7.06359 5.3335 6.82052 5.49592 6.71732 5.74504C6.61415 5.99416 6.67119 6.2809 6.86185 6.47157L7.72379 7.3335L5.52851 9.52876C5.26817 9.7891 5.26817 10.2112 5.52851 10.4716C5.78887 10.7319 6.21097 10.7319 6.47133 10.4716L8.66659 8.2763L9.52852 9.13823C9.71919 9.3289 10.0059 9.38596 10.2551 9.28276C10.5042 9.17956 10.6666 8.9365 10.6666 8.66683V6.00016C10.6666 5.63198 10.3681 5.3335 9.99992 5.3335H7.33325Z"
                        fill="#02015A"
                      /></svg
                  ></a>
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
      <div class="col-lg-12">
            <div class="space40"></div>
            <div class="btn-area1 text-center">
              <a href="{{ route('web.bloglist') }}" class="vl-btn4"
                >View More
                <span
                  ><svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="22"
                    height="22"
                    viewBox="0 0 22 22"
                    fill="none"
                  >
                    <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M11 0.25C5.06294 0.25 0.25 5.06294 0.25 11C0.25 16.9371 5.06294 21.75 11 21.75C16.9371 21.75 21.75 16.9371 21.75 11C21.75 5.06294 16.9371 0.25 11 0.25ZM10 7C9.5955 7 9.2309 7.24364 9.0761 7.61732C8.92134 7.99099 9.0069 8.42111 9.2929 8.70711L10.5858 10L7.29289 13.2929C6.90237 13.6834 6.90237 14.3166 7.29289 14.7071C7.68342 15.0976 8.31658 15.0976 8.70711 14.7071L12 11.4142L13.2929 12.7071C13.5789 12.9931 14.009 13.0787 14.3827 12.9239C14.7564 12.7691 15 12.4045 15 12V8C15 7.44772 14.5523 7 14 7H10Z"
                      fill="white"
                    /></svg
                ></span>
              </a>
            </div>
          </div>
      </div>
    </div>
    <!--===== BLOG AREA ENDS =======-->
 
    <!--===== CTA AREA ENDS =======-->
  @include('layouts.web.footer')