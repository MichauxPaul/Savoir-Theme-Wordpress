<?php

function wdep_enqueue_styles_and_scripts()
{
    wp_enqueue_style("theme-meta", get_stylesheet_uri(), [], wp_get_theme()->get("Version"));

    $tailwind_file = get_stylesheet_directory() . "/assets/css/theme.css";
    if (file_exists($tailwind_file)) {
        wp_enqueue_style(
            "theme-tailwind",
            get_stylesheet_directory_uri() . "/assets/css/theme.css",
            ["theme-meta"],
            filemtime($tailwind_file)
        );
    }
}
add_action("wp_enqueue_scripts", "wdep_enqueue_styles_and_scripts");

function wdep_theme_setup()
{
    add_theme_support("title-tag");
    add_theme_support("post-thumbnails");
    add_theme_support("custom-header", [
        "width" => 1920,
        "height" => 1080,
        "flex-width" => true,
        "flex-height" => true,
    ]);

    add_theme_support("custom-logo", [
        'width'                => 280,
        'height'               => 120,
        'flex-height'          => true,
        'flex-width'           => true,
        'unlink-homepage-logo' => false,
    ]);

    register_nav_menus([
        "primary" => "Menu principal",
    ]);
}
add_action("after_setup_theme", "wdep_theme_setup");


