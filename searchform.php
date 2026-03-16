<?php
?>
<form role="search" method="get" action="<?php echo esc_url(home_url("/")); ?>" class="w-full lg:w-auto">
    <label for="header-search"></label>
    <div class="flex items-center rounded-lg border border-white/25 bg-white/10 px-2">
        <input id="header-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Rechercher un cours..." class="w-full bg-transparent px-2 py-2 text-sm text-white placeholder:text-white/70 focus:outline-none lg:w-56">
        <button type="submit" class="rounded-md bg-cyan-600 px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-white transition hover:bg-cyan-500">
            Rechercher
        </button>
    </div>
</form>
