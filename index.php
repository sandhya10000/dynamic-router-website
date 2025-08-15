<?php
include('header.php');
?>

	<!-- Breadcrumbs -->
	<!--	<div class="breadcrumbs overlay">-->
	<!--		<div class="container">-->
	<!--			<div class="bread-inner">-->
	<!--				<div class="row">-->
	<!--					<div class="col-12">-->
	<!--						<h2>Home</h2>-->
	<!--						<ul class="bread-list">-->
	<!--							<li><a href="index.php">Home</a></li>-->
								
	<!--						</ul>-->
	<!--					</div>-->
	<!--				</div>-->
	<!--			</div>-->
	<!--		</div>-->
	<!--	</div>-->
		<!-- End Breadcrumbs -->
		
		<!-- Slider Area -->
		 <!--<div>-->
			<!--<img src="img2/slider2.jpeg" alt="#" class="img-fluid w-100">-->
			
		 <!--</div>-->
		 <!-- Carousel -->
<!-- Carousel with Fade Effect -->
<div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img2/slider2.jpeg" class="d-block w-100 blurred-image" alt="Slide 1">
      <div class="carousel-caption d-none d-md-block">
        <h2 class=''>Welcome to Dynamic Sorter.</h2>
        <p>Dynamic Sorter Services Pvt Ltd. was started its journey on 1st June 2024.</p>
        <a href="service.php" class="btn btn-primary">Read More</a>
      </div>
    </div>
    <!-- Add more slides here -->
    <div class="carousel-item">
      <img src="img2/mac5.jpeg" class="d-block w-100 blurred-image" alt="Slide 2">
      <div class="carousel-caption d-none d-md-block" >
        <h2 style='white'>Welcome to Dynamic Sorter.</h2>
        <p>Dynamic Sorter Services Pvt Ltd. was started its journey on 1st June 2024.</p>
        <a href="service.php" class="btn btn-primary">Read More</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="img2/mac8.jpeg" class="d-block w-100 blurred-image" alt="Slide 3">
      <div class="carousel-caption d-none d-md-block">
        <h2>Welcome to Dynamic Sorter.</h2>
        <p>Dynamic Sorter Services Pvt Ltd. was started its journey on 1st June 2024.</p>
        <a href="service.php" class="btn btn-primary">Read More</a>
      </div>
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>

<style>

  .blurred-image {
    filter: blur(1px); /* Adjust the blur intensity */
  }
  .carousel-caption h2 {
    font-size: 2rem;
    font-weight: bold;
    color: #ffffff; /* Change this to your desired color */
  }


  .carousel-caption p {
    font-size: 1.2rem;
    color: #f8f9fa; /* Change this to your desired color */
  }

  .carousel-caption a.btn {
    margin-top: 10px;
  }
  ul.list {
  list-style: none;
  padding: 0;
  margin: 0;
}

ul.list li {
  display: flex;
  align-items: center;
  margin-bottom: 8px;
  font-size: 16px;
}

ul.list li i {
  margin-right: 10px;
  color: #0A1F44; /* optional color for icon */
}

