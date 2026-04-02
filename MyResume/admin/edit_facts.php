<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Redirect to the login page
    header("location: ../login.php");
    exit;
}
include 'includes/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];
    $clients = $_POST['clients'];
    $projects = $_POST['projects'];
    $support_hours = $_POST['support_hours'];
    $awards = $_POST['awards'];

    // Update the data in the database
    $sql = "UPDATE facts SET clients=?, projects=?, support_hours=?, awards=? WHERE id=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iiiii", $clients, $projects, $support_hours, $awards, $id);
    
    if ($stmt->execute()) {
        $successMessage = "Facts updated successfully.";
        header("Location: sample.php?successMessage=" . urlencode($successMessage));
        exit();
    } else {
        echo "Error updating data: " . $con->error;
    }

    $stmt->close();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the data for the specified ID
    $sql = "SELECT * FROM facts WHERE id=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Facts</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Facts</h2>
    <form action="" method="post">
        
      
	
	
	
	
	  <div class="form-group">  
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <label for="clients">Clients:</label>

    <div style="display:flex; align-items:center; gap:10px;">
        <!-- slider -->
        <input type="range"
               id="clients"
               name="clients"
               min="0"
               max="100"
               value="<?php echo $row['clients']; ?>"
               class="form-control"
               style="margin-top:10px; width:200px;">

        <!-- live number -->
        <span id="clients_value" style="font-weight:bold;">
            <?php echo $row['clients']; ?>
        </span>
    </div>
</div>


 <div class="form-group">  
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <label for="projects">Projects:</label>

  <div style="display:flex; align-items:center; gap:10px;">
        <!-- slider -->
        <input type="range"
               id="projects"
               name="projects"
               min="0"
               max="100"
               value="<?php echo $row['projects']; ?>"
               class="form-control"
               style="margin-top:10px; width:200px;">

        <!-- live number -->
        <span id="projects_value" style="font-weight:bold;">
            <?php echo $row['projects']; ?>
        </span>
    </div>
</div>




<div class="form-group">  
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <label for="support_hours">Support Hours:</label>

    <div style="display:flex; align-items:center; gap:10px;">
        <!-- slider -->
        <input type="range"
               id="support_hours"
               name="support_hours"
               min="0"
               max="100"
               value="<?php echo $row['support_hours']; ?>"
               class="form-control"
               style="margin-top:10px; width:200px;">

        <!-- live number -->
        <span id="support_hours_value" style="font-weight:bold;">
            <?php echo $row['support_hours']; ?>
        </span>
    </div>
</div>

<div class="form-group">  
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <label for="awards">Awards:</label>

  <div style="display:flex; align-items:center; gap:10px;">
        <!-- slider -->
        <input type="range"
               id="awards"
               name="awards"
               min="0"
               max="100"
               value="<?php echo $row['awards']; ?>"
               class="form-control"
               style="margin-top:10px; width:200px;">

        <!-- live number -->
        <span id="awards_value" style="font-weight:bold;">
            <?php echo $row['awards']; ?>
        </span>
    </div>
</div>







        <br>
        <button type="submit" class="btn btn-primary">Update Facts</button>
            <button type="button" class="btn btn-secondary" onClick="history.back()">Back</button>
        
    </form>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById("clients");
    const display = document.getElementById("clients_value");

    slider.addEventListener("input", () => {
        display.textContent = slider.value;
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById("projects");
    const display = document.getElementById("projects_value");

    slider.addEventListener("input", () => {
        display.textContent = slider.value;
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById("support_hours");
    const display = document.getElementById("support_hours_value");

    slider.addEventListener("input", () => {
        display.textContent = slider.value;
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById("awards");
    const display = document.getElementById("awards_value");

    slider.addEventListener("input", () => {
        display.textContent = slider.value;
    });
});
</script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>
