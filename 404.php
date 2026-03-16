<?php get_header(); ?>

<section class="bg-slate-50 py-16 sm:py-24">
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm sm:p-10">
            <p class="text-sm font-bold uppercase tracking-wider text-cyan-700">Erreur 404</p>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900 sm:text-4xl">Page introuvable</h1>
            <p class="mx-auto mt-4 max-w-xl text-sm text-slate-600 sm:text-base">
                Oups. La page que vous cherchez n'existe pas.
            </p>
            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a class="rounded-lg bg-cyan-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-cyan-600" href="<?php echo esc_url(home_url('/')); ?>">
                    Retour a l'accueil
                </a>
                <a class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100" href="<?php echo esc_url(home_url('/les-cours')); ?>">
                    Voir les cours
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