</style>


		

		<section class="slider" style="display: none;">
			<!-- <div class="hero-slider"> -->
				<div class="hero-sliders">
				<!-- Start Single Slider -->
				<div class="single-slider" style="background-image:url('img2/slider2.jpeg')">
					<div class="container">
						<div class="row">
							<div class="col-lg-12">
								<div class="text">
									<!-- <h1>We Provide <span>Medical</span> Services That You Can <span>Trust!</span></h1>
									<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed nisl pellentesque, faucibus libero eu, gravida quam. </p>
									<div class="button">
										<a href="#" class="btn">Get Appointment</a>
										<a href="#" class="btn primary">Learn More</a>
									</div> -->
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- End Single Slider -->
				<!-- Start Single Slider -->
				<!-- <div class="single-slider" style="background-image:url('img/slider.jpg')">
					<div class="container">
						<div class="row">
							<div class="col-lg-7">
								<div class="text">
									<h1>We Provide <span>Medical</span> Services That You Can <span>Trust!</span></h1>
									<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed nisl pellentesque, faucibus libero eu, gravida quam. </p>
									<div class="button">
										<a href="#" class="btn">Get Appointment</a>
										<a href="#" class="btn primary">About Us</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div> -->
				<!-- Start End Slider -->
				<!-- Start Single Slider -->
				<!-- <div class="single-slider" style="background-image:url('img/slider3.jpg')">
					<div class="container">
						<div class="row">
							<div class="col-lg-7">
								<div class="text">
									<h1>We Provide <span>Medical</span> Services That You Can <span>Trust!</span></h1>
									<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed nisl pellentesque, faucibus libero eu, gravida quam. </p>
									<div class="button">
										<a href="#" class="btn">Get Appointment</a>
										<a href="#" class="btn primary">Conatct Now</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				End Single Slider -->
			</div>
		</section>
		<!--/ End Slider Area -->
		
		<!-- Start Schedule Area -->
		<section class="schedule" style="display: none;">
			<div class="container">
				<div class="schedule-inner">
					<div class="row">
						<div class="col-lg-4 col-md-6 col-12 ">
							<!-- single-schedule -->
							<!-- <div class="single-schedule first">
								<div class="inner">
									<div class="icon">
										<i class="fa fa-ambulance"></i>
									</div>
									<div class="single-content">
										<span>Lorem Amet</span>
										<h4>Emergency Cases</h4>
										<p>Lorem ipsum sit amet consectetur adipiscing elit. Vivamus et erat in lacus convallis sodales.</p>
										<a href="#">LEARN MORE<i class="fa fa-long-arrow-right"></i></a>
									</div>
								</div>
							</div> -->
						</div>
						<div class="col-lg-4 col-md-6 col-12">
							<!-- single-schedule -->
							<div class="single-schedule middle">
								<!-- <div class="inner">
									<div class="icon">
										<i class="icofont-prescription"></i>
									</div>
									<div class="single-content">
										<span>Fusce Porttitor</span>
										<h4>Doctors Timetable</h4>
										<p>Lorem ipsum sit amet consectetur adipiscing elit. Vivamus et erat in lacus convallis sodales.</p>
										<a href="#">LEARN MORE<i class="fa fa-long-arrow-right"></i></a>
									</div>
								</div> -->
							</div>
						</div>
						<div class="col-lg-4 col-md-12 col-12">
							<!-- single-schedule -->
							<div class="single-schedule last">
								<!-- <div class="inner">
									<div class="icon">
										<i class="icofont-ui-clock"></i>
									</div>
									<div class="single-content">
										<span>Donec luctus</span>
										<h4>Opening Hours</h4>
										<ul class="time-sidual">
											<li class="day">Monday - Fridayp <span>8.00-20.00</span></li>
											<li class="day">Saturday <span>9.00-18.30</span></li>
											<li class="day">Monday - Thusday <span>9.00-15.00</span></li>
										</ul>
										<a href="#">LEARN MORE<i class="fa fa-long-arrow-right"></i></a>
									</div>
								</div> -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--/End Start schedule Area -->

		<!-- Start Feautes -->
		<!-- <section class="Feautes section">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Are Always Ready to Help You & Your Family</h2>
							<img src="img/section-img.png" alt="#">
							<p>Lorem ipsum dolor sit amet consectetur adipiscing elit praesent aliquet. pretiumts</p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-4 col-12">
						Start Single features
						<div class="single-features">
							<div class="signle-icon">
								<i class="icofont icofont-ambulance-cross"></i>
							</div>
							<h3>Emergency Help</h3>
							<p>Lorem ipsum sit, consectetur adipiscing elit. Maecenas mi quam vulputate.</p>
						</div> -->
						<!-- End Single features -->
					<!-- </div>
					<div class="col-lg-4 col-12"> -->
						<!-- Start Single features -->
						<!-- <div class="single-features">
							<div class="signle-icon">
								<i class="icofont icofont-medical-sign-alt"></i>
							</div>
							<h3>Enriched Pharmecy</h3>
							<p>Lorem ipsum sit, consectetur adipiscing elit. Maecenas mi quam vulputate.</p>
						</div> -->
						<!-- End Single features -->
					<!-- </div>
					<div class="col-lg-4 col-12"> -->
						<!-- Start Single features -->
						<!-- <div class="single-features last">
							<div class="signle-icon">
								<i class="icofont icofont-stethoscope"></i>
							</div>
							<h3>Medical Treatment</h3>
							<p>Lorem ipsum sit, consectetur adipiscing elit. Maecenas mi quam vulputate.</p>
						</div> -->
						<!-- End Single features -->
					<!-- </div>
				</div>
			</div>
		</section> --> 
		<!--/ End Feautes -->
		
		<!-- Start Fun-facts -->
		<div id="fun-facts" class="fun-facts section overlay">
			<div class="container">
				<div class="row">
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Fun -->
						<div class="single-fun">
							<i class="icofont icofont-home"></i>
							<div class="content">
								<span class="counter">85</span>
								<p>Clients</p>
							</div>
						</div>
						<!-- End Single Fun -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Fun -->
						<div class="single-fun">
							<i class="icofont icofont-user-alt-3"></i>
							<div class="content">
								<span class="counter">50</span>
								<p>Order Delivered</p>
							</div>
						</div>
						<!-- End Single Fun -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Fun -->
						<div class="single-fun">
							<i class="icofont-simple-smile"></i>
							<div class="content">
								<span class="counter">200</span>
								<p>Ongoing Orders</p>
							</div>
						</div>
						<!-- End Single Fun -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Fun -->
						<div class="single-fun">
							<i class="icofont icofont-table"></i>
							<div class="content">
								<span class="counter">1</span>
								<p>Years of Experience</p>
							</div>
						</div>
						<!-- End Single Fun -->
					</div>
				</div>
			</div>
		</div>
		<!--/ End Fun-facts -->
		
		<!-- Start Why choose -->
		<section class="why-choose section" >
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Offer Different Services.</h2>
							<!-- <img src="img/section-img.png" alt="#"> -->
							<p>we offer different services 24*7 </p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6 col-12">
						<!-- Start Choose Left -->
						<div class="choose-left">
							<h3>Who We Are</h3>
							<p>Dyamic is a company which is providing its different technologies like Deep Learnig Technology (DLT TECHNOLOGY) with IR Camera features. we are working with Artificial Intelingent (AI TECHNOLOGY). </p>
							<p>We Provide different service and machines . </p>
							<div class="row">
								<div class="col-lg-6">
									<ul class="list">
										<li><i class="fa fa-caret-right"></i>Rice color Sorter Machine. </li>
										<li><i class="fa fa-caret-right"></i>DLT with IR & AI Technology  <span>colour sorter machine.</span></li>
										<li><i class="fa fa-caret-right"></i><span>Multipurpose / Grain Color Sorter Machine</span></li>
									</ul>
								</div>
								<!--<div class="col-lg-6">-->
								<!--	<ul class="list">-->
								<!--		<li><i class="fa fa-caret-right"></i>Maecenas vitae luctus nibh. </li>-->
								<!--		<li><i class="fa fa-caret-right"></i>Duis massa massa.</li>-->
								<!--		<li><i class="fa fa-caret-right"></i>Aliquam feugiat interdum.</li>-->
								<!--	</ul>-->
								<!--</div>-->
							</div>
						</div>
						<!-- End Choose Left -->
					</div>
					<div class="col-lg-6 col-12">
						<!-- Start Choose Rights -->
						<div class="choose-right">
							<div class="video-image">
								<!-- Video Animation -->
								<div class="promo-video">
									<div class="waves-block">
										<div class="waves wave-1"></div>
										<div class="waves wave-2"></div>
										<div class="waves wave-3"></div>
									</div>
								</div>
								<!--/ End Video Animation -->
								<a href="https://www.youtube.com/watch?vXy6CRVR4" class="video video-popup mfp-iframe"><i class="fa fa-play"></i></a>
							</div>
						</div>
						<!-- End Choose Rights -->
					</div>
				</div>
			</div>
		</section>
		<!--/ End Why choose -->
		
		<!-- Start Call to action -->
		<section class="call-action overlay" data-stellar-background-ratio="0.5">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-12">
						<div class="content">
							<h2>If you need Sorter Machine ? Call @ +91 70205 35064</h2>
							<p>for any type of query click contact and for more detail click learn more.</p>
							<div class="button">
								<a href="contact.php" class="btn">Contact Now</a>
								<a href="blog-single.php" class="btn second">Learn More<i class="fa fa-long-arrow-right"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--/ End Call to action -->
		
		<!-- Start portfolio -->
		<section class="portfolio section" >
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Believe in quality</h2>
							<!-- <img src="img/section-img.png" alt="#"> -->
							<p>Quality needs to be constantly improved, but it is just as necessary to make sure that quality never deteriorates</p>
						</div>
					</div>
				</div>
			</div>
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-12 col-12">
						<div class="owl-carousel portfolio-slider">
							<div class="single-pf">
								<img src="img2/mac7.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac8.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac7.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac10.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac11.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac12.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac8.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							<div class="single-pf">
								<img src="img2/mac7.jpeg" alt="#">
								<a href="portfolio-details.php" class="btn">View Details</a>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--/ End portfolio -->
		
		<!-- Start service -->
		<!-- <section class="services section"> -->
			<!-- <div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Offer Different Services To Improve Your Health</h2>
							<img src="img/section-img.png" alt="#">
							<p>Lorem ipsum dolor sit amet consectetur adipiscing elit praesent aliquet. pretiumts</p>
						</div>
					</div>
				</div> -->
				<!-- <div class="row">
					<div class="col-lg-4 col-md-6 col-12">
						Start Single Service
						 <div class="single-service"> -->
							<!-- <i class="icofont icofont-prescription"></i>
							<h4><a href="service-details.html">General Treatment</a></h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus dictum eros ut imperdiet. </p>	
						</div>  -->
						<!-- End Single Service -->
					<!-- </div>  -->
					<!-- <div class="col-lg-4 col-md-6 col-12">
						Start Single Service
						<div class="single-service">
							<i class="icofont icofont-tooth"></i>
							<h4><a href="service-details.html">Teeth Whitening</a></h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus dictum eros ut imperdiet. </p>	
						</div>
						 End Single Service -->
					<!-- </div>
					<div class="col-lg-4 col-md-6 col-12">
						Start Single Service -->
						<!-- <div class="single-service">
							<i class="icofont icofont-heart-alt"></i>
							<h4><a href="service-details.html">Heart Surgery</a></h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus dictum eros ut imperdiet. </p>	
						</div> -->
						<!-- End Single Service -->
					<!-- </div>  -->
					<!-- <div class="col-lg-4 col-md-6 col-12">
						Start Single Service
						<div class="single-service">
							<i class="icofont icofont-listening"></i>
							<h4><a href="service-details.html">Ear Treatment</a></h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus dictum eros ut imperdiet. </p>	
						</div>
						End Single Service
					</div>
					<div class="col-lg-4 col-md-6 col-12">
						Start Single Service
						<div class="single-service">
							<i class="icofont icofont-eye-alt"></i>
							<h4><a href="service-details.html">Vision Problems</a></h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus dictum eros ut imperdiet. </p>	
						</div>
						End Single Service -->
					<!-- </div> -->
					<!-- <div class="col-lg-4 col-md-6 col-12">
						Start Single Service -->
						<!-- <div class="single-service">
							<i class="icofont icofont-blood"></i>
							<h4><a href="service-details.html">Blood Transfusion</a></h4>
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec luctus dictum eros ut imperdiet. </p>	
						</div> -->
						<!-- End Single Service -->
					<!-- </div>
				</div>
			</div>
		</section> --> 
		<!--/ End service -->
		
		<!-- Pricing Table -->
		<section class="pricing-table section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>We Provide You The Best Machine In Reasonable Price</h2>
                    <p>Quality is never an accident; it is always the result of high intention, sincere effort, intelligent direction, and skillful execution; it represents the wise choice of many alternatives.</p>
                </div>
            </div>
        </div>
        
        <!-- Single Row for Inline Layout -->
        <div class="row  d-flex flex-wrap align-items-stretch">
            <!-- Single Table 1 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-table ">
                    <div class="table-head">
                        <div class="icon">
                            <img src="img2/mac4.jpeg" alt="Agricultural Machine" style="width: 250px; height: 150px;">
                        </div>
                        <!--<h4 class="title">Agricultural Machine</h4>-->
                        <div class="price">
                            <!--<p class="amount">$199<span></span></p>-->
                        </div>
                    </div>
                    <ul class="table-list">
                        <li><i class="icofont icofont-ui-check"></i>Experience high-precision sorting with multi-spectrum technology that detects.</li>
                        <li><i class="icofont icofont-ui-check"></i>Enhanced output efficiency with a stable material flow mechanism.</li>
                        <li><i class="icofont icofont-ui-check"></i>Intelligently adapts to material variations for accurate classification and minimal rejection.</li>
                        <li><i class="icofont icofont-ui-check"></i>Built for industrial environments—durable, rust-resistant, and low maintenance.</li>
                        <!-- <li><i class="icofont icofont-ui-check"></i>User-friendly interface with real-time diagnostics and multi-language support.</li> -->
                    </ul>
                    <!-- <div class="table-bottom">
                        <a class="btn" href="contact.php">Book Now</a>
                    </div> -->
                </div>
            </div>
            <!-- End Single Table 1 -->

            <!-- Single Table 2 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-table">
                    <div class="table-head">
                        <div class="icon">
                            <img src="img2/mac6.jpeg" alt="Agricultural Machine" style="width: 250px; height: 150px;">
                        </div>
                        <!--<h4 class="title">Agricultural Machine</h4>-->
                        <div class="price">
                            <!--<p class="amount">$199<span></span></p>-->
                        </div>
                    </div>
                    <ul class="table-list">
                        <li><i class="icofont icofont-ui-check"></i>Detects subtle defects, shapes, and sizes for perfect material</li>
                        <li><i class="icofont icofont-ui-check"></i>Ensures faster throughput with minimal waste</li>
                        <li><i class="icofont icofont-ui-check"></i>Automatic lens and nozzle cleaning to reduce downtime</li>
                        <li><i class="icofont icofont-ui-check"></i>Designed to save up to 30% energy compared to conventional models</li>
                        <li><i class="icofont icofont-ui-check"></i>Easily scalable and serviceable design</li>
                    </ul>
                    <!-- <div class="table-bottom">
                        <a class="btn" href="contact.php">Book Now</a>
                    </div> -->
                </div>
            </div>
            <!-- End Single Table 2 -->

            <!-- Single Table 3 -->
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-table">
                    <div class="table-head">
                        <div class="icon">
                            <img src="img2/mac5.jpeg" alt="Agricultural Machine" style="width: 250px; height: 150px;">
                        </div>
                        <!--<h4 class="title">Agricultural Machine</h4>-->
                        <div class="price">
                            <!--<p class="amount">$199<span></span></p>-->
                        </div>
                    </div>
                    <ul class="table-list">
                        <li><i class="icofont icofont-ui-check"></i>Dual-camera setup with 4K lens clarity for precise detection</li>
                        <li><i class="icofont icofont-ui-check"></i>Capable of identifying more than 200 defect types</li>
                        <li><i class="icofont icofont-ui-check"></i>Stay connected with cloud-based data reporting and analytics</li>
                        <li><i class="icofont icofont-ui-check"></i>Engineered for continuous operation in challenging environments</li>
                        <li><i class="icofont icofont-ui-check"></i>Sorts multiple grades of material in a single pass</li>
                    </ul>
                   
                </div>
            </div>
            <!-- End Single Table 3 -->
        </div>
    </div>
