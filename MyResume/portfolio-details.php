<?php include 'about_content.php';?>
<?php
include('includes/icon.php'); 
include('includes/config.php'); 


// Make sure ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Project not found.");
}

$id = intval($_GET['id']); // sanitize input

// Fetch only the specific project
$sql = "SELECT * FROM projects WHERE id = $id";
$result = mysqli_query($con, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Project not found.");
}

$project = mysqli_fetch_assoc($result);

// Adjust image path if needed
$project['image_path'] = 'admin/' . $project['image_path'];
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($project['title']); ?></title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <!-- AOS (Animate on Scroll) CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  
  
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha384-eaW2Nls3zeXsFNNO6Go8XebZl6WCGbS/jwPrJwMLgKiiP0SHxsA+EA6bDcN+BXN" crossorigin="anonymous">


  <link href="assets/css/style.css" rel="stylesheet">
    <style>
      img {
  max-width: 100%;
  height: auto;
}


    html, body {
  height: 100%;
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #222;
  background-color: #fff;
}

body {
  display: flex;
  flex-direction: column;
  min-height: 100vh;  /* Full viewport height */
}

.main-content {
  flex: 1 0 auto;  /* Takes all available space, pushes footer down */
  padding: 40px 20px;
  display: flex;
  justify-content: center; /* Center horizontally */
  align-items: flex-start;
}

.detail-container {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    max-width: 1100px;
    width: 100%;
    align-items: center;
    justify-content: center;
}
    .detail-image {
        flex: 0 0 60%; /* ~3/5 of container */
        max-width: 600px; /* limit max width for very large screens */
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .detail-image img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 15px;
        object-fit: contain; /* keep image ratio */
    }
    .detail-content {
        flex: 0 0 35%; /* ~2/5 of container */
        max-width: 350px;
    }
    .detail-content h1 {
        font-weight: 700;
        color: #004085;
        margin-bottom: 20px;
        text-align: center;
    }
    .detail-content p.category {
        font-style: italic;
        color: #6c757d;
        margin-bottom: 25px;
        font-weight: 600;
        text-align: center;
    }
    .detail-content .project-details {
        white-space: pre-wrap;
        font-size: 1rem;
        margin-bottom: 30px;
        text-align: justify;
    }
    .btn-back {
        background-color: #0563bb;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: block;
        margin: 0 auto;
        transition: background-color 0.3s ease;
        width: fit-content;
    }
    .btn-back:hover {
        background-color: #067ded;
        color: white;
        text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 991px) {

.main-content {
  padding: 30px 15px;
}

.detail-container {
  flex-direction: column;
  gap: 25px;
  align-items: center;
}

.detail-image {
  flex: 1 1 100%;
  max-width: 100%;
}

.detail-image img {
  width: 100%;
  height: auto;
  border-radius: 12px;
}

.detail-content {
  flex: 1 1 100%;
  max-width: 100%;
  text-align: center;
}

.detail-content h1 {
    font-size: 35px;
    line-height: 1.3;
  }

  .detail-content p.category {
    font-size: 16px;
  }

  .detail-content .project-details {
    font-size: 25px;
    line-height: 1.8;
  }

  .btn-back {
    font-size: 16px;
    padding: 12px 20px;
  }


}



#footer {
  background: #f7f8f9;
  color: #45505b;
  font-size: 14px;
  text-align: center;
  padding: 30px 0;
}

#footer h3 {
  font-size: 36px;
  font-weight: 700;
  position: relative;
  font-family: "Poppins", sans-serif;
  padding: 0;
  margin: 0 0 15px 0;
}

#footer p {
  font-size: 15;
  font-style: italic;
  padding: 0;
  margin: 0 0 40px 0;
}

#footer .social-links {
  margin: 0 0 40px 0;
}

#footer .social-links a {
  font-size: 18px;
  display: inline-block;
  background: #0563bb;
  color: #fff;
  line-height: 1;
  padding: 8px 0;
  margin-right: 4px;
  border-radius: 50%;
  text-align: center;
  width: 36px;
  height: 36px;
  transition: 0.3s;
}

#footer .social-links a:hover {
  background: #0678e3;
  color: #fff;
  text-decoration: none;
}

#footer .copyright {
  margin: 0 0 5px 0;
}

#footer .credits {
  font-size: 13px;
}
@media (min-width: 768px) {
  .footer-content {
    margin-left: 8%;
  }
}
 
</style>

</head>

<body>

<div class="main-content">
  <div class="container detail-container">
      <div class="detail-image">
          <img src="<?php echo htmlspecialchars($project['image_path']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
      </div>
      <div class="detail-content">
          <h1><?php echo htmlspecialchars($project['title']); ?></h1>
          <p class="category"><?php echo htmlspecialchars($project['category']); ?></p>
          <div class="project-details"><?php echo nl2br(htmlspecialchars($project['details'])); ?></div>
          <a href="index.php#portfolio" class="btn-back">← Back to Previous Page</a>
      </div>
  </div>
</div>

<footer id="footer">
    <div class="container">
      <div class="footer-content">
        <?php echo $fname; ?>
        <div class="social-links">
           <?php echo $fblink; ?>
           <?php echo $iglink; ?>
           <?php echo $ghlink; ?>
           <?php echo $ttlink; ?>
           <a href="#" class="telegram"><i class="bx bxl-telegram"></i></a>
           <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
           <br><br>       
           <div>
              <p>&copy; <?php echo date("Y"); ?> Cristian Jay Caasi. All rights reserved.</p>
           </div>
        </div>
      </div>
    </div>
</footer>

</body>

        
    
  </footer>
</body>


</html>
