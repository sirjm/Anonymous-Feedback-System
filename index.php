<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student dashboard</title>
    <link rel="stylesheet"  href="styles.css?v=<?=time()?>">
</head>
<body>
    <header>
      <h2 class="h2">Welcome, <?php echo $_SESSION['username']; ?></h2>
          <a href="logout.php" class="button">Logout</a>
    </header>
    <p class="myp1">"This form is completely anonymous and designed solely to evaluate the performance of Sir JM Trinidad as a computer/IT teacher. with no names, only your honest feedback."Thank you!</p>
    <div class="des-wrapper">
      <h3>Rating Description</h3>
    <ul class="desrating">
      <li>10–9 - Excellent Teacher</li>
       <li>8–7  - Very Satisfactory Teacher</li>
       <li>6–4  - Good Teacher</li>
      <li>3–1  -   Needs Improvement Teacher</li>
    </ul>
</div>
    <form action="save_review.php" method="POST">
      <h2>ADD REVIEW</h2>
  <label for="subject" class="label">Subject:</label>
  <select name="subject" class="select">
     <option value=""></option>
    <option value="Animation (Teaching intern)">Animation (Teaching intern)</option>
    <option value="Art 8">Art 8</option>
    <option value="Art 9">Art 9</option>
    <option value="Computing 10">Computing 10</option>
    <option value="Computing 6">Computing 6</option>
    <option value="Computing 9">Computing 9</option>
    <option value="Empowerment Technology">Empowerment Technology</option>
     <option value="Event driven programming">Event driven programming</option>
      <option value="Information Assurance Security 1">Information Assurance Security (Tesda)</option>
    <option value="Information Assurance Security 1">Information Assurance Security 1</option>
    <option value="Operating System">Operating System</option>
    <option value="Software engineer 1">Software engineer 1</option>
    <option value="System administration & maintenance">System administration & maintenance</option>
   <option value="GLIVIT Living in the IT Era">GLIVIT Living in the IT Era</option>
   <option value="Applied Business Tools and Technologies SAP-PMS">Applied Business Tools and Technologies SAP-PMS</option>
       <option value="Intelligent System">Intelligent System</option>
  </select><br>
  <label for="rating" class="label">Teaching Performance:</label>
  <select name="teaching_performance" class="select1">
     <option value=""></option>
    <option value="10">10</option>
    <option value="9">9</option>
    <option value="8">8</option>
    <option value="7">7</option>
    <option value="6">6</option>
    <option value="5">5</option>
    <option value="4">4</option>
    <option value="3">3</option>
    <option value="2">2</option>
    <option value="1">1</option>
  </select><br>

   <label for="rating" class="label">Subject Expertise:</label>
  <select name="subject_expertise" class="select2">
     <option value=""></option>
    <option value="10">10</option>
    <option value="9">9</option>
    <option value="8">8</option>
    <option value="7">7</option>
    <option value="6">6</option>
    <option value="5">5</option>
    <option value="4">4</option>
    <option value="3">3</option>
    <option value="2">2</option>
    <option value="1">1</option>
  </select><br>

     <label for="rating" class="label">Personality & Behavior:</label>
  <select name="personality_behavior" class="select3">
      <option value=""></option>
    <option value="10">10</option>
    <option value="9">9</option>
    <option value="8">8</option>
    <option value="7">7</option>
    <option value="6">6</option>
    <option value="5">5</option>
    <option value="4">4</option>
    <option value="3">3</option>
    <option value="2">2</option>
    <option value="1">1</option>
  </select><br><br>

  <label for="rating" class="label">Leave a comment:</label><br>
  <textarea name="comment" placeholder=" Add your comment here..." class="select4"></textarea><br>
 <button type="submit" name="submit" class="button1"> Submit</button>
</form>

   
</body>
</html>
