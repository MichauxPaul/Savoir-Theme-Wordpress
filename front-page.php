<?php get_header(); ?>
<?php
/* on récupère les article de la catégorie "blog" via le slug "blog" */
$blog_category = get_term_by("slug", "blog", "category");
/* si le slug "blog" n'existe pas on essaye via le nom */
if (!$blog_category) {
    $blog_category = get_term_by("name", "Blog", "category");
}
?>

<section class="py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <?php
                    if (have_posts()) :
                        while (have_posts()) :
                            the_post();
                            ?>
                            <article class="max-w-none leading-relaxed text-slate-700 [&>h2]:mb-3 [&>h2]:mt-8 [&>h2]:text-center [&>h2]:text-2xl [&>h2]:font-bold [&>p]:mb-4 [&>a]:font-semibold [&>a]:text-cyan-700 [&>a]:underline">
                                <?php the_content(); ?>
                            </article>
                        <?php
                        endwhile;
                    endif;
                    ?>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-xl font-bold text-slate-900">Nouvelles</h3>
                <?php
                $latest_posts = new WP_Query([
                    "post_type" => "post",
                    "posts_per_page" => 3,
                    "orderby" => "date",
                    "order" => "ASC",
                    /* on vérifie  que la catégorie "blog" existe et on retoune son term_id pour afficher que les article de blog sinon on retoune rien */
                    "cat" => (function () use ($blog_category) {
                        if ($blog_category) {
                            return (int) $blog_category->term_id;
                        }
                        return -1;
                    })(),
                ]);

                if ($latest_posts->have_posts()) :
                    while ($latest_posts->have_posts()) :
                        $latest_posts->the_post();
                        ?>
                        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md">
                            <h4 class="text-base font-bold text-slate-900">
                                <?php the_title(); ?>
                            </h4>
                            <p class="mt-2 text-sm text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                            <a class="mt-3 inline-block text-sm font-semibold text-cyan-700 hover:text-cyan-800" href="<?php the_permalink(); ?>">
                                Lire plus
                            </a>
                        </article>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-end justify-between gap-4">
            <h3 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">Les derniers cours ajouté</h3>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            <?php
            $courses_query = new WP_Query([
                "post_type" => "post",
                "posts_per_page" => 4,
                /* exclure les articles ayant comme catégorie "blog" */
                "category__not_in" => (function () use ($blog_category) {
                    if ($blog_category) {
                        return [(int) $blog_category->term_id];
                    }
                    return [];
                })(),
            ]);

            if ($courses_query->have_posts()) :
                while ($courses_query->have_posts()) :
                    $courses_query->the_post();
                    ?>
                    <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <a class="block" href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail("medium_large", ["class" => "h-44 w-full object-cover transition duration-500 group-hover:scale-105"]); ?>
                            <?php endif; ?>
                        </a>
                        <div class="p-4">
                            <h4 class="text-lg font-bold leading-snug text-slate-900">
                                <span class="transition duration-300 group-hover:text-cyan-700"><?php the_title(); ?></span>
                            </h4>
                            <p class="mt-2 text-sm text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p>
                            <a class="mt-4 inline-block text-sm font-semibold text-cyan-700 transition duration-300 group-hover:translate-x-1 group-hover:text-cyan-800" href="<?php the_permalink(); ?>">
                                Voir l'article complet
                            </a>
                        </div>
                    </article>
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_footer();
