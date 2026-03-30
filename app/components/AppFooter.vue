<template>
  <div>
    <!-- Desktop Footer -->
    <footer class="bg-white dark:bg-background-dark border-t-3 border-border-brutal dark:border-slate-700 py-12">
      <div class="container mx-auto px-4 lg:px-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
          <div class="flex flex-col gap-4">
            <div class="flex items-center">
              <img src="/logo.png" alt="PermataPress" class="h-10 w-auto" />
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-body">Penerbit buku berkualitas berbasis di Surabaya, menginspirasi melalui literasi sejak 2010.</p>
            <div class="flex gap-3">
              <a href="#" class="w-10 h-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark flex items-center justify-center text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:bg-primary hover:text-white hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all">
                <span class="material-symbols-outlined text-lg">social_leaderboard</span>
              </a>
              <a href="#" class="w-10 h-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark flex items-center justify-center text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:bg-primary hover:text-white hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all">
                <span class="material-symbols-outlined text-lg">photo_camera</span>
              </a>
              <a href="#" class="w-10 h-10 border-2 border-border-brutal dark:border-slate-600 bg-white dark:bg-surface-dark flex items-center justify-center text-slate-600 dark:text-slate-300 shadow-brutal-sm hover:bg-primary hover:text-white hover:shadow-brutal hover:-translate-x-[1px] hover:-translate-y-[1px] active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all">
                <span class="material-symbols-outlined text-lg">alternate_email</span>
              </a>
            </div>
          </div>
          <div>
            <h3 class="font-heading font-bold uppercase tracking-wide mb-4">Quick Links</h3>
            <ul class="flex flex-col gap-3 text-sm text-slate-500 dark:text-slate-400 font-body">
              <li><NuxtLink to="/katalog" class="hover:text-primary transition-colors font-medium">Katalog</NuxtLink></li>
              <li><a href="#" class="hover:text-primary transition-colors font-medium">Brands</a></li>
              <li><NuxtLink to="/checkout" class="hover:text-primary transition-colors font-medium">Keranjang</NuxtLink></li>
            </ul>
          </div>
          <div>
            <h3 class="font-heading font-bold uppercase tracking-wide mb-4">Support</h3>
            <ul class="flex flex-col gap-3 text-sm text-slate-500 dark:text-slate-400 font-body">
              <li><NuxtLink to="/contact" class="hover:text-primary transition-colors font-medium">Contact</NuxtLink></li>
              <li><a href="#" class="hover:text-primary transition-colors font-medium">Terms &amp; Condition</a></li>
              <li><a href="#" class="hover:text-primary transition-colors font-medium">Privacy Policy</a></li>
              <li><a href="#" class="hover:text-primary transition-colors font-medium">Sitemap</a></li>
            </ul>
          </div>
          <div>
            <h3 class="font-heading font-bold uppercase tracking-wide mb-4">Kantor</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed font-body">
              Jl. Simo Rukun 5/9-AA<br/>
              Sukomanunggal - Surabaya
            </p>
            <div class="mt-3 flex flex-col gap-1.5 text-sm text-slate-500 dark:text-slate-400 font-body">
              <a href="mailto:info@permatapress.co.id" class="hover:text-primary transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-base">mail</span>
                info@permatapress.co.id
              </a>
              <a href="tel:+6281330953978" class="hover:text-primary transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-base">phone</span>
                0813 3095 3978
              </a>
            </div>
          </div>
        </div>
        <div class="border-t-2 border-border-brutal dark:border-slate-700 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
          <p class="text-sm text-slate-500 font-body">&copy; 2026 PermataPress. All rights reserved.</p>
          <p class="text-sm text-slate-500 font-body">Develop by <span class="font-heading font-bold text-slate-700 dark:text-slate-300">abie IT Solutions</span></p>
        </div>
      </div>
    </footer>

    <!-- Mobile Bottom Navigation -->
    <nav aria-label="Mobile navigation" class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white dark:bg-background-dark border-t-3 border-border-brutal dark:border-slate-700 px-6 py-3">
      <div class="flex justify-between items-center max-w-md mx-auto">
        <NuxtLink to="/" class="flex flex-col items-center gap-1 text-primary">
          <span class="material-symbols-outlined fill-1">home</span>
          <span class="text-[10px] font-heading font-bold uppercase tracking-tight">Beranda</span>
        </NuxtLink>
        <NuxtLink to="/katalog" class="flex flex-col items-center gap-1 text-slate-400 dark:text-slate-500">
          <span class="material-symbols-outlined">menu_book</span>
          <span class="text-[10px] font-heading font-bold uppercase tracking-tight">Katalog</span>
        </NuxtLink>
        <NuxtLink to="/checkout" class="flex flex-col items-center gap-1 text-slate-400 dark:text-slate-500 relative">
          <span class="material-symbols-outlined">shopping_cart</span>
          <span class="text-[10px] font-heading font-bold uppercase tracking-tight">Keranjang</span>
        </NuxtLink>
        <a href="#" class="flex flex-col items-center gap-1 text-slate-400 dark:text-slate-500">
          <span class="material-symbols-outlined">person</span>
          <span class="text-[10px] font-heading font-bold uppercase tracking-tight">Akun</span>
        </a>
      </div>
    </nav>
  </div>
</template>