</section>

		<!--/ End Pricing Table -->
		
		
		
		<!-- Start Blog Area -->
		<section class="blog section" id="blog">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>Keep up with Our Most Recent  News.</h2>
							<!-- <img src="img/section-img.png" alt="#"> -->
							<p>Innovations in agriculture are not just about machines — they're about feeding the future, one seed at a time.</p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-4 col-md-6 col-12">
						<!-- Single Blog -->
						<div class="single-news">
							<div class="news-head">
								<img src="img2/mac5.jpeg" alt="#">
							</div>
							<div class="news-body">
								<div class="news-content">
									<div class="date">22 Aug, 2020</div>
									<h2><a href="blog-single.php">Rice Sorter Machine</a></h2>
									<p class="text">A rice sorter is a specialized agricultural machine used to automatically detect and separate defective or impure rice grains from good ones based on color, shape, and size using advanced optical sensors and AI technology.</p>
								</div>
							</div>
						</div>
						<!-- End Single Blog -->
					</div>
					<div class="col-lg-4 col-md-6 col-12">
						<!-- Single Blog -->
						<div class="single-news">
							<div class="news-head">
								<img src="img2/mac5.jpeg" alt="#">
							</div>
							<div class="news-body">
								<div class="news-content">
									<div class="date">15 Jul, 2020</div>
									<h2><a href="blog-single.php">Color Sorter Machine</a></h2>
									<p class="text">A Color Sorter Machine (also called optical sorter) is an advanced sorting system used in industries like agriculture, food processing, and recycling to automatically detect and remove defective materials or contaminants based on their color, shape.</p>
								</div>
							</div>
						</div>
						<!-- End Single Blog -->
					</div>
					<!--<div class="col-lg-4 col-md-6 col-12">-->
						<!-- Single Blog -->
					<!--	<div class="single-news">-->
					<!--		<div class="news-head">-->
					<!--			<img src="img2/mac4.jpeg" alt="#">-->
					<!--		</div>-->
					<!--		<div class="news-body">-->
					<!--			<div class="news-content">-->
					<!--				<div class="date">05 Jan, 2020</div>-->
					<!--				<h2><a href="blog-single.php">We provide highly business soliutions.</a></h2>-->
					<!--				<p class="text">Lorem ipsum dolor a sit ameti, consectetur adipisicing elit, sed do eiusmod tempor incididunt sed do incididunt sed.</p>-->
					<!--			</div>-->
					<!--		</div>-->
					<!--	</div>-->
						<!-- End Single Blog -->
					<!--</div>-->
					<div class="col-lg-4 col-md-6 col-12">
						<!-- Single Blog -->
						<div class="single-news">
							<div class="news-head">
								<img src="img2/mac6.jpeg" alt="#">
							</div>
							<div class="news-body">
								<div class="news-content">
									<div class="date">15 Jul, 2020</div>
									<h2><a href="blog-single.php">Multipurpose Sorter Machine</a></h2>
									<p class="text">A Multipurpose Sorter Machine is a versatile and intelligent optical sorting system designed to sort and separate a wide variety of agricultural, industrial, and food products based on color, size, shape, and texture — all using a single platform.</p>
								</div>
							</div>
						</div>
						<!-- End Single Blog -->
					</div>
				</div>
			</div>
		</section>
		<!-- End Blog Area -->
		
		<!-- Start clients -->
		<!-- <div class="clients overlay">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-12">
						<div class="owl-carousel clients-slider">
							<div class="single-clients">
								<img src="img/client1.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client2.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client3.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client4.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client5.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client1.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client2.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client3.png" alt="#">
							</div>
							<div class="single-clients">
								<img src="img/client4.png" alt="#">
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> -->
		<!--/Ens clients -->
		
		<!-- Start Appointment -->
		<section class="appointment">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Are Always Ready to Help You.</h2>
							<!-- <img src="img/section-img.png" alt="#"> -->
							<p>Please fill this form for more detail.</p>
						</div>
					</div>
				</div>
				<div class="row">
<div class="col-12">
		<!-- <h1 class="text-left mb-4">Contact Form</h1> -->
	</div>					<div class="col-lg-6 col-md-12 col-12">
						<form class="form" action="mail/mail2.php" method="post">
							<div class="row">
								<div class="col-lg-6 col-md-6 col-12">
									<div class="form-group">
										<input name="name" type="text" placeholder="Name" required>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-12">
									<div class="form-group">
										<input name="email" type="email" placeholder="Email" required>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-12">
									<div class="form-group">
										<input name="phone" type="text" placeholder="Phone" required>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-12">
									<div class="form-group">
										<textarea name="message" placeholder="Write Your Message Here....."></textarea>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg-5 col-md-4 col-12">
									<div class="form-group">
										<div class="button">
											<button type="submit" class="btn">Submit Now</button>
										</div>
									</div>
								</div>
								<div class="col-lg-7 col-md-8 col-12">
									<p>( We will be confirm by an Text Message )</p>
								</div>
							</div>
						</form>
					</div>
					<div class="col-lg-6 col-md-12 ">
						<div class="appointment-image">
							<img src="img2/mac7.jpeg" alt="#">
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- End Appointment -->
		
	<?php 
	include('footer.php');
	?>