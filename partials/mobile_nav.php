<!-- partials/mobile_nav.php -->
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$in_views = strpos($_SERVER['PHP_SELF'], '/views/') !== false;
$prefix = $in_views ? '../' : '';
$view_prefix = $in_views ? '' : 'views/';
?>
<div class="mobile-nav">
    <a href="<?php echo $prefix; ?>dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-house"></i>
    </a>
    <a href="<?php echo $view_prefix; ?>clientes.php" class="<?php echo $current_page == 'clientes.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-users"></i>
    </a>
    <a href="<?php echo $view_prefix; ?>productos.php" class="<?php echo $current_page == 'productos.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-box"></i>
    </a>
    <a href="<?php echo $view_prefix; ?>pedidos.php" class="<?php echo $current_page == 'pedidos.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-cart-shopping"></i>
    </a>
    <a href="<?php echo $prefix; ?>logout.php" style="opacity: 1; color: #ff4444;">
        <i class="fa-solid fa-right-from-bracket"></i>
    </a>
</div>
