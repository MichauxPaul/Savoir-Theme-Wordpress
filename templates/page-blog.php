<?php
/*
Template Name: Blog
*/
get_header();
?>

<?php
/* on récupère les article de la catégorie "blog" via le slug "blog" */
$blog_category = get_term_by("slug", "blog", "category");
/* si le slug "blog" n'existe pas on essaye via le nom */
if (!$blog_category) {
    $blog_category = get_term_by("name", "Blog", "category");
}

$paged = 1;
/* construction de la liste d'aticle */
$blog_query = new WP_Query([
    "post_type" => "post",
    "posts_per_page" => 9,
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
?>

<section class="py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Articles de blog</h1>
            <p class="mt-3 text-sm text-slate-600 sm:text-base">
                Retrouvez les nouvelles, mises à jour et contenus publiés sur la plateforme.
            </p>
        </div>

        <?php if ($blog_query->have_posts()) : ?>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                    <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <a class="block" href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail("medium_large", ["class" => "h-48 w-full object-cover transition duration-500 group-hover:scale-105"]); ?>
                            <?php endif; ?>
                        </a>
                        <div class="p-5">
                            <h2 class="text-xl font-bold text-slate-900"><?php the_title(); ?></h2>
                            <p class="mt-2 text-sm text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                            <a class="mt-4 inline-block text-sm font-semibold text-cyan-700 transition duration-300 group-hover:translate-x-1 group-hover:text-cyan-800" href="<?php the_permalink(); ?>">
                                Lire l'article complet
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php wp_reset_postdata(); ?>

<?php get_footer(); ?>
