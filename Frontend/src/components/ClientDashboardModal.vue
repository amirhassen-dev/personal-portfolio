<template>
  <Transition name="dc-modal-fade">
    <div
      v-if="isOpen"
      class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 lg:p-6"
      role="dialog"
      aria-modal="true"
      aria-label="Client Workspace"
    >
      <!-- Backdrop -->
      <div class="fixed inset-0 bg-[#04080E]/80 backdrop-blur-md" @click="$emit('close')"></div>

      <!-- Shell -->
      <div class="dc-modal-panel relative z-10 w-full max-w-[1220px] h-[94vh] sm:h-[88vh] rounded-2xl bg-[#F8FAFC] dark:bg-[#080D14] border border-slate-200 dark:border-slate-700/45 shadow-2xl overflow-hidden flex flex-col text-[#0B1220] dark:text-[#F4F7FA]">
        <!-- Unauthenticated Guard -->
        <template v-if="!isAuthenticated">
          <div class="px-5 py-4 bg-white dark:bg-[#0D1420] border-b border-slate-200 dark:border-slate-700/40 flex items-center justify-between">
            <span class="font-mono text-xs uppercase tracking-wider text-slate-500">Client Workspace</span>
            <button
              type="button"
              @click="$emit('close')"
              aria-label="Close client workspace"
              class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700/50 text-slate-500 hover:text-slate-900 dark:hover:text-white flex items-center justify-center cursor-pointer"
            >
              <X class="w-4 h-4" />
            </button>
          </div>
          <div class="flex-1 p-8 flex flex-col items-center justify-center text-center space-y-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-500">
              <Lock class="w-6 h-6" />
            </div>
            <h3 class="font-display text-lg font-bold">Authentication Required</h3>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-[#A1ACBA] max-w-sm">
              Please sign in to access your assigned projects, deliverables, documents, and inquiries.
            </p>
            <button type="button" @click="$emit('require-auth')" class="dc-btn-primary py-2.5 px-6 text-xs">
              Sign In
            </button>
          </div>
        </template>

        <!-- Authenticated Sidebar Workspace -->
        <div v-else class="flex flex-1 min-h-0">
          <!-- LEFT SIDEBAR (Desktop) -->
          <aside class="hidden lg:flex flex-col w-64 shrink-0 bg-white dark:bg-[#0D1420] border-r border-slate-200 dark:border-slate-700/40">
            <!-- Workspace Brand -->
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700/35 flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl bg-emerald-500/10 dark:bg-[#36D6B0]/15 border border-emerald-500/30 dark:border-[#36D6B0]/35 flex items-center justify-center text-emerald-600 dark:text-[#36D6B0] shrink-0">
                <LayoutGrid class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="font-display text-sm font-bold tracking-tight truncate">Client Workspace</p>
                <span class="inline-flex items-center gap-1 text-[10px] font-mono uppercase tracking-wider text-emerald-600 dark:text-[#36D6B0]">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                  Verified Access
                </span>
              </div>
            </div>

            <!-- Navigation -->
            <nav aria-label="Client portal navigation" class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
              <p class="px-3 pb-1 text-[10px] font-mono uppercase tracking-[0.14em] text-slate-400 dark:text-[#728091]">
                Portal
              </p>
              <button
                v-for="tab in tabs"
                :key="tab.id"
                type="button"
                @click="selectTab(tab.id)"
                class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs font-medium transition-colors cursor-pointer"
                :class="
                  activeTab === tab.id
                    ? 'bg-emerald-500/10 dark:bg-[#36D6B0]/15 text-emerald-700 dark:text-[#36D6B0] font-semibold'
                    : 'text-slate-600 dark:text-[#A1ACBA] hover:bg-slate-100 dark:hover:bg-white/[0.04] hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'
                "
              >
                <span class="flex items-center gap-2.5 min-w-0">
                  <component :is="tab.icon" class="w-4 h-4 shrink-0" />
                  <span class="truncate">{{ tab.label }}</span>
                </span>
                <span
                  v-if="tab.count !== undefined"
                  class="text-[10px] font-mono text-slate-400 dark:text-[#728091] shrink-0"
                >
                  {{ tab.count }}
                </span>
              </button>
            </nav>

            <!-- Client Profile Footer -->
            <div class="p-3 border-t border-slate-200 dark:border-slate-700/35 space-y-2">
              <div class="flex items-center gap-2.5 px-2 py-1.5">
                <div class="w-8 h-8 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-700 dark:text-[#36D6B0] flex items-center justify-center font-display text-xs font-bold shrink-0">
                  {{ clientInitial }}
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-semibold truncate">{{ clientInfo?.name || user?.name || 'Client' }}</p>
                  <p class="text-[10px] font-mono text-slate-500 dark:text-[#728091] truncate">
                    {{ clientInfo?.client_profile?.company_name || clientInfo?.email || user?.email }}
                  </p>
                </div>
              </div>
              <button
                type="button"
                @click="handleLogout"
                class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 hover:bg-rose-100 dark:hover:bg-rose-500/20 transition-colors cursor-pointer"
              >
                <LogOut class="w-3.5 h-3.5" />
                <span>Sign Out</span>
              </button>
            </div>
          </aside>

          <!-- MAIN WORKSPACE -->
          <div class="flex-1 flex flex-col min-w-0 min-h-0">
            <!-- Top Bar -->
            <header class="px-4 sm:px-6 py-3.5 bg-white dark:bg-[#0D1420] border-b border-slate-200 dark:border-slate-700/40 flex items-center justify-between gap-3 shrink-0">
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 dark:bg-[#36D6B0]/15 text-emerald-600 dark:text-[#36D6B0] flex items-center justify-center shrink-0">
                  <component :is="activeTabMeta.icon" class="w-4 h-4" />
                </div>
                <div class="min-w-0">
                  <h2 class="font-display text-sm sm:text-base font-bold tracking-tight truncate">
                    {{ activeTabMeta.label }}
                  </h2>
                  <p class="text-[11px] text-slate-500 dark:text-[#728091] hidden sm:block truncate">
                    {{ activeTabMeta.subtitle }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-2 shrink-0">
                <button
                  type="button"
                  @click="loadDashboard"
                  :disabled="loading"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700/50 text-xs font-medium text-slate-600 dark:text-[#E5ECF2] hover:border-emerald-500/60 dark:hover:border-[#36D6B0]/60 transition-colors cursor-pointer disabled:opacity-60"
                >
                  <RefreshCw class="w-3.5 h-3.5" :class="loading ? 'animate-spin' : ''" />
                  <span class="hidden sm:inline">Refresh</span>
                </button>
                <button
                  type="button"
                  @click="handleLogout"
                  class="lg:hidden inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-xs font-medium text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-500/10 cursor-pointer"
                  aria-label="Sign out"
                >
                  <LogOut class="w-3.5 h-3.5" />
                </button>
                <button
                  type="button"
                  @click="$emit('close')"
                  aria-label="Close client workspace"
                  title="Close (Esc)"
                  class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700/50 text-slate-500 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-white flex items-center justify-center transition-colors cursor-pointer"
                >
                  <X class="w-4 h-4" />
                </button>
              </div>
            </header>

            <!-- Mobile Tabs -->
            <div class="lg:hidden px-3 py-2 bg-white dark:bg-[#0D1420] border-b border-slate-200 dark:border-slate-700/35 flex items-center gap-1.5 overflow-x-auto shrink-0">
              <button
                v-for="tab in tabs"
                :key="tab.id"
                type="button"
                @click="selectTab(tab.id)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 cursor-pointer transition-colors"
                :class="
                  activeTab === tab.id
                    ? 'bg-[#0B1220] dark:bg-[#36D6B0] text-white dark:text-[#061318] font-semibold'
                    : 'bg-slate-100 dark:bg-white/[0.05] text-slate-600 dark:text-[#A1ACBA]'
                "
              >
                <component :is="tab.icon" class="w-3.5 h-3.5" />
                <span>{{ tab.label }}</span>
              </button>
            </div>

            <!-- Content Body -->
            <div class="flex-1 overflow-y-auto p-4 sm:p-6">
              <!-- Loading Skeleton -->
              <div v-if="loading && !hasLoaded" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                  <div v-for="i in 4" :key="i" class="h-24 rounded-2xl bg-slate-200/70 dark:bg-[#101A28] animate-pulse"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div v-for="i in 2" :key="i" class="h-44 rounded-2xl bg-slate-200/70 dark:bg-[#101A28] animate-pulse"></div>
                </div>
              </div>

              <Transition v-else name="dc-fade-switch" mode="out-in">
                <!-- MY PROJECTS TAB -->
                <div v-if="activeTab === 'projects'" key="client-projects" class="space-y-5">
                  <!-- Project Detail View -->
                  <div v-if="selectedProject" class="space-y-5">
                    <button
                      type="button"
                      @click="selectedProject = null"
                      class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600 dark:text-[#36D6B0] hover:underline cursor-pointer"
                    >
                      <ArrowLeft class="w-3.5 h-3.5" />
                      <span>Back to My Projects</span>
                    </button>

                    <!-- Summary Card -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                      <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1">
                          <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#0E9AA7] dark:text-[#24C9CF]">
                            {{ selectedProject.category }}
                          </span>
                          <h3 class="font-display text-xl font-bold tracking-tight">{{ selectedProject.title }}</h3>
                          <p class="text-xs sm:text-sm text-slate-600 dark:text-[#A1ACBA] max-w-2xl leading-relaxed">
                            {{ selectedProject.description || selectedProject.summary }}
                          </p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-mono border shrink-0 self-start" :class="deliveryBadge(selectedProject.delivery_status)">
                          {{ formatStatus(selectedProject.delivery_status) }}
                        </span>
                      </div>

                      <div>
                        <div class="flex items-center justify-between text-xs font-mono mb-1.5">
                          <span class="text-slate-500 dark:text-[#728091]">Overall Progress</span>
                          <span class="font-bold text-emerald-600 dark:text-[#36D6B0]">{{ selectedProject.progress_percentage }}%</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                          <div
                            class="h-full rounded-full bg-gradient-to-r from-[#24C9CF] to-[#36D6B0] transition-all duration-500"
                            :style="{ width: `${selectedProject.progress_percentage}%` }"
                          ></div>
                        </div>
                      </div>

                      <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-slate-500 dark:text-[#A1ACBA]">
                        <span v-if="selectedProject.target_launch_date" class="inline-flex items-center gap-1.5">
                          <Calendar class="w-3.5 h-3.5 text-[#0E9AA7] dark:text-[#24C9CF]" />
                          Target launch: <strong class="text-slate-800 dark:text-[#F4F7FA]">{{ selectedProject.target_launch_date }}</strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                          <ShieldCheck class="w-3.5 h-3.5 text-emerald-500" />
                          Access: <strong class="text-slate-800 dark:text-[#F4F7FA] capitalize">{{ selectedProject.permissions?.access_level }}</strong>
                        </span>
                        <a
                          v-if="selectedProject.live_demo_url"
                          :href="selectedProject.live_demo_url"
                          target="_blank"
                          rel="noopener noreferrer"
                          class="inline-flex items-center gap-1 text-[#0E9AA7] dark:text-[#24C9CF] hover:underline font-medium"
                        >
                          <ExternalLink class="w-3.5 h-3.5" />
                          <span>Open Live Preview</span>
                        </a>
                      </div>

                      <div v-if="selectedProject.deliverables_summary" class="p-4 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/35 text-xs text-slate-700 dark:text-[#E5ECF2] leading-relaxed">
                        <span class="font-mono text-[10px] uppercase tracking-wider text-slate-400 dark:text-[#728091] block mb-1">Deliverables</span>
                        {{ selectedProject.deliverables_summary }}
                      </div>
                    </div>

                    <!-- Milestones & Documents -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                      <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-3">
                        <div class="flex items-center gap-2">
                          <Flag class="w-4 h-4 text-emerald-500" />
                          <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-700 dark:text-[#E5ECF2]">
                            Milestones ({{ (selectedProject.milestones || []).length }})
                          </h4>
                        </div>
                        <div v-if="!(selectedProject.milestones || []).length" class="text-xs text-slate-500 dark:text-[#728091] italic py-2">
                          No milestones defined yet.
                        </div>
                        <div
                          v-for="m in selectedProject.milestones"
                          :key="m.id"
                          class="p-3 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30 flex items-start justify-between gap-3"
                        >
                          <div class="min-w-0">
                            <p class="text-xs font-semibold">{{ m.title }}</p>
                            <p v-if="m.description" class="text-[11px] text-slate-500 dark:text-[#A1ACBA] mt-0.5">{{ m.description }}</p>
                            <p v-if="m.due_date" class="text-[10px] font-mono text-slate-400 dark:text-[#728091] mt-1">Due: {{ m.due_date }}</p>
                          </div>
                          <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(m.status)">
                            {{ formatStatus(m.status) }}
                          </span>
                        </div>
                      </section>

                      <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-3">
                        <div class="flex items-center gap-2">
                          <Paperclip class="w-4 h-4 text-[#0E9AA7] dark:text-[#24C9CF]" />
                          <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-700 dark:text-[#E5ECF2]">
                            Authorized Documents
                          </h4>
                        </div>
                        <div v-if="!selectedProject.permissions?.can_view_documents" class="p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-700 dark:text-amber-300 text-xs">
                          Document access is currently restricted for your account on this project.
                        </div>
                        <div v-else-if="!(selectedProject.documents || []).length" class="text-xs text-slate-500 dark:text-[#728091] italic py-2">
                          No documents have been shared for this project yet.
                        </div>
                        <div
                          v-else
                          v-for="doc in selectedProject.documents"
                          :key="doc.id"
                          class="p-3 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200/80 dark:border-slate-700/30 flex items-center justify-between gap-3"
                        >
                          <div class="min-w-0">
                            <p class="text-xs font-semibold truncate">{{ doc.title }}</p>
                            <p class="text-[10px] font-mono text-slate-500 dark:text-[#728091] truncate">{{ doc.original_name }} &middot; {{ formatBytes(doc.file_size) }}</p>
                          </div>
                          <button
                            type="button"
                            @click="downloadDoc(doc)"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border border-[#0E9AA7]/30 dark:border-[#24C9CF]/30 text-xs font-semibold shrink-0 cursor-pointer hover:opacity-90"
                          >
                            <Download class="w-3.5 h-3.5" />
                            <span>Download</span>
                          </button>
                        </div>
                      </section>
                    </div>

                    <!-- Updates Thread -->
                    <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-3">
                      <div class="flex items-center gap-2">
                        <MessageSquare class="w-4 h-4 text-[#0E9AA7] dark:text-[#24C9CF]" />
                        <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-700 dark:text-[#E5ECF2]">
                          Updates &amp; Discussion
                        </h4>
                      </div>

                      <div class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                        <div v-if="!(selectedProject.updates || []).length" class="text-xs text-slate-500 dark:text-[#728091] italic py-2">
                          No updates yet.
                        </div>
                        <div
                          v-for="upd in selectedProject.updates"
                          :key="upd.id"
                          class="p-3.5 rounded-2xl text-xs border max-w-[88%]"
                          :class="upd.sender_role === 'client' ? 'ml-auto rounded-tr-sm bg-emerald-500/10 border-emerald-500/30' : 'rounded-tl-sm bg-slate-50 dark:bg-[#0D1420] border-[#0E9AA7]/25 dark:border-[#24C9CF]/25'"
                        >
                          <div class="flex items-center justify-between gap-4 text-[10px] font-mono text-slate-500 dark:text-[#728091] mb-1">
                            <span class="font-bold" :class="upd.sender_role === 'client' ? 'text-emerald-600 dark:text-[#36D6B0]' : 'text-[#0E9AA7] dark:text-[#24C9CF]'">
                              {{ upd.author_name }}
                            </span>
                            <span>{{ formatDate(upd.created_at) }}</span>
                          </div>
                          <p class="leading-relaxed whitespace-pre-line text-slate-800 dark:text-[#F4F7FA]">{{ upd.body }}</p>
                        </div>
                      </div>

                      <form v-if="selectedProject.permissions?.can_comment" @submit.prevent="postUpdate" class="space-y-2 pt-3 border-t border-slate-200 dark:border-slate-700/35">
                        <textarea
                          v-model="newUpdateText"
                          rows="2"
                          required
                          placeholder="Write a message or question..."
                          class="dc-input py-2 text-xs resize-none"
                        ></textarea>
                        <div class="flex justify-end">
                          <button type="submit" :disabled="postingUpdate || !newUpdateText.trim()" class="dc-btn-primary py-2 px-5 text-xs disabled:opacity-50">
                            <Send class="w-3.5 h-3.5" />
                            <span>{{ postingUpdate ? 'Sending...' : 'Send Update' }}</span>
                          </button>
                        </div>
                      </form>
                      <p v-else class="text-[11px] text-slate-500 dark:text-[#728091] italic pt-1">
                        Read-only access &mdash; commenting is disabled for this project assignment.
                      </p>
                    </section>
                  </div>

                  <!-- Projects Grid -->
                  <div v-else class="space-y-5">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                      <div v-for="card in summaryCards" :key="card.label" class="p-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40">
                        <div class="flex items-start justify-between gap-2">
                          <p class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-[#728091]">{{ card.label }}</p>
                          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" :class="card.iconBg">
                            <component :is="card.icon" class="w-4 h-4" :class="card.iconColor" />
                          </div>
                        </div>
                        <p class="font-display text-2xl font-extrabold mt-2" :class="card.valueColor">{{ card.value }}</p>
                      </div>
                    </div>

                    <div v-if="projects.length === 0" class="py-14 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
                      <FolderKanban class="w-9 h-9 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
                      <p class="text-sm font-semibold text-slate-700 dark:text-[#E5ECF2]">No projects assigned yet</p>
                      <p class="text-xs text-slate-500 dark:text-[#728091] mt-1">Once an administrator assigns a project to your account, it will appear here.</p>
                    </div>

                    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <button
                        v-for="proj in projects"
                        :key="proj.id"
                        type="button"
                        @click="openProject(proj.id)"
                        class="group text-left p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 hover:border-emerald-500/50 dark:hover:border-[#36D6B0]/45 transition-all hover:-translate-y-0.5 cursor-pointer space-y-3"
                      >
                        <div class="flex items-start justify-between gap-2">
                          <div class="min-w-0">
                            <span class="text-[10px] font-mono uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">{{ proj.category }}</span>
                            <h4 class="font-display text-base font-bold mt-0.5 truncate">{{ proj.title }}</h4>
                          </div>
                          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(proj.delivery_status)">
                            {{ formatStatus(proj.delivery_status) }}
                          </span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-[#A1ACBA] line-clamp-2 leading-relaxed">{{ proj.summary }}</p>
                        <div>
                          <div class="flex justify-between text-[11px] font-mono mb-1.5">
                            <span class="text-slate-500 dark:text-[#728091]">Progress</span>
                            <span class="font-bold text-emerald-600 dark:text-[#36D6B0]">{{ proj.progress_percentage }}%</span>
                          </div>
                          <div class="h-1.5 w-full rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-[#24C9CF] to-[#36D6B0]" :style="{ width: `${proj.progress_percentage}%` }"></div>
                          </div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 dark:text-[#728091] pt-1">
                          <span>{{ proj.completed_milestones_count }}/{{ proj.milestones_count }} milestones</span>
                          <span class="text-[#0E9AA7] dark:text-[#24C9CF] group-hover:translate-x-0.5 transition-transform">
                            {{ proj.documents_count }} docs &middot; Open &rarr;
                          </span>
                        </div>
                      </button>
                    </div>
                  </div>
                </div>

                <!-- MY INQUIRIES TAB (Split-Pane on Desktop) -->
                <div v-else-if="activeTab === 'inquiries'" key="client-inquiries" class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                  <!-- List -->
                  <div class="lg:col-span-5 space-y-2 max-h-[64vh] overflow-y-auto pr-1" :class="selectedInquiry ? 'hidden lg:block' : 'block'">
                    <div v-if="inquiries.length === 0" class="py-12 px-4 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
                      <Inbox class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
                      <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">No inquiries linked to your account yet.</p>
                    </div>
                    <button
                      v-for="inq in inquiries"
                      :key="inq.id"
                      type="button"
                      @click="openInquiry(inq.id)"
                      class="w-full text-left p-4 rounded-2xl border transition-all cursor-pointer"
                      :class="
                        selectedInquiry?.id === inq.id
                          ? 'bg-emerald-500/[0.08] dark:bg-[#36D6B0]/10 border-emerald-500/45 dark:border-[#36D6B0]/45'
                          : 'bg-white dark:bg-[#101A28] border-slate-200 dark:border-slate-700/40 hover:border-slate-300 dark:hover:border-slate-600'
                      "
                    >
                      <div class="flex items-start justify-between gap-2">
                        <p class="text-xs sm:text-sm font-semibold truncate">{{ inq.project_type || 'Project Inquiry' }}</p>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(inq.status)">
                          {{ formatStatus(inq.status) }}
                        </span>
                      </div>
                      <p class="text-xs text-slate-500 dark:text-[#A1ACBA] line-clamp-2 mt-1">{{ inq.message }}</p>
                    </button>
                  </div>

                  <!-- Conversation Panel -->
                  <div
                    class="lg:col-span-7 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 overflow-hidden flex flex-col min-h-[380px] max-h-[64vh]"
                    :class="selectedInquiry ? 'flex' : 'hidden lg:flex'"
                  >
                    <div v-if="!selectedInquiry" class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                      <MessageSquare class="w-10 h-10 text-slate-300 dark:text-slate-600 mb-3" />
                      <p class="text-sm font-semibold text-slate-700 dark:text-[#E5ECF2]">Select an inquiry</p>
                      <p class="text-xs text-slate-500 dark:text-[#728091] mt-1">Choose an inquiry on the left to view updates and reply.</p>
                    </div>

                    <template v-else>
                      <div class="p-4 border-b border-slate-200 dark:border-slate-700/35 bg-slate-50/70 dark:bg-[#0D1420]/70 space-y-2">
                        <button type="button" @click="selectedInquiry = null" class="lg:hidden inline-flex items-center gap-1 text-xs font-medium text-emerald-600 dark:text-[#36D6B0] cursor-pointer">
                          <ArrowLeft class="w-3.5 h-3.5" />
                          <span>Back to Inquiries</span>
                        </button>
                        <div class="flex items-center justify-between gap-2">
                          <h4 class="text-sm font-bold truncate">{{ selectedInquiry.project_type || 'Project Inquiry' }}</h4>
                          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono border shrink-0" :class="deliveryBadge(selectedInquiry.status)">
                            {{ formatStatus(selectedInquiry.status) }}
                          </span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-[#A1ACBA] leading-relaxed">{{ selectedInquiry.message }}</p>
                      </div>

                      <div class="flex-1 overflow-y-auto p-4 space-y-2.5">
                        <div
                          v-for="item in (selectedInquiry.conversations || [])"
                          :key="item.id"
                          class="flex flex-col"
                          :class="item.sender_type === 'client' ? 'items-end' : (item.sender_type === 'system' ? 'items-center' : 'items-start')"
                        >
                          <div v-if="item.sender_type === 'system'" class="px-3 py-1 rounded-full bg-slate-100 dark:bg-white/[0.05] text-[10px] font-mono text-slate-500 dark:text-[#A1ACBA]">
                            {{ item.message }}
                          </div>
                          <div
                            v-else
                            class="max-w-[85%] p-3.5 rounded-2xl text-xs border"
                            :class="item.sender_type === 'client' ? 'rounded-tr-sm bg-emerald-500/10 border-emerald-500/30' : 'rounded-tl-sm bg-slate-100 dark:bg-[#0D1420] border-[#0E9AA7]/25 dark:border-[#24C9CF]/25'"
                          >
                            <div class="text-[10px] font-mono text-slate-500 dark:text-[#728091] mb-1">
                              {{ item.sender_type === 'admin' ? 'Administrator' : 'You' }} &middot; {{ formatDate(item.created_at) }}
                            </div>
                            <p class="whitespace-pre-line text-slate-800 dark:text-[#F4F7FA]">{{ item.message }}</p>
                          </div>
                        </div>
                      </div>

                      <form @submit.prevent="sendInquiryReply" class="p-3.5 border-t border-slate-200 dark:border-slate-700/35 bg-slate-50/70 dark:bg-[#0D1420]/70 flex gap-2">
                        <input v-model="inquiryReplyText" required placeholder="Reply to administrator..." class="dc-input py-2 text-xs flex-1" />
                        <button type="submit" :disabled="sendingInquiryReply" class="dc-btn-primary py-2 px-4 text-xs disabled:opacity-50">
                          <Send class="w-3.5 h-3.5" />
                          <span>Send</span>
                        </button>
                      </form>
                    </template>
                  </div>
                </div>

                <!-- ACCOUNT & SECURITY TAB -->
                <div v-else key="client-security" class="max-w-xl space-y-4">
                  <div v-if="pwNotice" class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-[#36D6B0] text-xs flex items-center gap-2">
                    <CheckCircle2 class="w-4 h-4 shrink-0" />
                    <span>{{ pwNotice }}</span>
                  </div>
                  <div v-if="pwError" class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs">
                    {{ pwError }}
                  </div>

                  <form @submit.prevent="handlePasswordUpdate" class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                    <div>
                      <h4 class="text-sm font-bold flex items-center gap-2">
                        <KeyRound class="w-4 h-4 text-emerald-600 dark:text-[#36D6B0]" />
                        <span>Change Password</span>
                      </h4>
                      <p class="text-xs text-slate-500 dark:text-[#728091] mt-1">Keep your client account secure with a strong password.</p>
                    </div>

                    <div v-for="field in pwFields" :key="field.key">
                      <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">{{ field.label }}</label>
                      <div class="relative">
                        <input
                          v-model="pwForm[field.key]"
                          :type="showPw[field.key] ? 'text' : 'password'"
                          required
                          :minlength="field.minlength"
                          placeholder="••••••••"
                          class="dc-input py-2.5 pr-10 text-xs"
                        />
                        <button
                          type="button"
                          @click="showPw[field.key] = !showPw[field.key]"
                          class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer"
                          :aria-label="showPw[field.key] ? 'Hide password' : 'Show password'"
                        >
                          <EyeOff v-if="showPw[field.key]" class="w-4 h-4" />
                          <Eye v-else class="w-4 h-4" />
                        </button>
                      </div>
                    </div>

                    <button type="submit" :disabled="pwSaving" class="dc-btn-primary py-2.5 px-6 text-xs disabled:opacity-50">
                      <ShieldCheck class="w-3.5 h-3.5" />
                      <span>{{ pwSaving ? 'Updating...' : 'Update Password' }}</span>
                    </button>
                  </form>
                </div>
              </Transition>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted, watch } from 'vue'
import {
  Activity,
  ArrowLeft,
  Calendar,
  CheckCircle2,
  Download,
  ExternalLink,
  Eye,
  EyeOff,
  Flag,
  FolderKanban,
  Inbox,
  KeyRound,
  LayoutGrid,
  Lock,
  LogOut,
  MessageSquare,
  Paperclip,
  RefreshCw,
  Send,
  ShieldCheck,
  X,
} from 'lucide-vue-next'
import { api } from '../services/api'
import { useAuth } from '../composables/useAuth'
import { useToast } from '../composables/useToast'

const props = defineProps({
  isOpen: Boolean,
})

const emit = defineEmits(['close', 'require-auth', 'signed-out'])

const { user, isAuthenticated, logout, changePassword } = useAuth()
const toast = useToast()

const activeTab = ref('projects')
const loading = ref(false)
const hasLoaded = ref(false)
const clientInfo = ref(null)
const summary = ref({})
const projects = ref([])
const inquiries = ref([])
const selectedProject = ref(null)
const selectedInquiry = ref(null)
const newUpdateText = ref('')
const postingUpdate = ref(false)
const inquiryReplyText = ref('')
const sendingInquiryReply = ref(false)

const pwForm = reactive({ current_password: '', new_password: '', new_password_confirmation: '' })
const showPw = reactive({ current_password: false, new_password: false, new_password_confirmation: false })
const pwFields = [
  { key: 'current_password', label: 'Current password', minlength: 1 },
  { key: 'new_password', label: 'New password (min 8 chars)', minlength: 8 },
  { key: 'new_password_confirmation', label: 'Confirm new password', minlength: 8 },
]
const pwSaving = ref(false)
const pwNotice = ref('')
const pwError = ref('')

const tabs = computed(() => [
  { id: 'projects', label: 'My Projects', icon: FolderKanban, count: projects.value.length, subtitle: 'Track milestones, deliverables, and shared documents.' },
  { id: 'inquiries', label: 'My Inquiries', icon: Inbox, count: inquiries.value.length, subtitle: 'Review your submitted inquiries and reply directly.' },
  { id: 'security', label: 'Security', icon: KeyRound, subtitle: 'Manage your client account password.' },
])

const activeTabMeta = computed(() => tabs.value.find((t) => t.id === activeTab.value) || tabs.value[0])
const clientInitial = computed(() => (clientInfo.value?.name || user.value?.name || 'C').charAt(0).toUpperCase())

const summaryCards = computed(() => [
  { label: 'Assigned', value: summary.value.assigned_projects_count ?? 0, icon: FolderKanban, iconBg: 'bg-cyan-500/10', iconColor: 'text-[#0E9AA7] dark:text-[#24C9CF]', valueColor: 'text-[#0E9AA7] dark:text-[#24C9CF]' },
  { label: 'Active', value: summary.value.active_projects_count ?? 0, icon: Activity, iconBg: 'bg-amber-500/10', iconColor: 'text-amber-600 dark:text-amber-400', valueColor: 'text-amber-600 dark:text-amber-400' },
  { label: 'Completed', value: summary.value.completed_projects_count ?? 0, icon: CheckCircle2, iconBg: 'bg-emerald-500/10', iconColor: 'text-emerald-600 dark:text-[#36D6B0]', valueColor: 'text-emerald-600 dark:text-[#36D6B0]' },
  { label: 'Inquiries', value: summary.value.inquiries_count ?? 0, icon: Inbox, iconBg: 'bg-indigo-500/10', iconColor: 'text-indigo-600 dark:text-indigo-400', valueColor: 'text-[#0B1220] dark:text-[#F4F7FA]' },
])

const selectTab = (tabId) => {
  activeTab.value = tabId
  selectedProject.value = null
  selectedInquiry.value = null
}

const loadDashboard = async () => {
  if (!isAuthenticated.value) return
  loading.value = true
  try {
    const res = await api.getClientDashboard()
    const data = res.data?.data || {}
    clientInfo.value = data.client || null
    summary.value = data.summary || {}
    projects.value = data.projects || []
    inquiries.value = data.inquiries || []
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not load client workspace.')
  } finally {
    loading.value = false
    hasLoaded.value = true
  }
}

watch(() => props.isOpen, (open) => {
  if (open && isAuthenticated.value) {
    selectedProject.value = null
    selectedInquiry.value = null
    loadDashboard()
  }
})

const handleKeydown = (e) => {
  if (e.key === 'Escape' && props.isOpen) emit('close')
}

onMounted(() => window.addEventListener('keydown', handleKeydown))
onUnmounted(() => window.removeEventListener('keydown', handleKeydown))

const openProject = async (id) => {
  try {
    const res = await api.getClientProject(id)
    selectedProject.value = res.data?.data
  } catch (err) {
    toast.error(err.response?.data?.message || 'Access denied or project not found.')
  }
}

const postUpdate = async () => {
  if (!selectedProject.value || !newUpdateText.value.trim()) return
  postingUpdate.value = true
  try {
    const res = await api.postClientProjectUpdate(selectedProject.value.id, newUpdateText.value.trim())
    selectedProject.value.updates.push(res.data.data)
    newUpdateText.value = ''
    toast.success('Message sent.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not post message.')
  } finally {
    postingUpdate.value = false
  }
}

const downloadDoc = async (doc) => {
  try {
    const res = await api.downloadClientDocument(doc.id)
    const url = URL.createObjectURL(res.data)
    const a = document.createElement('a')
    a.href = url
    a.download = doc.original_name || 'document'
    document.body.appendChild(a)
    a.click()
    a.remove()
    URL.revokeObjectURL(url)
  } catch (err) {
    toast.error(err.response?.data?.message || 'Document download restricted.')
  }
}

const openInquiry = async (id) => {
  try {
    const res = await api.getClientInquiry(id)
    selectedInquiry.value = res.data?.data
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not load inquiry.')
  }
}

const sendInquiryReply = async () => {
  if (!selectedInquiry.value || !inquiryReplyText.value.trim()) return
  sendingInquiryReply.value = true
  try {
    const res = await api.replyClientInquiry(selectedInquiry.value.id, { message: inquiryReplyText.value.trim() })
    selectedInquiry.value.conversations.push(res.data.data)
    inquiryReplyText.value = ''
    toast.success('Reply sent.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not send reply.')
  } finally {
    sendingInquiryReply.value = false
  }
}

const handlePasswordUpdate = async () => {
  pwNotice.value = ''
  pwError.value = ''
  pwSaving.value = true
  try {
    const res = await changePassword(pwForm)
    pwNotice.value = res.message || 'Password updated.'
    pwForm.current_password = ''
    pwForm.new_password = ''
    pwForm.new_password_confirmation = ''
  } catch (err) {
    const errs = err.response?.data?.errors
    pwError.value = errs ? Object.values(errs).flat()[0] : (err.response?.data?.message || 'Password update failed.')
  } finally {
    pwSaving.value = false
  }
}

const handleLogout = async () => {
  await logout()
  emit('signed-out')
  emit('close')
}

const formatStatus = (s) => (s || 'pending').replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase())
const formatDate = (d) => (d ? new Date(d).toLocaleString() : '')
const formatBytes = (b) => (!b ? '0 B' : b < 1024 ? `${b} B` : b < 1048576 ? `${(b / 1024).toFixed(1)} KB` : `${(b / 1048576).toFixed(1)} MB`)

const deliveryBadge = (status) => {
  switch (status) {
    case 'completed':
      return 'bg-emerald-500/10 text-emerald-700 dark:text-[#36D6B0] border-emerald-500/30'
    case 'in_progress':
    case 'in_review':
      return 'bg-cyan-500/10 text-cyan-700 dark:text-[#24C9CF] border-cyan-500/30'
    case 'on_hold':
    case 'cancelled':
      return 'bg-rose-500/10 text-rose-700 dark:text-rose-300 border-rose-500/30'
    default:
      return 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'
  }
}
</script>
