<?php
require_once 'templates/Document.php';

/**
 * Define custom head content
 */
function customHead()
{
    ?>

    <?php
}

/**
 * Extend the body content
 */
function customBody()
{
    require_once 'components/home/hero.section.php';
    require_once 'components/home/trending.section.php';
    ?>

    <?php
}
?>