<nav>
    <a class="<?php if ($nav === "index"): ?>active<?php endif; ?>" href="index.php">Home</a>
    <a class="<?php if ($nav === "profile"): ?>active<?php endif; ?>" href="profile.php">Mon Profile</a>
        
    <?php if (is_connected()): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a class="<?php if ($nav === "login"): ?>active<?php endif; ?>" href="login.php">Login</a>
    <?php endif; ?>
</nav>