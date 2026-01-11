<?php
// Inclure la connexion
include 'C:\Users\pc\OneDrive - edu.umi.ac.ma\Desktop\HAN-Project\components\conect.php';

// Vérifier que la connexion est bien établie
if (!isset($conn) || $conn === null) {
    die("Erreur de connexion à la base de données.");
}

// Récupérer l'ID de l'utilisateur
if (isset($_COOKIE['teacher_id'])) {
    $teacher_id = $_COOKIE['teacher_id'];
} else {
    $teacher_id = '';
}

// Initialiser les compteurs
$total_contents = $total_playlists = $total_comments = $total_likes = 0;

// Exécuter les requêtes seulement si l'ID est fourni
if (!empty($teacher_id)) {
    $count_content = $conn->prepare("SELECT * FROM `content` WHERE teacher_id = ?");
    $count_content->execute([$teacher_id]);
    $total_contents = $count_content->rowCount();

    $count_playlist = $conn->prepare("SELECT * FROM `playlist` WHERE teacher_id = ?");
    $count_playlist->execute([$teacher_id]);
    $total_playlists = $count_playlist->rowCount();

    $count_comments = $conn->prepare("SELECT * FROM `comments` WHERE teacher_id = ?");
    $count_comments->execute([$teacher_id]);
    $total_comments = $count_comments->rowCount();

    $count_likes = $conn->prepare("SELECT * FROM `likes` WHERE teacher_id = ?");
    $count_likes->execute([$teacher_id]);
    $total_likes = $count_likes->rowCount();

    // Récupérer le nom du profil
    $select_profile = $conn->prepare("SELECT name FROM `teacher` WHERE id = ?");
    $select_profile->execute([$teacher_id]);
    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
} else {
    $fetch_profile = ['name' => 'Guest'];
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
<!-- font awesome cdn link -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
 <!-- custom css file link -->
  <link rel="stylesheet" href="../css/admin-style.css">


</head>
<body>
    

<!-- header section link -->
<?php include 'C:\Users\pc\OneDrive - edu.umi.ac.ma\Desktop\HAN-Project\components\admin_header.php';?>



<!-- dashbord section starts -->
<section class="dashbord">
  <h1 class="heading">dashboard</h1>

<div class="box-container">

<div class="box">

<h3>Welcome!</h3>

<h3><?= $fetch_profile['name'];?></h3>
<a href="profile.php" class="btn">view profile</a>


</div>


<div class="box">

<h3><?= $total_contents; ?></h3>

<h3> contents uploaded</h3>
<a href="add_content.php" class="btn">add new content</a>


</div>


<div class="box">

<h3><?= $total_playlists; ?></h3>

<h3> playlists uploaded</h3>
<a href="add_playlist.php" class="btn">add new playlist</a>


</div>

<div class="box">

<h3><?= $total_likes; ?></h3>

<h3>total likes </h3>
<a href="content.php" class="btn">view content</a>
</div>

<div class="box">

<h3><?= $total_comments; ?></h3>

<h3> total comments</h3>
<a href="comments.php" class="btn">viwe comments</a>


</div>

<div class="box">
         <h3>quick select</h3>
         <p>login or register</p>
         <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
            <a href="register.php" class="option-btn">register</a>
         </div>
      </div>


</div>

</section>













<!-- dashbord section ends -->
























<!-- footer section link -->
<?php include 'C:\Users\pc\OneDrive - edu.umi.ac.ma\Desktop\HAN-Project\components\footer.php';?>


<!-- custom js file link -->
 <script src="../js/admin-script.js"></script>



</body>
</html>
