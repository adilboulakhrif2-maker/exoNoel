<nav>
    <ul class="menu">
        <li><a class="<?php if ($nav === "index"): ?>active<?php endif; ?>" href="index.php">Home</a></li>
        <li><a class="<?php if ($nav === "profile"): ?>active<?php endif; ?>" href="profile.php">Mon Profile</a></li>

        <?php if (is_connected()): ?>
            <li>
                <a>Calculatrice</a>
                <ul class="sous-menu">
                    <li><a class="<?php if ($nav === "addition"): ?>active<?php endif; ?>" href="addition.php">Addition</a></li>
                    <li><a class="<?php if ($nav === "soustraction"): ?>active<?php endif; ?>" href="soustraction.php">Soustraction</a></li>
                    <li><a class="<?php if ($nav === "multiplication"): ?>active<?php endif; ?>" href="multiplication.php">Multiplication</a></li>
                    <li><a class="<?php if ($nav === "division"): ?>active<?php endif; ?>" href="division.php">Division</a></li>
                </ul>
            </li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a class="<?php if ($nav === "login"): ?>active<?php endif; ?>" href="login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>