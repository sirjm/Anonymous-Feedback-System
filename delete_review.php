<?php session_start();
include("config.php"); 

 if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    die("Access denied. Admins only."); } 
    if (isset($_GET['id'])) { $id = intval($_GET['id']); 
    $sql = $conn->prepare("DELETE FROM reviews WHERE review_id = ?"); 
    $sql->bind_param("i", $id); if ($sql->execute()) 
    { echo "
        <script>
        alert('Review deleted successfully.'); 
    window.location.href='admin_dashboard.php';
    </script>"; } 
    else {
         echo "
         <script>
         alert('Failed to delete review.'); 
         window.location.href='admin_dashboard.php';</script>"; } } 
         else { 
            echo "<script>
            alert('Invalid request.'); 
         window.location.href='admin_dashboard.php';
         </script>"; } ?> 