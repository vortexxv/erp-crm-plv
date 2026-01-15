<template>
  <!-- Conteneur Principal : Positionnement Flex pour mettre la Sidebar à gauche -->
  <div class="flex h-screen bg-[#0b1120] text-slate-300 font-sans overflow-hidden">
    
    <!-- 1. MENU LATÉRAL (SIDEBAR) -->
    <!-- Positionné à gauche, fixe en largeur, s'adapte sur mobile -->
    <aside class="w-20 lg:w-64 bg-[#111827] border-r border-slate-800 flex flex-col items-center py-6">
      <!-- Profil / Logo -->
      <div class="mb-10 text-center px-4">
        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center border-2 border-blue-400/30 mb-2 mx-auto shadow-lg shadow-blue-900/20">
          <span class="text-white font-bold">UN</span>
        </div>
        <span class="hidden lg:block text-[10px] uppercase tracking-[0.2em] font-bold text-slate-500">Your Name</span>
      </div>

      <!-- Liens de Navigation -->
      <nav class="w-full space-y-2 px-3">
        <!-- Dashboard Item -->
        <a href="#" class="flex items-center p-3 rounded-xl hover:bg-slate-800 transition group">
          <div class="w-5 h-5 bg-slate-700 rounded group-hover:bg-blue-500 transition-colors"></div>
          <span class="hidden lg:block ml-4 text-sm font-medium">Dashboard</span>
        </a>
        <!-- Chart Item (Actif comme sur l'image) -->
        <a href="#" class="flex items-center p-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-900/40">
          <div class="w-5 h-5 bg-white/20 rounded"></div>
          <span class="hidden lg:block ml-4 text-sm font-medium tracking-wide">Chart</span>
        </a>
        <a href="#" class="flex items-center p-3 rounded-xl hover:bg-slate-800 transition group">
          <div class="w-5 h-5 bg-slate-700 rounded group-hover:bg-blue-500 transition-colors"></div>
          <span class="hidden lg:block ml-4 text-sm font-medium text-slate-400">Apps</span>
        </a>
        <a href="#" class="flex items-center p-3 rounded-xl hover:bg-slate-800 transition group">
          <div class="w-5 h-5 bg-slate-700 rounded group-hover:bg-blue-500 transition-colors"></div>
          <span class="hidden lg:block ml-4 text-sm font-medium text-slate-400">Chat</span>
        </a>
        <a href="#" class="flex items-center p-3 rounded-xl hover:bg-slate-800 transition group mt-auto">
          <div class="w-5 h-5 bg-slate-700 rounded group-hover:bg-blue-500 transition-colors"></div>
          <span class="hidden lg:block ml-4 text-sm font-medium text-slate-400">Settings</span>
        </a>
      </nav>
    </aside>

    <!-- 2. ZONE DE CONTENU PRINCIPALE (HEADER + GRILLE) -->
    <div class="flex-1 flex flex-col overflow-hidden">
      
      <!-- HEADER (Barre de recherche en haut) -->
      <header class="h-20 bg-[#111827]/50 backdrop-blur-md flex items-center justify-between px-8 border-b border-slate-800">
        <div class="relative w-full max-w-md">
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-sm italic">SEARCH</span>
          <input type="text" class="w-full bg-[#1e293b] border border-slate-700 rounded-lg py-2 pl-20 pr-4 focus:outline-none focus:border-blue-500 transition-all text-sm">
        </div>
        <div class="flex items-center space-x-4">
          <div class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-700"></div>
        </div>
      </header>

      <!-- GRILLE DES CARTES (DASHBOARD) -->
      <main class="flex-1 overflow-y-auto p-8 bg-gradient-to-br from-[#0b1120] to-[#111827]">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          
          <!-- CARTE 1 : GRAPHIQUE 100% -->
          <div class="bg-[#111827] rounded-3xl p-8 border border-slate-800 flex flex-col items-center relative overflow-hidden group">
            <h3 class="self-start text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-10">Lorem Ipsum</h3>
            <div class="relative w-48 h-48 flex items-center justify-center">
              <svg class="w-full h-full -rotate-90">
                <circle cx="96" cy="96" r="85" stroke="#1e293b" stroke-width="10" fill="transparent" />
                <circle cx="96" cy="96" r="85" stroke="#3b82f6" stroke-width="10" fill="transparent" stroke-dasharray="534" stroke-dashoffset="0" class="drop-shadow-[0_0_8px_rgba(59,130,246,0.5)]" />
              </svg>
              <div class="absolute text-center">
                <span class="text-4xl font-black text-white">100%</span>
                <p class="text-[10px] text-blue-400 font-bold uppercase mt-1">Lorem Ipsum</p>
              </div>
            </div>
            <!-- Effet vague en bas -->
            <div class="absolute bottom-0 left-0 right-0 h-10 bg-gradient-to-t from-blue-600/10 to-transparent"></div>
          </div>

          <!-- CARTE 2 : FORMULAIRE D'INPUT -->
          <div class="bg-[#111827] rounded-3xl p-8 border border-slate-800">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-8">Lorem Ipsum</h3>
            <div class="space-y-4">
              <input type="text" placeholder="Name" class="w-full bg-blue-900/20 border border-blue-500/30 rounded-xl px-4 py-3 text-sm text-blue-100 placeholder-blue-400/50 focus:border-blue-500 outline-none">
              <input type="text" placeholder="Phone number" class="w-full bg-blue-900/20 border border-blue-500/30 rounded-xl px-4 py-3 text-sm text-blue-100 placeholder-blue-400/50 focus:border-blue-500 outline-none">
              <div class="bg-blue-900/20 border border-blue-500/30 rounded-xl px-4 py-3 text-sm text-blue-300">0,00 EUR</div>
              <button class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-900/40">SEND</button>
            </div>
          </div>

          <!-- CARTE 3 : PROGRESS BARS -->
          <div class="bg-[#111827] rounded-3xl p-8 border border-slate-800">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-8">Last Transactions</h3>
            <div class="space-y-6">
              <div v-for="val in [40, 30, 20, 10]" :key="val" class="space-y-2">
                <div class="flex justify-between items-center">
                  <span class="text-sm font-bold text-white">{{ val }}%</span>
                  <div class="flex space-x-1">
                    <div class="w-2 h-2 rounded-full bg-slate-700"></div>
                    <div class="w-2 h-2 rounded-full bg-slate-700"></div>
                  </div>
                </div>
                <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                  <div class="h-full bg-blue-500 rounded-full" :style="`width: ${val}%`"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- CARTE 4 (LARGUE) : CONTENU TEXTE -->
          <div class="lg:col-span-2 bg-[#111827] rounded-3xl p-8 border border-slate-800 relative overflow-hidden group">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-8 text-white">Lorem Ipsum</h3>
            <div class="space-y-4 relative z-10">
              <div v-for="n in 3" :key="n" class="p-5 bg-white/5 rounded-2xl border border-white/5 backdrop-blur-sm">
                <div class="h-2 w-32 bg-blue-500/50 rounded mb-3"></div>
                <div class="h-2 w-full bg-slate-700/50 rounded"></div>
              </div>
            </div>
            <!-- L'effet de vague bleue caractéristique de votre image -->
            <div class="absolute -bottom-10 -left-10 w-full h-32 bg-blue-600/20 blur-[80px] rounded-full"></div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-blue-500 to-transparent"></div>
          </div>

        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
// Pas de logique complexe nécessaire pour l'UI pure
</script>

<style>
/* Optionnel : cacher la scrollbar pour un look plus "app" */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-track { background: #0b1120; }
::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
</style>