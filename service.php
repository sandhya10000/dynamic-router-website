<?php
include('header.php');
?>
<!-- Breadcrumbs -->
<div class="breadcrumbs overlay">
  <div class="container">
    <div class="bread-inner">
      <div class="row">
        <div class="col-12 text-center">
          <h1 class="heading">Our Premium Services</h1>
          <p class="subheading">We offer a wide range of services to meet your needs.</p>
          <ul class="bread-list">
            <li><a href="index.php">Home</a></li>
            <li><i class="icofont-simple-right"></i></li>
            <li class="active">Services</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Breadcrumbs -->

<!-- Services Section -->
<section class="services py-5">
  <div class="container">
    <div class="services-grid">
      <div class="service-card">
        <img src="img2/mac6.jpeg" alt="Rice Sorter">
        <div class="service-content">
          <h3>Rice Sorter</h3>
          <p>The Rice Sorter is an advanced optical sorting machine designed to efficiently detect and remove discolored, broken, or defective rice grains from the production line. Powered by AI and high-resolution cameras, it ensures superior quality output by separating impurities with unmatched precision and speed. Ideal for rice mills and agro-processing industries, the Rice Sorter enhances product value, reduces waste, 
            and ensures consistent grain quality to meet export and domestic market standards.</p>
        </div>
      </div>

      <div class="service-card">
        <img src="img2/mac7.jpeg" alt="Color Sorter Machine">
        <div class="service-content">
          <h3>Color Sorter Machine</h3>
          <p>A Color Sorter Machine is an intelligent sorting system used to detect and eliminate impurities, discolored grains, or defective materials from bulk products such as rice, grains, pulses, plastics, and more. Equipped with advanced sensors, RGBW cameras, and AI-based algorithms, it identifies variations in color, size, and shape with high precision. Widely used in the food processing and recycling industries, this machine boosts product quality, improves yield, reduces labor,
             and ensures consistency in output, making it an essential part of modern processing lines.</p>
        </div>
      </div>

      <div class="service-card">
        <img src="img2/mac8.jpeg" alt="Multipurpose Sorter">
        <div class="service-content">
          <h3>Multipurpose Sorter Machine</h3>
          <p>The Multipurpose Sorter Machine is a highly versatile optical sorting solution designed to handle a wide range of materials including grains, pulses, seeds, spices, plastic granules, and other non-food items. With integrated AI, infrared sensors, and high-speed cameras, it performs accurate sorting based on color, size, shape, and texture. This all-in-one machine is ideal for businesses seeking flexibility and high efficiency in their sorting operations. It minimizes contamination, maximizes output quality,
             and ensures faster processing across multiple industries—all from a single, compact platform.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Services Section -->

<?php
include('footer.php');
?>

<!-- Styles -->
<style>
/* Reset and Basics */
body, h1, h2, h3, p {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f9f9f9;
  color: #333;
}

/* Breadcrumbs */
.breadcrumbs {
  background: #0A1F44, url('img2/breadcrumb-bg.jpg') center/cover no-repeat;
  padding: 60px 0;
  color: #fff;
}
.heading {
  font-size: 2.8rem;
  font-weight: bold;
  color: #fff;
}
.subheading {
  font-size: 1.2rem;
  margin-top: 10px;
  color: #fff;
}
.bread-list {
  list-style: none;
  display: flex;
  justify-content: center;
  gap: 10px;
  padding: 0;
  margin-top: 15px;
}
.bread-list li {
  color: #fff;
}
.bread-list a {
  color: #fff;
  text-decoration: none;
}
.bread-list i {
  color: #ddd;
}

/* Section Title */
.section-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #333;
  text-align: center;
  position: relative;
}
.section-title::after {
  content: '';
  width: 60px;
  height: 4px;
  background-color: #00aaff;
  display: block;
  margin: 10px auto 0;
  border-radius: 2px;
}

/* Services */
.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
  padding: 0 20px;
}

.service-card {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease;
}
.service-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}
.service-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}
.service-content {
  padding: 20px;
}
.service-content h3 {
  font-size: 1.5rem;
  color: #0d1113ff;
  margin-bottom: 10px;
}
.service-content p {
  font-size: 0.95rem;
  color: #555;
  line-height: 1.6;
}

/* Responsive */
@media (max-width: 768px) {
  .heading {
    font-size: 2rem;
  }
  .section-title {
    font-size: 2rem;
  }
}
</style>
