<?php
@include_once __DIR__ . '/conect.php';

$user_id = 1; // Replace with real session or logic
?>

<header class="header">
    <section class="flex">
        <a href="dashboard.php" class="logo">HANacademy</a>

        <form action="search_page.php" method="post" class="search-form">
            <input type="text" placeholder="Search here..." required maxlength="100" name="search_box">
            <button class="fas fa-search" name="search-btn"></button>
        </form>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="search-btn" class="fas fa-search"></div>
            <div id="user-btn" class="fas fa-user"></div>
            <div id="toggle-btn" class="fas fa-sun"></div>
        </div>

       

        <div class="profile">
            <?php
            if (isset($conn)) {
                $select_profile = $conn->prepare("SELECT * FROM `teacher` WHERE id = ?");
                $select_profile->execute([$user_id]);
                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" alt="">
                    <span><?= $fetch_profile['name']; ?></span>
                    <span><?= $fetch_profile['profession']; ?></span>
                    <a href="profile.php" class="btn">view profile</a>
                    
                    <div class="flex-btn">
                    <a href="login.php" class="option-btn">login</a>
                    <a href="register.php" class="option-btn">register</a>
                    </div>
                    <a href="../components/admin_logout.php" onclick="return confirm
                    ('logout from this website?');" class="delete-btn">logout</a>

                    <?php
                } else {
                    echo "<span>No profile found</span>";
                }
            } else {
                // echo "<span>Database error</span>";
            
            ?>
            <h3 style="text-align: center;">please login first</h3>
             <div class="flex-btn">
                    <a href="login.php" class="option-btn">login</a>
                    <a href="register.php" class="option-btn">register</a>
                    </div>

            <?php
            }
            ?>
        </div>
    </section>
</header>

<!-- side bar section starts -->

<div class="side-bar">

<div id="close-bar"><i class="fas fa-times"></i></div>

<div class="profile">
            <?php
            if (isset($conn)) {
                $select_profile = $conn->prepare("SELECT * FROM `teacher` WHERE id = ?");
                $select_profile->execute([$user_id]);
                if ($select_profile->rowCount() > 0) {
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" alt="">
                    <span><?= $fetch_profile['name']; ?></span>
                    <span><?= $fetch_profile['profession']; ?></span>
                    <a href="profile.php" class="btn">view profile</a>
                    
                    <div class="flex-btn">
                    <a href="login.php" class="option-btn">login</a>
                    <a href="register.php" class="option-btn">register</a>
                    </div>
                    <a href="../components/admin_logout.php" onclick="return confirm
                    ('logout from this website?');" class="delete-btn">logout</a>

                    <?php
                } else {
                    echo "<span>No profile found</span>";
                }
            } else {
                // echo "<span>Database error</span>";
            
            ?>
            <h3 style="text-align: center;">please login first</h3>
             <div class="flex-btn">
                    <a href="login.php" class="option-btn">login</a>
                    <a href="register.php" class="option-btn">register</a>
                    </div>

            <?php
            }
            ?>
        </div>

<nav class="navbar">
    <a href="dashbord.php"><i class="fas fa-home"></i><span>home</span></a>
    <a href="playlists.php"><i class="fas fa-bars-staggered"></i><span>playlist</span></a>
    <a href="content.php"><i class="fas fa-graduation-cap"></i><span>contants</span></a>
    <a href="comments.php"><i class="fas fa-comment"></i><span>comments</span></a>
    <a href="../components/admin_logout.php" onclick="return confirm
                    ('logout from this website?');" class="delete-btn"><i class="fas fa-right-from-bracket"></i><span>logout</span></a>
</nav>

</div>


















<!-- side bar section ends -->