
<?php get_header(); ?>


<?php
//on récupère la catégorie avec le slug "blog"
$blog_category = get_term_by("slug", "blog", "category");
// Si la catégorie n'existe pas, on tente par le nom "Blog"
if (!$blog_category) {
    $blog_category = get_term_by("name", "Blog", "category");
}

// on récupère la catégorie "uncategorized" par son slug
$uncategorized_category = get_term_by("slug", "uncategorized", "category");
// Si elle n'existe pas, on tente par le nom français
if (!$uncategorized_category) {
    $uncategorized_category = get_term_by("name", "Non classe", "category");
}

// Valeur par défaut du filtre de catégorie (slug)
$selected_course_cat_slug = "";
// Si un paramètre GET course_cat existe, on le récupère et le nettoie
if (isset($_GET["course_cat"])) {
    $selected_course_cat_slug = sanitize_key(wp_unslash($_GET["course_cat"]));
}

// Valeur par défaut de la catégorie sélectionnée
$selected_course_cat = null;
// Si un slug a été choisi, on récupère l'objet catégorie correspondant
if ($selected_course_cat_slug) {
    $selected_course_cat = get_category_by_slug($selected_course_cat_slug);
}

// on récupère toutes les catégories pour les filtres
$course_categories = get_categories([
    "taxonomy" => "category",
    // Exclure les catégories blog et non classé
    "exclude" => array_values(array_filter([
        (function () use ($blog_category) {
            if ($blog_category) {
                return (int) $blog_category->term_id;
            }
            return 0;
        })(),
        (function () use ($uncategorized_category) {
            if ($uncategorized_category) {
                return (int) $uncategorized_category->term_id;
            }
            return 0;
        })(),
    ])),
]);
// Arguments de la requête des cours
$courses_query_args = [
    // On récupère uniquement des articles
    "post_type" => "post",
    "posts_per_page" => 12,
    // Exclut la catégorie blog des cours
    "category__not_in" => (function () use ($blog_category) {
        if ($blog_category) {
            return [(int) $blog_category->term_id];
        }
        return [];
    })(),
];

// Si une catégorie est sélectionnée, on filtre la requête
if ($selected_course_cat) {
    $courses_query_args["category_name"] = $selected_course_cat->slug;
}

// Exécute la requête des cours
$courses_query = new WP_Query($courses_query_args);
?>


<section class="py-12 sm:py-16"> 
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"> 
        <!-- Carte d'intro -->
        <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"> 
            <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Tous les cours disponibles</h1> 
            <p class="mt-3 text-sm text-slate-600 sm:text-base"> 
                Parcourez tous les cours de la plateforme et ouvrez celui qui vous interesse.
            </p>
            <!-- Zone des filtres -->
            <div class="mt-5 flex flex-wrap gap-2"> 
                <!-- Lien toutes catégories -->
                <a href="<?php echo esc_url(get_permalink(get_option("page_for_posts"))); ?>" class="<?php if ($selected_course_cat) { echo "bg-slate-100 text-slate-700 hover:bg-slate-200"; } else { echo "bg-cyan-700 text-white hover:bg-cyan-600"; } ?> rounded-full px-3 py-1.5 text-sm font-semibold transition"> 
                    Toutes les categories
                </a>
                <!-- Boucle catégories -->
                <?php foreach ($course_categories as $course_category) : ?>
                    <!-- Lien catégorie --> 
                    <a href="<?php echo esc_url(add_query_arg("course_cat", $course_category->slug, get_permalink(get_option("page_for_posts")))); ?>" class="<?php if ($selected_course_cat && (int) $selected_course_cat->term_id === (int) $course_category->term_id) { echo "bg-cyan-700 text-white hover:bg-cyan-600"; } else { echo "bg-slate-100 text-slate-700 hover:bg-slate-200"; } ?> rounded-full px-3 py-1.5 text-sm font-semibold transition"> 
                        <!-- Nom catégorie -->
                        <?php echo esc_html($course_category->name); ?> 
                    </a>
                <?php endforeach; ?> 
            </div>
        </div>

        <!-- Si on a des cours -->
        <?php if ($courses_query->have_posts()) : ?> 
            <!-- Grille de cours -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Boucle posts --> 
                <?php while ($courses_query->have_posts()) : $courses_query->the_post(); ?>
                    <!-- Carte cours --> 
                    <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl"> 
                        <!-- Lien vers le cours -->
                        <a class="block" href="<?php the_permalink(); ?>"> 
                            <?php if (has_post_thumbnail()) : ?> 
                                <?php the_post_thumbnail("medium_large", ["class" => "h-48 w-full object-cover transition duration-500 group-hover:scale-105"]); ?> 
                            <?php endif; ?> 
                        </a>
                        <!-- Contenu de la carte -->
                        <div class="p-5"> 
                            <h2 class="text-xl font-bold text-slate-900"><?php the_title(); ?></h2> 
                            <p class="mt-2 text-sm text-slate-600"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p> 
                            <a class="mt-4 inline-block text-sm font-semibold text-cyan-700 transition duration-300 group-hover:translate-x-1 group-hover:text-cyan-800" href="<?php the_permalink(); ?>"> 
                                Voir le cours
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
