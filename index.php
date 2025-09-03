<?php include('header.php') ?>

<style>
    /* --- Onload Popup Styles --- */
    .design-popup-overlay {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      width: 100vw; height: 100vh;
      background: rgba(0,0,0,0.45);
      z-index: 99999;
      display: none;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", Arial, sans-serif;
    }
    .design-popup-modal {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(216,177,100,0.18), 0 2px 8px rgba(0,0,0,0.08);
      display: flex;
      max-width: 800px;
      width: 95vw;
      overflow: hidden;
      position: relative;
    }
    .design-popup-left {
      background: linear-gradient(120deg, #fff 70%, #f9f6ef 100%);
      padding: 32px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-width: 320px;
      border-right: 1.5px solid #d8b16444;
    }
    .design-popup-img {
      width: 260px;
      height: 160px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 18px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    .design-popup-offer h3 {
      color: #d8b164;
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 8px;
      text-align: center;
    }
    .design-popup-discount {
      font-size: 1.1rem;
      font-weight: 700;
      color: #000;
      margin-bottom: 8px;
      text-align: center;
    }
    .design-popup-discount span {
      color: #d8b164;
      background: rgba(216,177,100,0.12);
      padding: 2px 8px;
      border-radius: 6px;
      margin: 0 2px;
    }
    .design-popup-desc {
      font-size: 1rem;
      color: #222;
      margin-bottom: 10px;
      text-align: center;
    }
    .design-popup-desc small {
      color: #d7263d;
      font-weight: 600;
    }
    .design-popup-features {
      list-style: none;
      padding: 0;
      margin: 0;
      margin-top: 10px;
      text-align: left;
    }
    .design-popup-features li {
      font-size: 0.98rem;
      color: #222;
      margin-bottom: 4px;
      padding-left: 18px;
      position: relative;
    }
    .design-popup-features li:before {
      content: '\\2022';
      color: #d8b164;
      position: absolute;
      left: 0;
      font-size: 1.2em;
    }
    .design-popup-right {
      flex: 1;
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      min-width: 320px;
    }
    .design-popup-right h2 {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 18px;
      color: #000;
    }
    .design-popup-right strong {
      color: #d8b164;
    }
    .design-popup-property-type {
      margin-bottom: 14px;
    }
    .design-popup-property-type label {
      font-size: 1rem;
      font-weight: 500;
      color: #222;
      margin-bottom: 6px;
      display: block;
    }
    .design-popup-btn-group {
      display: flex;
      gap: 8px;
      margin-top: 12px;
    }
    /* --- Modal Popup Property Type Radio Button Styles --- */
    .design-popup-btn {
      display: flex;
      align-items: center;
      cursor: pointer;
    }
    .design-popup-btn input[type="radio"] {
      display: none;
    }
    .design-popup-btn span {
      flex: 1;
      padding: 6px 10px;
      border-radius: 8px;
      border: 1px solid #d8b164;
      background: #f9f6ef;
      color: #000;
      font-size: 0.98rem;
      font-weight: 500;
      transition: background 0.2s, color 0.2s, border 0.2s;
    }
    .design-popup-btn input[type="radio"]:checked + span {
      background: #d8b164;
      color: #fff;
      border-color: #d8b164;
    }
    /* --- End Modal Popup Property Type Radio Button Styles --- */
    .design-popup-btn:hover, .design-popup-btn.active {
      background: #d8b164;
      color: #fff;
      border-color: #d8b164;
    }
    .design-popup-field {
      margin-bottom: 12px;
    }
    .design-popup-field label {
      font-size: 0.98rem;
      color: #222;
      font-weight: 500;
      margin-bottom: 4px;
      display: block;
    }
    .design-popup-field input,
    .design-popup-field select {
      width: 100%;
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid #d8b16444;
      font-size: 1rem;
      color: #222;
      background: #f9f9f9;
      margin-top: 2px;
      transition: border 0.2s;
    }
    .design-popup-field input:focus,
    .design-popup-field select:focus {
      border-color: #d8b164;
      outline: none;
    }
    .design-popup-checkbox {
      display: flex;
      align-items: center;
      margin-bottom: 14px;
      font-size: 0.95rem;
      color: #222;
    }
    .design-popup-checkbox input[type=\"checkbox\"] {
      accent-color: #d8b164;
      margin-right: 6px;
    }
    .design-popup-submit {
      background: #d8b164;
      color: #000;
      border: none;
      border-radius: 8px;
      padding: 10px 0;
      width: 100%;
      font-size: 1.08rem;
      font-weight: 600;
      box-shadow: 0 4px 16px rgba(216,177,100,0.12);
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .design-popup-submit:hover {
      background: #bfa14e;
      color: #fff;
    }
    .design-popup-terms {
      font-size: 0.85rem;
      color: #777;
      margin-top: 8px;
      text-align: center;
    }
    .design-popup-close {
      position: absolute;
      top: 18px;
      right: 18px;
      background: #fff;
      color: #d8b164;
      border: none;
      font-size: 1.5rem;
      font-weight: 500;
      border-radius: 50%;
      width: 38px;
      height: 38px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      transition: background 0.2s, color 0.2s;
      z-index: 10;
      line-height: 1.54;
    }
    .design-popup-close:hover {
      background: #d8b164;
      color: #fff;
    }
    .design-popup-left {
      background-size: cover;
      background-position: center;
    }
    @media (max-width: 700px) {
      .design-popup-modal {
        flex-direction: column;
        max-width: 98vw;
        min-width: 0;
      }
      .design-popup-left, .design-popup-right {
        min-width: 0;
        width: 100%;
        padding: 24px 12px;
      }
      .design-popup-left {
        width: 100%;
        height: 150px;
        background-position: bottom;
        background-size: cover;
        border-right: 0;
      }
      .design-popup-btn span {
        font-size: .8rem;
      }
      .design-popup-property-type label {
        display: flex;
        border-radius: 8px;
      }
      .design-popup-field label {
        display: none;
      }
      .design-popup-terms {
        margin-bottom: 0;
      }
      .design-popup-right h2 {
        margin-bottom: 8px;
        font-size: 1.2rem;
      }
    }

    /* --- Fade-in effect for design-popup --- */
    .design-popup-overlay {
      opacity: 0;
      transition: opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .design-popup-overlay.show {
      opacity: 1;
    }
    /* --- End Fade-in effect --- */
</style>

<div class="preloader">
  <div class="preloader-spinner">
    <div class="preloader-spinner-inner"></div>
   
  </div>
</div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="swiper hero-slider">
            <div class="swiper-wrapper">

                <?php foreach($banner as $v){?>
                <div class="swiper-slide" style="background-image: url('<?= base_url()?>uploads/banners/<?= $v['image']?>');">
                    <div class="hero-overlay"></div>
                    <div class="hero-content">
                        <h1 class="fade-in-up"><?= $v['title']?></h1>
                        <p class="fade-in-up" style="animation-delay: 0.3s;"><?= $v['description']?></p>
                        <div class="fade-in-up" style="animation-delay: 0.6s;">
                            <a href="<?= base_url()?>about" class="btn btn-primary me-2 btn-lg">Get Started</a>
                            <a href="<?= base_url()?>gallery" class="btn btn-outline-light btn-lg">Our Work</a>
                        </div>
                    </div>
                </div>
            <?php }?>
               
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>
    <style type="text/css">
        span{
            color: #d8b164;
    font-weight: 600;
    background: rgba(216, 177, 100, 0.1);
    padding: 2px 10px;
    border-radius: 8px;
    margin: 0 4px;
    font-size: 1.1em;
        }
    </style>

   <!-- About Section - Trendy Redesign -->
<section id="about" class="about-section section">
    <div class="container">

        <div class="row">
            <div class="col-lg-5">
                <div class="about-img">
                    <img src="<?= base_url()?>uploads/about_us/<?= $about['image']?>" alt="About Mega Modulars" class="img-fluid">
                    <div class="services-experience">
                
                <p>Since</p>
                <h3><?= $about['year']?></h3>
              </div>
                </div>


            </div>
            <div class="col-lg-7">
                <div class="about-content">
                    <h2 class="about-title"><?= $about['title']?></h2>
                    <p class="about-desc"><?= substr($about['description1'],0,350)?></p>
                    <ul class="about-list">
                          <?php
                        $desc = $about['description2'];
                        preg_match_all('/<li.*?>(.*?)<\/li>/is', $desc, $matches);

                        if (!empty($matches[1])) {
                            echo '<ul class="about-list">';
                            foreach ($matches[1] as $item) {
                                echo '<li><i class="fas fa-check-circle icon-check"></i> ' . $item . '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo $desc; // fallback
                        }
                        ?>
                    </ul>
                    <a href="<?= base_url()?>about" class="about-btn">Know More</a>
                </div>


            </div>
        </div>


    </div>
</section>


    <!-- What We Can Do For You Section -->
    <section id="services" class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">What We Can Do For You</h2>
                    <p class="mb-5">We offer comprehensive solutions to transform your living spaces with functionality and style.</p>
                </div>
            </div>
            <div class="row">

                <?php
                $i=1;
                foreach($we as $v){?>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <?php if($i==1){?>
                        <i class="fas fa-home"></i>
                    <?php }?>
                         <?php if($i==2){?>
                        <i class="fas fa-utensils"></i>
                    <?php }?>
                     <?php if($i==3){?>
                       <i class="fas fa-couch"></i>
                    <?php }?>
                        <h3><?= $v['title']?></h3>
                        <p><?= $v['description']?></p>
                    </div>
                </div>
            <?php $i++; }?>
                
            </div>
        </div>
    </section>

    <!-- Gallery Carousel Section -->
    <section id="gallery" class="gallery-section">
        <div class="">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">All Kind of Modular Furnitures</h2>
                    <p class="mb-2">Explore our wide range of modular furniture solutions for every space in your home.</p>
                </div>
            </div>
            <div class="swiper gallery-swiper">
                <div class="swiper-wrapper">

                    <?php foreach($furniture as $v){?>
                    <div class="swiper-slide">
                        <div class="gallery-card">
                            <img src="<?= base_url()?>uploads/furnitures/<?= $v['image']?>" alt="<?= $v['title']?>">
                            <div class="gallery-overlay">
                                <div class="gallery-title"><?= $v['title']?></div>
                                <div class="gallery-desc"><?= $v['description']?></div>
                            </div>
                        </div>
                    </div>
                <?php }?>
                    
                </div>
                <div class="swiper-pagination"></div>
                <!-- <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div> -->
            </div>
        </div>
    </section>




      <!-- Services Section -->
    <section class="section bg-white" id="services2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Our Services</h2>
                    <p class="mb-5">Comprehensive solutions for every space in your home</p>
                </div>
            </div>
            <div class="row">
                <?php 
                $i=1;
                foreach($service as $v){?>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <!-- <i class="fas fa-utensils"></i> -->
                        <?php if($i==1){?>
                        <img src="<?= base_url()?>web_assets/assets/images/icon-service1.png" class="service-card-icon" alt="">
                    <?php }?>
                         <?php if($i==2){?>
                        <img src="<?= base_url()?>web_assets/assets/images/icon-service2.png" class="service-card-icon" alt="">
                    <?php }?>
                     <?php if($i==3){?>
                        <img src="<?= base_url()?>web_assets/assets/images/icon-service3.png" class="service-card-icon" alt="">
                    <?php }?>
                     <?php if($i==4){?>
                        <img src="<?= base_url()?>web_assets/assets/images/icon-service4.png" class="service-card-icon" alt="">
                    <?php }?>

                        <h3><?= $v['title']?></h3>
                        <p><?= substr($v['description1'],0,100)?></p>
                    </div>
                </div>
            <?php $i++; }?>
              
            </div>
            <div class="col-12 text-center mt-5">
                <a class="btn btn-primary btn-lg" style="font-size: 16px; padding: 12px 20px;" href="<?= base_url()?>services">View All Services</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">What Our Clients Say</h2>
                    <p class="mb-5">Hear from our satisfied customers about their experience with Mega Modulars.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="swiper testimonial-slider">
                        <div class="swiper-wrapper">

                            <?php foreach($testimonial as $v){?>
                            <div class="swiper-slide">
                                <div class="testimonial-card text-center">
                                    <img src="<?= base_url()?>uploads/testimonials/<?= $v['image']?>" alt="Client" class="testimonial-img">
                                    <p class="testimonial-text">"<?= $v['description']?>"</p>
                                    <h5 class="testimonial-author"><?= $v['title']?></h5>
                                    <p class="testimonial-designation"><?= $v['designation']?></p>
                                </div>
                            </div>
                        <?php }?>
                         
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Counter Section -->
    <section class="counter-section text-center">
        <div class="container">
            <div class="row">

                <?php foreach($count as $v){?>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item">
                        <div class="counter-number" data-count="<?= $v['count']?>">0</div>
                        <div class="counter-text"><?= $v['title']?></div>
                    </div>
                </div>
            <?php }?>
               
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cta-section text-center">
                        <h2>Let's Design Your Dream Home</h2>
                        <p class="mb-4">Schedule a free consultation with our design experts today</p>
                        <!-- <a id="bookVisitBtn" href="#contact" class="btn btn-cta">Book A Free Site Visit</a> -->
                         <a class="btn btn-cta"  href="<?= base_url()?>contactus" >Book A Free Site Visit</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .error-message {
            color: red;
            font-size: 13px;
            margin-top: 4px;
            display: none;
        }

    </style>
<!-- Onload Popup -->
<div id="design-popup" class="design-popup-overlay">
    <div class="design-popup-modal">
        <div class="design-popup-left" id="design-popup-left-bg">
           
        </div>
        <div class="design-popup-right">
        <h2>Get a <strong>free design consultation</strong></h2>
        <form id="design-popup-form">
            <div class="design-popup-property-type">
                <label>Select Type</label>
                <div class="design-popup-btn-group">
                    <label class="design-popup-btn">
                        <input type="radio" name="design_type" value="modular design" style="display:none;">
                        <span>Modular Design</span>
                    </label>
                    <label class="design-popup-btn">
                        <input type="radio" name="design_type" value="full interior" style="display:none;">
                        <span>Full Interior</span>
                    </label>
                </div>
                <span class="error-message" id="error-design-type"></span>
            </div>

            <div class="design-popup-property-type">
                <label>Property type</label>
                <div class="design-popup-btn-group">
                    <label class="design-popup-btn"><input type="radio" name="property_type" value="1 BHK" style="display:none;"><span>1 BHK</span></label>
                    <label class="design-popup-btn"><input type="radio" name="property_type" value="2 BHK" style="display:none;"><span>2 BHK</span></label>
                    <label class="design-popup-btn"><input type="radio" name="property_type" value="3 BHK" style="display:none;"><span>3 BHK</span></label>
                    <label class="design-popup-btn"><input type="radio" name="property_type" value="4+ BHK / Duplex" style="display:none;"><span>4+ BHK / Duplex</span></label>
                </div>
                <span class="error-message" id="error-property-type"></span>
            </div>

            <div class="design-popup-field">
                <label for="property-location">Property Location <small>(Currently serving in Hyderabad only)</small></label>
                <input type="text" id="property-location" name="property_location">
                <span class="error-message" id="error-property-location"></span>
            </div>

            <div class="design-popup-field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name">
                <span class="error-message" id="error-name"></span>
            </div>

            <div class="design-popup-field">
                <label for="mobile">Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" placeholder="+91 Mobile Number">
                <span class="error-message" id="error-mobile"></span>
            </div>

            <div class="design-popup-checkbox">
                <input type="checkbox" id="whatsapp" name="whatsapp" checked>
                <label for="whatsapp">Yes, send me updates via WhatsApp.</label>
            </div>

            <button type="submit" class="design-popup-submit">Book a Free Consultation</button>
            <p class="design-popup-terms">By submitting, you consent to privacy policy and terms of use.</p>
        </form>

        </div>
        <button class="design-popup-close" id="design-popup-close">&times;</button>
    </div>
</div>

<?php include('footer.php') ?>

<script>
    // Show popup 10 seconds after page load with fade-in effect
    window.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            var popup = document.getElementById('design-popup');
            popup.style.display = 'flex';
            setTimeout(function() {
                if(!getCookie('popup_shown')){
                    popup.classList.add('show');
                }
                
            }, 50);
        }, 10000);
    });
    // Close popup
    document.getElementById('design-popup-close').onclick = function() {
        var popup = document.getElementById('design-popup');
        popup.classList.remove('show');
        setTimeout(function() {
            popup.style.display = 'none';
            setCookie('popup_shown', '1', 30);
        }, 600);
    };

    function getCookie(name){
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for(var i=0;i < ca.length;i++) {
            var c = ca[i];
            while (c.charAt(0)==' ') c = c.substring(1,c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
        }
        return null;
    }

    function setCookie(name, value, days){
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days*24*60*60*1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

   
    // Prevent form submit (demo only)
    // document.getElementById('design-popup-form').onsubmit = function(e) {
    //     e.preventDefault();


    //     alert('Thank you! We will contact you soon.');
    //     document.getElementById('design-popup').style.display = 'none';
    // };
    </script>
    <script>
        $('#design-popup-form').on('submit', function(e){
            e.preventDefault();

            // Clear previous error messages
            $('.error-message').hide().text('');

            let designType = $('input[name="design_type"]:checked').val();
            let propertyType = $('input[name="property_type"]:checked').val();
            let propertyLocation = $('#property-location').val().trim();
            let name = $('#name').val().trim();
            let mobile = $('#mobile').val().trim();
            let whatsapp = $('#whatsapp').is(':checked') ? 'yes' : 'no';
            let isValid = true;

            // Validation
            if(!designType){
                $('#error-design-type').text('Please select a design type.').show();
                isValid = false;
            }
            if(!propertyType){
                $('#error-property-type').text('Please select a property type.').show();
                isValid = false;
            }
            if(propertyLocation === ''){
                $('#error-property-location').text('Please enter property location.').show();
                isValid = false;
            }
            if(name === ''){
                $('#error-name').text('Please enter your name.').show();
                isValid = false;
            }
            if(!/^[6-9]\d{9}$/.test(mobile)){
                $('#error-mobile').text('Please enter a valid 10-digit mobile number.').show();
                isValid = false;
            }

            if(!isValid) return;

            // Send AJAX request 
            $.ajax({
                url: '<?=site_url()?>home/submit_consultation', // Change to your backend script
                type: 'POST',
                data: {
                    design_type: designType,
                    property_type: propertyType,
                    property_location: propertyLocation,
                    name: name,
                    mobile: mobile,
                    whatsapp: whatsapp,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                beforeSend: function(){
                    $('.design-popup-submit').text('Submitting...');
                },
                success: function(response){
                    $('#design-popup-form')[0].reset();
                    $('.design-popup-submit').text('Book a Free Consultation');
                    $('#design-popup').hide();
                    alert('Thank you! We will contact you soon.');
                },
                error: function(){
                    $('.design-popup-submit').text('Book a Free Consultation');
                    alert('Something went wrong. Please try again.');
                }
            });
        });
        </script>



<script>
  // Inline JS to handle background swap
  (function() {
    var bgDiv = document.getElementById("design-popup-left-bg");
    function setBG() {
      if (window.innerWidth <= 768) {
        bgDiv.style.backgroundImage = "url('<?=site_url()?>assets/img/popup-img2.jpg')";
      } else {
        bgDiv.style.backgroundImage = "url('<?=site_url()?>assets/img/popup-img.jpg')";
      }
    }
    setBG();
    window.addEventListener("resize", setBG);
  })();
</script>