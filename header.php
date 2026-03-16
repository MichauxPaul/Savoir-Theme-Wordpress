<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo("charset") ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="relative overflow-hidden bg-slate-950 text-white shadow-lg">
        <div class="pointer-events-none absolute inset-0 bg-linear-to-br from-sky-900 via-slate-900 to-cyan-900/90"></div>
        <div class="pointer-events-none absolute -left-20 top-10 h-56 w-56 rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-20 bottom-8 h-64 w-64 rounded-full bg-sky-300/15 blur-3xl"></div>

        <nav class="absolute inset-x-0 top-0 z-20 border-b border-white/20 bg-slate-950/70 backdrop-blur">
            <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div class="flex min-w-0 items-center gap-8">
                    <div class="shrink-0 [&_.custom-logo]:h-10 [&_.custom-logo]:w-auto [&_.custom-logo-link]:block">
                        <?php
                        if (has_custom_logo()) {
                            the_custom_logo();
                        } else {
                            ?>
                            <a href="<?php echo esc_url(home_url("/")); ?>" class="text-sm font-bold text-white">
                                <?php bloginfo("name"); ?>
                            </a>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="min-w-0">
                        <?php
                        wp_nav_menu([
                            "theme_location" => "primary",
                            "container" => false,
                            "menu_class" => "flex flex-wrap items-center gap-3 text-sm font-semibold text-white/90 [&>li>a]:rounded-md [&>li>a]:px-3 [&>li>a]:py-2 [&>li>a]:transition [&>li>a]:hover:bg-white/15 [&>li>a]:hover:text-white [&_.current-menu-item>a]:bg-white [&_.current-menu-item>a]:text-slate-900 [&_.current_page_item>a]:bg-white [&_.current_page_item>a]:text-slate-900",
                        ]);
                        ?>
                    </div>
                </div>
                <?php get_search_form(); ?>
            </div>
        </nav>

        <div class="relative z-10">
            <div class="mx-auto max-w-6xl px-4 py-16 pt-24 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl rounded-xl bg-black/35 px-5 py-4 text-center backdrop-blur-[1px] sm:px-6 sm:py-5">
                    <h1 class="text-3xl font-extrabold sm:text-4xl">
                        <a class="transition hover:text-cyan-200" href="<?php echo esc_url(home_url("/")); ?>">
                            <?php bloginfo("name"); ?>
                        </a>
                    </h1>
                    <p class="mt-2 text-sm text-white/90 sm:text-base"><?php bloginfo("description"); ?></p>
                </div>
            </div>
        </div>
    </header>

    <main>
