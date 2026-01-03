<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Even or Odd Checker</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f7f7f7; margin:0; padding:20px;}
    .card{background:#fff; border:1px solid #ddd; padding:20px; max-width:400px; margin:auto;}
    label{display:block; margin-top:10px; font-weight:bold;}
    input,button{padding:8px; margin-top:5px; width:100%; box-sizing: border-box;}
    button{background:#333; color:#fff; border:none; cursor:pointer; font-size:16px;}
    .out{margin-top:20px; padding:15px; border-left:4px solid #6c757d; background:#f0f1f2;}
  </style>
</head>
<body>

<div class="card">
  <h2>Even or Odd Checker</h2>
  <p>Enter an integer to find out if it's even or odd.</p>

  <form method="post">
    <label for="number">Enter a number:</label>
    <input type="number" name="number" id="number" required>

    <button type="submit">Check Number</button>
  </form>

  <?php if ($_SERVER["REQUEST_METHOD"] === "POST") {
      // Check if 'number' was submitted and is a valid integer
      if (
          isset($_POST["number"]) &&
          filter_var($_POST["number"], FILTER_VALIDATE_INT) !== false
      ) {
          $number = (int) $_POST["number"];

          // Use the modulo operator (%) to check for a remainder.
          // If a number divided by 2 has a remainder of 0, it is even.
          if ($number % 2 == 0) {
              $result = "Even";
          } else {
              $result = "Odd";
          }

          echo '<div class="out">';
          echo "<p>The number <b>$number</b> is <b>$result</b>.</p>";
          echo "</div>";
      } else {
          echo '<div class="out" style="border-color:red; background:#ffebee;">';
          echo "<p><b>Error:</b> Please enter a valid integer.</p>";
          echo "</div>";
      }
  } ?>
</div>

</body>
</html>
