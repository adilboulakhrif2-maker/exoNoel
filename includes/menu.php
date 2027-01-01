<nav>
    <a class="<?php if ($nav === "index"): ?>active<?php endif; ?>" href="index.php">Home</a>
    <a class="<?php if ($nav === "profile"): ?>active<?php endif; ?>" href="profile.php">Mon Profile</a>

    <?php if (is_connected()): ?>
        <a class="<?php if ($nav === "addition"): ?>active<?php endif; ?>" href="addition.php">Addition</a>
        <a class="<?php if ($nav === "soustraction"): ?>active<?php endif; ?>" href="soustraction.php">Soustraction</a>
        <a class="<?php if ($nav === "multiplication"): ?>active<?php endif; ?>" href="multiplication.php">Multiplication</a>
        <a class="<?php if ($nav === "division"): ?>active<?php endif; ?>" href="division.php">Division</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a class="<?php if ($nav === "login"): ?>active<?php endif; ?>" href="login.php">Login</a>
    <?php endif; ?>
</nav>