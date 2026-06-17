<?php
session_start();
include 'config.php';

// Block access if not admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    echo "<script>
           alert('Access denied!');
            window.location.href='login.php';
          </script>";
    exit();
}
$sql = "SELECT r.review_id, u.username, r.subject, r.teaching_performance, r.subject_expertise, r.personality_behavior, r.comment, r.date_submitted 
        FROM reviews r
        JOIN users u ON r.user_id = u.user_id
        ORDER BY r.date_submitted DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="stylesss.css?v=<?=time()?>">
</head>
<body>
    <header>
       
      <nav class="nav"><a href="login.php">Logout</a></nav>
       <h2 class="h21">E-Rate SirJM_Review</h2>
  
    </header>
    <h1 class="h1">Anonymous_FeedbackSystem</h1>
    
  
    <section class="main-container">
   
    <div class="div-wrapper">
    <div class="container">
    <table class="table">
               
    <tr class="tr">
        <th>User</th>
        <th style="width:200px;">Subject</th>
        <th>Teaching Performance</th>
        <th>Subject Expertise</th>
        <th>Personality & Behavior</th>
        <th>Comment</th>
        <th>Action</th>
    </tr>
<?php while($row = $result->fetch_assoc()) { ?>
    <tr>
  
        <td><?= $row['username'] ?></td>
        <td><?= $row['subject'] ?></td>
        <td><?= $row['teaching_performance'] ?>/10</td>
        <td><?= $row['subject_expertise'] ?>/10</td>
        <td><?= $row['personality_behavior'] ?>/10</td>
        <td style="text-align: justify;"><?= $row['comment'] ?></td>
        <td>
           <div class="bot"><a href="delete_review.php?id=<?= $row['review_id'] ?>" onclick="return confirm('Are you sure you want to delete this?')">Delete</a></div>
        </td>
    </tr>
<?php } ?>
</table>   
</div>
    </section>
    <div class="main-container1">
    <div class="sub">
       <ul class="ul" style="list-style-type: none; padding-left: 0;">
    <li style="margin-bottom: 1px; padding-left: 5px;">10–9 - <strong>Excellent Teacher</strong></li>
    <li style="margin-bottom: 1px; padding-left: 5px;"> 8–7  — <strong>Very Satisfactory Teacher</strong></li>
    <li style="margin-bottom: 1px; padding-left: 5px;"> 6–4  — <strong>Good Teacher</strong></li>
    <li style="padding-left: 5px;">3–1 — <strong>Needs Improvement Teacher</strong></li>
</ul>
    </div>
    <div class="sub">
        <div class="serv">
    <?php
$query = "SELECT 
            AVG(teaching_performance) AS avg_tp, 
            AVG(subject_expertise) AS avg_se, 
            AVG(personality_behavior) AS avg_pb 
          FROM reviews";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$avg_tp = round($row['avg_tp'], 2);
$avg_se = round($row['avg_se'], 2);
$avg_pb = round($row['avg_pb'], 2);

echo "<div class='sub'>";
echo "<p>Average Teaching Performance:<strong> $avg_tp/10</strong></p>";
echo "<p>Average Subject Expertise:<strong> $avg_se/10</strong></p>";
echo "<p>Average Personality & Behavior:<strong> $avg_pb/10</strong></p>";

$max_val = max($avg_tp, $avg_se, $avg_pb);
$min_val = min($avg_tp, $avg_se, $avg_pb);

if ($max_val == $avg_tp) $strength = "Teaching Performance";
elseif ($max_val == $avg_se) $strength = "Subject Expertise";
else $strength = "Personality & Behavior";

if ($min_val == $avg_tp) $weakness = "Teaching Performance";
elseif ($min_val == $avg_se) $weakness = "Subject Expertise";
else $weakness = "Personality & Behavior";
echo "<p>Needs Improvement: <strong>$weakness</strong></p>";
echo "</div>";
?>
</div>
    </div>
  <div class="sub">
  <?php
  
  $query = "SELECT COUNT(*) AS total FROM reviews"; 
  $result = mysqli_query($conn, $query);
  $row = mysqli_fetch_assoc($result);
  $total_reviews = $row['total'];


  $query = "SELECT 
               AVG((teaching_performance + subject_expertise + personality_behavior)/3) AS overall_avg
            FROM reviews";
  $result = mysqli_query($conn, $query);
  $row = mysqli_fetch_assoc($result);
  $overall_avg = round($row['overall_avg'], 2);


$categories = [
    "Teaching Performance" => $avg_tp,
    "Subject Expertise" => $avg_se,
    "Personality & Behavior" => $avg_pb
];


arsort($categories);
$most_common_strength = array_key_first($categories);



  if ($overall_avg >= 9) {
      $general_status = "Excellent Teacher";
  } elseif ($overall_avg >= 7) {
      $general_status = "Very Satisfactory Teacher";
  } elseif ($overall_avg >= 4) {
      $general_status = "Good Teacher";
  } else {
      $general_status = "Needs Improvement Teacher";
  }
  ?>

  <p>Total Student Reviews:<strong> <?= $total_reviews ?></strong></p>
  <p>Overall Average Rating:<strong><?= $overall_avg ?>/10</strong></p>
  <p>Strength: <strong><?= $most_common_strength ?></strong></p>
  <p>General Status: <strong><span class="status"> <?= $general_status ?></span></strong></p>
</div>
</div>
    </div>






 
</body>
</html>




