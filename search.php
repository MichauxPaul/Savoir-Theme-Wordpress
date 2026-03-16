<?php get_header(); ?>

<section class="py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-cyan-700">Recherche</p>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">
                Resultats pour : "<?php echo esc_html(get_search_query()); ?>"
            </h1>
            <p class="mt-3 text-sm text-slate-600 sm:text-base">
                <?php echo (int) $wp_query->found_posts; ?> résultat(s) trouvé(s).
            </p>
        </div>

        <?php if (have_posts()) : ?>
            <div class="space-y-5">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                        <div class="grid gap-0 md:grid-cols-4">
                            <a class="block md:col-span-1" href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail("medium_large", ["class" => "h-52 w-full object-cover md:h-full"]); ?>
                                <?php endif; ?>
                            </a>
                            <div class="p-5 md:col-span-3 sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500"><?php echo esc_html(get_the_date()); ?></p>
                                <h2 class="mt-2 text-2xl font-bold text-slate-900"><?php the_title(); ?></h2>
                                <p class="mt-3 text-sm text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 36)); ?></p>
                                <a class="mt-4 inline-block text-sm font-semibold text-cyan-700 transition hover:text-cyan-800" href="<?php the_permalink(); ?>">
                                    Lire le cours
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

        <?php else : ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                <h2 class="text-2xl font-bold text-slate-900">Aucun résultat</h2>
                <p class="mt-3 text-sm text-slate-600 sm:text-base">
                    Aucun contenu ne correspond à votre recherche. Essayez un autre mot-cle.
                </p>
                <a class="mt-6 inline-flex rounded-lg bg-cyan-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-cyan-600" href="<?php echo esc_url(home_url("/")); ?>">
                    Retour à l'accueil
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
