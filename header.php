<!DOCTYPE html>
<html lang="en"><?php language_attributes(); ?>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
    <nav class="site-nav">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'menu_class'=> 'main_menu'
            ) );
    
     ?>
     </nav>
     
    </head>
