<?php

function generateSlides() {
    $json = file_get_contents(__DIR__ . "/data/datas.json");
    $data = json_decode($json, true);

    if (!isset($data['text_banner'])) {
        return;
    }

    foreach ($data['text_banner'] as $image => $text) {
        echo '<div class="slide fade">';
        echo '<img src="img/' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($image) . '">';
        echo '<div class="slide-text">' . htmlspecialchars($text) . '</div>';
        echo '</div>';
    }
}

function generatePortfolio() {
    $json = file_get_contents(__DIR__ . "/data/datas.json");
    $data = json_decode($json, true);

    if (!isset($data['portfolio'])) {
        return;
    }

    $count = 0;

    foreach ($data['portfolio'] as $item) {
        if ($count % 4 == 0) {
            echo '<div class="row">';
        }

        $image = htmlspecialchars($item['image']);
        $title = htmlspecialchars($item['title']);
        $url = htmlspecialchars($item['url']);

        echo '<div class="col-25 portfolio text-white text-center">';
        echo '<a href="' . $url . '" target="_blank" style="color: inherit; text-decoration: none; display: block;">';
        echo '<img src="' . $image . '" alt="' . $title . '" style="width: 100%; height: auto; display: block;">';
        echo '<p>' . $title . '</p>';
        echo '</a>';
        echo '</div>';

        $count++;

        if ($count % 4 == 0) {
            echo '</div>';
        }
    }

    if ($count % 4 != 0) {
        echo '</div>';
    }
}