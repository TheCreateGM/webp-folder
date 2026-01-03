<!DOCTYPE html>
<head>
  <title>Variable 1</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f7f7f7; margin:0; padding:20px}
    label{display:block;margin-top:10px}
    input,button{padding:8px;margin-top:5px;width:100%}
    button{background:#333;color:#fff;border:none;cursor:pointer}
  </style>
</head>
<body>
<div class="card">
  <p>Enter a greeting and a number. We will store them in normal variables and display a message.</p>
  <form method="post">
    <label>Greeting:</label>
    <input type="text" name="greet">
    <label>Favourite Number:</label>
    <input type="number" name="fav">
    <button type="submit">Submit</button>
  </form>
  <?php $isPost = $_SERVER["REQUEST_METHOD"] === "POST"; ?>
    <div class="out">
      <?php if ($isPost) {
          $greet = $_POST["greet"]; // normal variables
          $fav = $_POST["fav"];
          echo "<p><b>Message:</b> $greet! Your favourite number is $fav.</p>";
      } ?>
    </div>
</div>
</body>
</html>
