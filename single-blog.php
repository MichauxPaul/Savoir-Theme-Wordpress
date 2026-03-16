<?php get_header(); ?>

<section class="py-12 sm:py-16"> 
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8"> 
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?> 
            <a href="<?php echo esc_url(home_url("/blog")); ?>" class="inline-flex items-center rounded-md bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200"> 
                Retour au blog
            </a>

            <!-- Carte article -->
            <article class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"> 
                <?php if (has_post_thumbnail()) : ?> 
                    <?php the_post_thumbnail("full", ["class" => "h-auto max-h-[420px] w-full object-cover"]); ?> 
                <?php endif; ?> 

                <!-- Contenu de l'article -->
                <div class="p-6 sm:p-8"> 
                    <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl"><?php the_title(); ?></h1> 

                    <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-slate-600"> 
                        <span><?php echo esc_html(get_the_date()); ?></span> 
                    </div>

                    <!-- Styles du contenu -->
                    <div class="mt-6 max-w-none leading-relaxed text-slate-700 [&>h1]:mb-4 [&>h1]:text-3xl [&>h1]:font-extrabold [&>h2]:mb-3 [&>h2]:mt-8 [&>h2]:text-2xl [&>h2]:font-bold [&>h3]:mb-2 [&>h3]:mt-6 [&>h3]:text-xl [&>h3]:font-bold [&>p]:mb-4 [&>ul]:mb-4 [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:mb-4 [&>ol]:list-decimal [&>ol]:pl-5 [&>a]:font-semibold [&>a]:text-cyan-700 [&>a]:underline"> 
                        <?php the_content(); ?> 
                    </div>
                </div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</section>

<?php get_footer(); ?>
