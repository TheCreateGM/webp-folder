<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voting Eligibility Checker</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f7f7f7; margin:0; padding:20px;}
    .card{background:#fff; border:1px solid #ddd; padding:20px; max-width:400px; margin:auto;}
    label{display:block; margin-top:10px; font-weight:bold;}
    input,button{padding:8px; margin-top:5px; width:100%; box-sizing: border-box;}
    button{background:#28a745; color:#fff; border:none; cursor:pointer; font-size:16px;}
  </style>
</head>
<body>

<div class="card">
  <h2>Voting Eligibility Checker</h2>
  <p>Enter your age to see if you are eligible to vote.</p>

  <!-- The action attribute points to the processing file -->
  <form action="process_vote.php" method="post">
    <label for="age">Your Age:</label>
    <input type="number" name="age" id="age" required>

    <button type="submit">Check Eligibility</button>
  </form>
</div>

</body>
</html>
