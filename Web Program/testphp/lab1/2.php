<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BMI Calculator</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f7f7f7; margin:0; padding:20px;}
    .card{background:#fff; border:1px solid #ddd; padding:20px; max-width:400px; margin:auto;}
    label{display:block; margin-top:10px; font-weight:bold;}
    input,button{padding:8px; margin-top:5px; width:100%; box-sizing: border-box;}
    button{background:#007bff; color:#fff; border:none; cursor:pointer; font-size:16px;}
    .out{margin-top:20px; padding:15px; border-left:4px solid #007bff; background:#e7f3ff;}
  </style>
</head>
<body>

<div class="card">
  <h2>BMI Calculator</h2>
  <p>Enter your weight and height to calculate your BMI.</p>

  <!-- Form submits to itself -->
  <form method="post">
    <label for="weight">Weight (kg):</label>
    <input type="number" name="weight" id="weight" step="0.1" required>

    <label for="height">Height (cm):</label>
    <input type="number" name="height" id="height" required>

    <button type="submit">Calculate BMI</button>
  </form>

  <?php // Check if the form was submitted using the POST method
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
      $weight_kg = (float) $_POST["weight"];
      $height_cm = (float) $_POST["height"];

      // Basic validation for non-zero values
      if ($weight_kg > 0 && $height_cm > 0) {
          // Convert height from cm to meters
          $height_m = $height_cm / 100;

          // Calculate BMI: weight / (height^2)
          $bmi = $weight_kg / ($height_m * $height_m);

          // Display the result
          echo '<div class="out">';
          echo "<p><b>Your BMI is:</b> " . number_format($bmi, 2) . "</p>";
          echo "</div>";
      } else {
          echo '<div class="out" style="border-color:red; background:#ffebee;">';
          echo "<p><b>Error:</b> Please enter valid positive numbers for weight and height.</p>";
          echo "</div>";
      }
  } ?>
</div>

</body>
</html>
