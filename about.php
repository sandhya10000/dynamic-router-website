<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .breadcrumbs {
      background: linear-gradient(to right, #003973, #0A1F44);
      color: white;
      padding: 60px 0;
    }

    .breadcrumbs h2 {
      font-weight: 700;
    }

    .breadcrumbs ul {
      padding: 0;
      list-style: none;
      display: inline-flex;
    }

    .breadcrumbs ul li {
      margin: 0 8px;
      font-size: 14px;
    }

    .breadcrumbs p.lead {
      font-size: 16px;
      margin-top: 15px;
      max-width: 800px;
      justify-self: center;
      color:#ffffff;
      
    }

    .info-section {
      padding: 60px 0;
      background-color: #f9f9f9;
    }

    .info-section h3 {
      font-weight: 600;
      margin-bottom: 15px;
    }

    .team-section {
      background: #ffffff;
      padding: 60px 0;
    }

    .team-member {
      transition: transform 0.3s ease;
      padding: 20px;
      border-radius: 10px;
    }

    .team-member:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .team-member img {
      border-radius: 50%;
      width: 150px;
      height: 150px;
      object-fit: cover;
      margin-bottom: 15px;
    }

    .team-member h4 {
      font-weight: 600;
    }

    .team-member p {
      font-size: 14px;
      color: #777;
    }
  </style>
</head>
<body>

  <!-- Breadcrumbs -->
  <div class="breadcrumbs text-center">
    <div class="container">
      <h2>About Us</h2>
      <ul class="bread-list d-flex justify-content-center">
        <li><a href="index.php" class="text-white">Home</a></li>
        <li><i class="icofont-simple-right"></i></li>
        <li class="active">About Us</li>
      </ul>
      <p class="lead">Dynamic AI Optical Sorter Innovation Center (Chatra Agri Dynamics Process Pvt. Ltd.) is located in Ranchi, the major industrial area of Eastern India. Our brand-new innovation and assembly facility was officially put into use in May 2023. At present, we have gathered the most competitive R&D, manufacturing, sales, and service teams in the EU and India, committed to satisfying diverse sorting requirements and enhancing user experience.</p>
    </div>
  </div>

  <!-- Mission / Vision / Values -->
  <section class="info-section text-center">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4">
          <h3>Our Mission</h3>
          <p>To innovate and deliver top-notch AI-based sorting technologies that serve global industries efficiently.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h3>Our Vision</h3>
          <p>To become a world leader in intelligent sorting solutions and automation, impacting industries and livelihoods.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h3>Our Values</h3>
          <p>Integrity, Innovation, Quality, and Customer-centricity guide every action we take.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team-section text-center">
  <div class="container">
    <h2 class="mb-5">Meet the Team</h2>
    <div class="row">
      <div class="col-md-6 team-member">
        <img src="img2/mdimage1.jpeg" alt="Sudanshu Singh" class="rounded-circle img-fluid mb-3" width="150" height="150">
        <h4>Sudanshu Singh</h4>
        <p>Managing Director</p>
      </div>
      <div class="col-md-6 team-member">
        <img src="img2/mdimage2.jpeg" alt="Abhijat Gaurav" class="rounded-circle img-fluid mb-3" width="150" height="150">
        <h4>Abhijat Gaurav</h4>
        <p>Managing Director</p>
      </div>
      <!-- <div class="col-md-4 team-member">
        <img src="img2/dynamics.jpg" alt="Manoj Kumar" class="rounded-circle img-fluid mb-3" width="150" height="150">
        <h4>Manoj Kumar</h4>
        <p>Managing Director</p>
      </div> -->
    </div>
  </div>
</section>


<?php include('footer.php'); ?>
