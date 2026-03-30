<template>
  <div class="relative flex min-h-screen flex-col bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 font-body">
    <AppHeader />

    <main class="flex-1 w-full flex flex-col overflow-x-hidden pb-20 md:pb-0 pt-16">
      <slot />
    </main>

    <AppFooter />
  </div>
</template>
