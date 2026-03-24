<?php

function generatePortfolio($dir) {
    $images = glob($dir . "/*.{jpg,jpeg,png,webp}", GLOB_BRACE);

    foreach ($images as $img) {
        $name = pathinfo($img, PATHINFO_FILENAME);

        echo '<div class="portfolio-item">';
        echo '<img src="' . $img . '" alt="' . $name . '">';
        echo '<p>' . $name . '</p>';
        echo '</div>';
    }
}