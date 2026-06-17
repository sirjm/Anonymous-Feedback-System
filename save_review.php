<?php
session_start();
include("config.php"); 

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['userid']; 
    $subject = trim($_POST['subject']);
    $teaching_performance = $_POST['teaching_performance'];
    $subject_expertise = $_POST['subject_expertise'];
    $personality_behavior = $_POST['personality_behavior'];
    $comment = trim($_POST['comment']); 


    if (
        empty($subject) || 
        empty($teaching_performance) || 
        empty($subject_expertise) || 
        empty($personality_behavior)
    ) {
        echo "<script>
                alert('Please fill in all fields before submitting.');
                window.history.back();
              </script>";
        exit();
    }


    $sql = "INSERT INTO reviews 
                (user_id, subject, teaching_performance, subject_expertise, personality_behavior, comment) 
            VALUES 
                ('$user_id', '$subject', '$teaching_performance', '$subject_expertise', '$personality_behavior', '$comment')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Review Submitted Successfully!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error:" . $conn->error;
    }
}
?>
