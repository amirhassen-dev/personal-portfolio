<template>
  <Transition name="dc-modal-fade">
    <div
      v-if="isOpen"
      class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 lg:p-6"
      role="dialog"
      aria-modal="true"
      aria-label="Admin Management Portal"
    >
      <!-- Backdrop -->
      <div class="fixed inset-0 bg-[#04080E]/80 backdrop-blur-md" @click="$emit('close')"></div>

      <!-- Admin Shell -->
      <div class="dc-modal-panel relative z-10 w-full max-w-[1320px] h-[94vh] sm:h-[90vh] rounded-2xl bg-[#F8FAFC] dark:bg-[#080D14] border border-slate-200 dark:border-slate-700/45 shadow-2xl overflow-hidden flex flex-col text-[#0B1220] dark:text-[#F4F7FA]">
        <!-- Access Control Guard -->
        <template v-if="!isAuthenticated || !isAdmin">
          <div class="p-4 bg-white dark:bg-[#0D1420] border-b border-slate-200 dark:border-slate-700/40 flex items-center justify-between">
            <span class="font-mono text-xs uppercase tracking-wider text-slate-500">Restricted Access</span>
            <button
              type="button"
              @click="$emit('close')"
              class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:hover:bg-white/[0.06] cursor-pointer"
              aria-label="Close modal"
            >
              <X class="w-4 h-4" />
            </button>
          </div>
          <div class="flex-1 p-8 flex flex-col items-center justify-center text-center space-y-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-center text-rose-500">
              <Shield class="w-7 h-7" />
            </div>
            <h4 class="font-display text-lg font-bold">Administrator Authorization Required</h4>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-[#A1ACBA] max-w-sm">
              This dashboard is restricted to authorized administrator accounts verified by backend RBAC middleware.
            </p>
            <button type="button" @click="$emit('close')" class="dc-btn-primary text-xs py-2 px-5">Close</button>
          </div>
        </template>

        <!-- Authenticated Modern Sidebar Layout -->
        <div v-else class="flex flex-1 min-h-0">
          <!-- LEFT SIDEBAR (Desktop) -->
          <aside class="hidden lg:flex flex-col w-64 shrink-0 bg-white dark:bg-[#0D1420] border-r border-slate-200 dark:border-slate-700/40">
            <!-- Brand -->
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700/35 flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 border border-[#0E9AA7]/30 dark:border-[#24C9CF]/35 flex items-center justify-center text-[#0E9AA7] dark:text-[#24C9CF] shrink-0">
                <Shield class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="font-display text-sm font-bold tracking-tight truncate">
                  {{ currentProfile?.brand_name || 'AMIR.DEV' }}
                </p>
                <span class="inline-flex items-center gap-1 text-[10px] font-mono uppercase tracking-wider text-emerald-600 dark:text-[#36D6B0]">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                  Admin Console
                </span>
              </div>
            </div>

            <!-- Grouped Navigation -->
            <nav aria-label="Admin navigation" class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
              <div v-for="group in navGroups" :key="group.label" class="space-y-1">
                <p class="px-3 pb-1 text-[10px] font-mono uppercase tracking-[0.14em] text-slate-400 dark:text-[#728091]">
                  {{ group.label }}
                </p>
                <button
                  v-for="tab in group.items"
                  :key="tab.id"
                  type="button"
                  @click="selectTab(tab.id)"
                  class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-medium transition-colors cursor-pointer"
                  :class="
                    activeTab === tab.id
                      ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] font-semibold'
                      : 'text-slate-600 dark:text-[#A1ACBA] hover:bg-slate-100 dark:hover:bg-white/[0.04] hover:text-[#0B1220] dark:hover:text-[#F4F7FA]'
                  "
                >
                  <span class="flex items-center gap-2.5 min-w-0">
                    <component :is="tab.icon" class="w-4 h-4 shrink-0" />
                    <span class="truncate">{{ tab.name }}</span>
                  </span>
                  <span
                    v-if="tab.id === 'messages' && unreadMessagesCount > 0"
                    class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-mono leading-none shrink-0"
                  >
                    {{ unreadMessagesCount }}
                  </span>
                  <span
                    v-else-if="tab.count !== undefined"
                    class="text-[10px] font-mono text-slate-400 dark:text-[#728091] shrink-0"
                  >
                    {{ tab.count }}
                  </span>
                </button>
              </div>
            </nav>

            <!-- Account Footer -->
            <div class="p-3 border-t border-slate-200 dark:border-slate-700/35 space-y-2">
              <div class="flex items-center gap-2.5 px-2 py-1.5">
                <div class="w-8 h-8 rounded-full bg-[#24C9CF]/15 border border-[#24C9CF]/35 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center font-display text-xs font-bold shrink-0">
                  {{ adminInitial }}
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-semibold truncate">{{ user?.name || 'Administrator' }}</p>
                  <p class="text-[10px] font-mono text-slate-500 dark:text-[#728091] truncate">{{ user?.email }}</p>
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

          <!-- MAIN WORKSPACE COLUMN -->
          <div class="flex-1 flex flex-col min-w-0 min-h-0">
            <!-- Top Header Bar -->
            <header class="px-4 sm:px-6 py-3.5 bg-white dark:bg-[#0D1420] border-b border-slate-200 dark:border-slate-700/40 flex items-center justify-between gap-3 shrink-0">
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] flex items-center justify-center shrink-0">
                  <component :is="activeTabMeta.icon" class="w-4 h-4" />
                </div>
                <div class="min-w-0">
                  <h3 class="font-display text-sm sm:text-base font-bold tracking-tight truncate">
                    {{ activeTabMeta.name }}
                  </h3>
                  <p class="text-[11px] text-slate-500 dark:text-[#728091] hidden sm:block truncate">
                    {{ activeTabMeta.subtitle }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-2 shrink-0">
                <button
                  v-if="activeTab === 'projects'"
                  type="button"
                  @click="openProjectForm(null)"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer"
                >
                  <Plus class="w-3.5 h-3.5" />
                  <span class="hidden sm:inline">{{ showProjectForm && !isEditingProject ? 'Close Form' : 'New Project' }}</span>
                </button>
                <button
                  v-else-if="activeTab === 'skills'"
                  type="button"
                  @click="openSkillForm(null)"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer"
                >
                  <Plus class="w-3.5 h-3.5" />
                  <span class="hidden sm:inline">{{ showSkillForm && !isEditingSkill ? 'Close Form' : 'Add Skill' }}</span>
                </button>
                <button
                  v-else-if="activeTab === 'experiences'"
                  type="button"
                  @click="openExpForm(null)"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] text-xs font-semibold hover:opacity-90 transition-opacity cursor-pointer"
                >
                  <Plus class="w-3.5 h-3.5" />
                  <span class="hidden sm:inline">{{ showExpForm && !isEditingExp ? 'Close Form' : 'Add Entry' }}</span>
                </button>
                <button
                  v-else-if="activeTab === 'messages'"
                  type="button"
                  @click="fetchMessages"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700/50 text-xs font-medium text-slate-600 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF] transition-colors cursor-pointer"
                >
                  <RefreshCw class="w-3.5 h-3.5" />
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
                  class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700/50 text-slate-500 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-white hover:border-slate-300 dark:hover:border-slate-500 flex items-center justify-center transition-colors cursor-pointer"
                  title="Close (Esc)"
                  aria-label="Close Admin Dashboard"
                >
                  <X class="w-4 h-4" />
                </button>
              </div>
            </header>

            <!-- Mobile / Tablet Horizontal Nav -->
            <div class="lg:hidden px-3 py-2 bg-white dark:bg-[#0D1420] border-b border-slate-200 dark:border-slate-700/35 flex items-center gap-1.5 overflow-x-auto shrink-0">
              <button
                v-for="tab in allFlatTabs"
                :key="tab.id"
                type="button"
                @click="selectTab(tab.id)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap shrink-0 cursor-pointer transition-colors"
                :class="
                  activeTab === tab.id
                    ? 'bg-[#0B1220] dark:bg-[#24C9CF] text-white dark:text-[#061318] font-semibold'
                    : 'bg-slate-100 dark:bg-white/[0.05] text-slate-600 dark:text-[#A1ACBA]'
                "
              >
                <component :is="tab.icon" class="w-3.5 h-3.5" />
                <span>{{ tab.shortName || tab.name }}</span>
                <span
                  v-if="tab.id === 'messages' && unreadMessagesCount > 0"
                  class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[9px] font-mono leading-none"
                >
                  {{ unreadMessagesCount }}
                </span>
              </button>
            </div>

            <!-- Scrollable Content Canvas -->
            <div class="flex-1 overflow-y-auto p-4 sm:p-6">
              <Transition name="dc-fade-switch" mode="out-in">
                <!-- 0. OVERVIEW -->
                <AdminOverviewTab
                  v-if="activeTab === 'overview'"
                  key="tab-overview"
                  :admin-name="firstAdminName"
                  :projects-count="projects.length"
                  :skills-count="skills.length"
                  @navigate-tab="selectTab"
                  @quick-create="handleQuickCreate"
                />

                <!-- 1. CLIENTS & ACCESS -->
                <AdminClientsTab
                  v-else-if="activeTab === 'clients'"
                  key="tab-clients"
                  :projects="projects"
                  @clients-updated="clientAccounts = $event"
                />

                <!-- 2. ARTICLES & REVIEWS -->
                <AdminContentTab
                  v-else-if="activeTab === 'content'"
                  key="tab-content"
                  @content-updated="emit('refresh-data')"
                />

                <!-- 3. MESSAGES (SPLIT-PANE INBOX) -->
                <div v-else-if="activeTab === 'messages'" key="tab-messages" class="space-y-4">
                  <!-- Filter Toolbar -->
                  <div class="flex flex-col sm:flex-row gap-2.5">
                    <div class="relative flex-1">
                      <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                      <input
                        v-model="messageSearch"
                        type="text"
                        placeholder="Search by sender name, email, or project..."
                        class="dc-input pl-9 py-2 text-xs"
                      />
                    </div>
                    <div class="flex items-center gap-1.5 overflow-x-auto">
                      <button
                        v-for="f in messageFilters"
                        :key="f.id"
                        type="button"
                        @click="messageFilter = f.id"
                        class="px-3 py-2 rounded-xl text-xs font-medium border whitespace-nowrap transition-colors cursor-pointer"
                        :class="messageFilter === f.id ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/35 dark:border-[#24C9CF]/40' : 'bg-white dark:bg-[#101A28] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40'"
                      >
                        {{ f.label }}
                        <span v-if="f.id === 'unread' && unreadMessagesCount > 0" class="ml-1 font-mono text-[10px]">({{ unreadMessagesCount }})</span>
                      </button>
                    </div>
                  </div>

                  <!-- Split Pane Grid -->
                  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                    <!-- Inquiry List -->
                    <div
                      class="lg:col-span-5 space-y-2 max-h-[64vh] overflow-y-auto pr-1"
                      :class="selectedMessage ? 'hidden lg:block' : 'block'"
                    >
                      <div v-if="filteredMessages.length === 0" class="py-12 px-4 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
                        <Inbox class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
                        <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">
                          {{ messages.length === 0 ? 'No project inquiries yet.' : 'No messages match this filter.' }}
                        </p>
                      </div>

                      <div
                        v-for="msg in filteredMessages"
                        :key="msg.id"
                        role="button"
                        tabindex="0"
                        @click="openMessageConversation(msg)"
                        @keydown.enter="openMessageConversation(msg)"
                        class="p-3.5 rounded-2xl border text-left transition-all cursor-pointer"
                        :class="[
                          selectedMessage?.id === msg.id
                            ? 'bg-[#0E9AA7]/[0.07] dark:bg-[#24C9CF]/[0.10] border-[#0E9AA7]/50 dark:border-[#24C9CF]/50'
                            : (msg.is_read
                              ? 'bg-white dark:bg-[#101A28] border-slate-200 dark:border-slate-700/40 hover:border-slate-300 dark:hover:border-slate-600'
                              : 'bg-cyan-50/70 dark:bg-[#10202E] border-[#0E9AA7]/40 dark:border-[#24C9CF]/40'),
                        ]"
                      >
                        <div class="flex items-start justify-between gap-2">
                          <div class="flex items-center gap-2 min-w-0">
                            <span
                              v-if="!msg.is_read"
                              class="w-2 h-2 rounded-full bg-[#0E9AA7] dark:bg-[#24C9CF] shrink-0"
                              title="Unread"
                            ></span>
                            <span class="text-xs sm:text-sm font-semibold truncate">{{ msg.sender_name }}</span>
                          </div>
                          <span
                            class="px-2 py-0.5 rounded-full text-[10px] font-mono border shrink-0"
                            :class="getStatusClasses(msg.status)"
                          >
                            {{ getStatusLabel(msg.status) }}
                          </span>
                        </div>
                        <p class="text-[11px] font-mono text-slate-500 dark:text-[#728091] truncate mt-0.5">
                          {{ msg.project_type || 'General Inquiry' }}
                          <span v-if="msg.budget_range"> &middot; {{ msg.budget_range }}</span>
                        </p>
                        <p class="text-xs text-slate-600 dark:text-[#A1ACBA] mt-1.5 line-clamp-2 leading-relaxed">
                          {{ msg.message }}
                        </p>
                        <div class="mt-2 flex items-center justify-between text-[10px] font-mono text-slate-400 dark:text-[#728091]">
                          <span>{{ new Date(msg.created_at).toLocaleDateString() }}</span>
                          <span>{{ msg.conversations_count || 1 }} msg</span>
                        </div>
                      </div>
                    </div>

                    <!-- Conversation Panel -->
                    <div
                      class="lg:col-span-7 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 overflow-hidden flex flex-col min-h-[420px] max-h-[64vh]"
                      :class="selectedMessage ? 'flex' : 'hidden lg:flex'"
                    >
                      <!-- Empty Selection State -->
                      <div v-if="!selectedMessage" class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                        <MessageSquare class="w-10 h-10 text-slate-300 dark:text-slate-600 mb-3" />
                        <p class="text-sm font-semibold text-slate-700 dark:text-[#E5ECF2]">Select an inquiry to view</p>
                        <p class="text-xs text-slate-500 dark:text-[#728091] mt-1 max-w-xs">
                          Choose a message from the left to read the full conversation, update status, link a client, or reply via email.
                        </p>
                      </div>

                      <!-- Active Thread -->
                      <template v-else>
                        <div class="p-4 border-b border-slate-200 dark:border-slate-700/35 space-y-3 bg-slate-50/70 dark:bg-[#0D1420]/70">
                          <div class="flex flex-wrap items-center justify-between gap-2">
                            <button
                              type="button"
                              @click="selectedMessage = null"
                              class="lg:hidden inline-flex items-center gap-1 text-xs font-medium text-[#0E9AA7] dark:text-[#24C9CF] cursor-pointer"
                            >
                              <ArrowLeft class="w-3.5 h-3.5" />
                              <span>Back to Inbox</span>
                            </button>

                            <div class="min-w-0 flex-1">
                              <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold truncate">{{ selectedMessage.sender_name }}</span>
                                <span class="text-[11px] font-mono text-[#0E9AA7] dark:text-[#24C9CF] truncate">{{ selectedMessage.sender_email }}</span>
                              </div>
                              <p class="text-[11px] font-mono text-slate-500 dark:text-[#728091] mt-0.5">
                                {{ selectedMessage.project_type || 'General Inquiry' }}
                                <span v-if="selectedMessage.budget_range"> &middot; Budget: <span class="text-emerald-600 dark:text-emerald-400">{{ selectedMessage.budget_range }}</span></span>
                              </p>
                            </div>

                            <div class="flex items-center gap-2">
                              <select
                                :value="selectedMessage.status || 'pending'"
                                @change="handleChangeStatus($event.target.value)"
                                :disabled="updatingStatus"
                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-mono font-semibold border cursor-pointer focus:outline-none"
                                :class="getStatusClasses(selectedMessage.status)"
                              >
                                <option value="pending" class="bg-white dark:bg-[#0D1420] text-slate-900 dark:text-amber-300">Pending Review</option>
                                <option value="in_progress" class="bg-white dark:bg-[#0D1420] text-slate-900 dark:text-cyan-300">In Progress</option>
                                <option value="needs_revision" class="bg-white dark:bg-[#0D1420] text-slate-900 dark:text-purple-300">Needs Revision</option>
                                <option value="completed" class="bg-white dark:bg-[#0D1420] text-slate-900 dark:text-emerald-300">Completed</option>
                                <option value="cancelled" class="bg-white dark:bg-[#0D1420] text-slate-900 dark:text-rose-300">Cancelled</option>
                              </select>
                              <button
                                type="button"
                                @click="deleteMsg(selectedMessage.id)"
                                class="p-1.5 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 cursor-pointer"
                                title="Delete inquiry"
                              >
                                <Trash2 class="w-3.5 h-3.5" />
                              </button>
                            </div>
                          </div>

                          <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <select
                              :value="selectedMessage.user_id || ''"
                              @change="handleLinkMessageClient(selectedMessage.id, $event.target.value)"
                              class="px-2.5 py-1 rounded-lg bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-[11px] text-slate-700 dark:text-[#E5ECF2]"
                              title="Link inquiry to a registered client account"
                            >
                              <option value="">Unlinked inquiry</option>
                              <option v-for="c in clientAccounts" :key="c.id" :value="c.id">
                                Client: {{ c.name }} ({{ c.email }})
                              </option>
                            </select>
                            <span class="font-mono text-slate-400 dark:text-[#728091]">
                              {{ new Date(selectedMessage.created_at).toLocaleString() }}
                            </span>
                          </div>
                        </div>

                        <!-- Stream -->
                        <div class="flex-1 overflow-y-auto p-4 space-y-3">
                          <div
                            v-for="item in (selectedMessage.conversations || [])"
                            :key="item.id"
                            class="flex flex-col"
                            :class="item.sender_type === 'admin' ? 'items-end' : (item.sender_type === 'system' ? 'items-center' : 'items-start')"
                          >
                            <div
                              v-if="item.sender_type === 'system'"
                              class="px-3 py-1 rounded-full bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-slate-700/35 text-[10px] font-mono text-slate-500 dark:text-[#A1ACBA]"
                            >
                              {{ item.message }} &middot; {{ new Date(item.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}
                            </div>

                            <div
                              v-else-if="item.sender_type === 'admin'"
                              class="max-w-[85%] rounded-2xl rounded-tr-sm px-4 py-3 bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 border border-[#0E9AA7]/30 dark:border-[#24C9CF]/35 text-xs"
                            >
                              <div class="flex items-center justify-end gap-2 mb-1 text-[10px] font-mono">
                                <span class="text-slate-400 dark:text-[#728091]">{{ new Date(item.created_at).toLocaleString() }}</span>
                                <span class="text-[#0E9AA7] dark:text-[#24C9CF] font-bold">You</span>
                              </div>
                              <p class="leading-relaxed whitespace-pre-line text-slate-800 dark:text-[#F4F7FA]">{{ item.message }}</p>
                            </div>

                            <div
                              v-else
                              class="max-w-[85%] rounded-2xl rounded-tl-sm px-4 py-3 bg-slate-100 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/40 text-xs"
                            >
                              <div class="flex items-center gap-2 mb-1 text-[10px] font-mono">
                                <span class="text-emerald-600 dark:text-[#36D6B0] font-bold">Client</span>
                                <span class="text-slate-400 dark:text-[#728091]">{{ new Date(item.created_at).toLocaleString() }}</span>
                              </div>
                              <p class="leading-relaxed whitespace-pre-line text-slate-800 dark:text-[#F4F7FA]">{{ item.message }}</p>
                            </div>
                          </div>
                        </div>

                        <!-- Reply Composer -->
                        <form @submit.prevent="handleSendAdminReply" class="p-3.5 border-t border-slate-200 dark:border-slate-700/35 bg-slate-50/70 dark:bg-[#0D1420]/70 space-y-2.5">
                          <textarea
                            v-model="adminReplyText"
                            rows="2"
                            required
                            placeholder="Write your reply to the client..."
                            class="dc-input py-2 text-xs resize-none"
                          ></textarea>
                          <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600 dark:text-[#A1ACBA] cursor-pointer">
                              <input type="checkbox" v-model="notifyEmailClient" class="rounded accent-[#24C9CF]" />
                              <span>Notify via email (SMTP)</span>
                            </label>
                            <button
                              type="submit"
                              :disabled="sendingAdminReply || !adminReplyText.trim()"
                              class="dc-btn-primary py-2 px-4 text-xs disabled:opacity-50"
                            >
                              <Send class="w-3.5 h-3.5" />
                              <span>{{ sendingAdminReply ? 'Sending...' : 'Send Reply' }}</span>
                            </button>
                          </div>
                        </form>
                      </template>
                    </div>
                  </div>
                </div>

                <!-- 4. PROJECTS -->
                <div v-else-if="activeTab === 'projects'" key="tab-projects" class="space-y-5">
                  <!-- Project Create / Edit Form -->
                  <form
                    v-if="showProjectForm"
                    @submit.prevent="handleSaveProject"
                    class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#0D1420] border border-[#0E9AA7]/40 dark:border-[#24C9CF]/35 space-y-4"
                  >
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-200 dark:border-slate-700/35">
                      <div>
                        <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                          {{ isEditingProject ? `Edit Project: ${projectForm.title}` : 'Create New Project' }}
                        </h5>
                        <p class="text-[11px] text-slate-500 dark:text-[#728091] mt-0.5">Changes update the live portfolio immediately after saving.</p>
                      </div>
                      <button type="button" @click="showProjectForm = false" class="text-xs text-slate-500 hover:text-slate-900 dark:hover:text-white cursor-pointer">
                        Cancel
                      </button>
                    </div>

                    <div v-if="projectGeneralError" class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-300 text-xs">
                      {{ projectGeneralError }}
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                      <div class="sm:col-span-6">
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Project Title *</label>
                        <input
                          v-model="projectForm.title"
                          type="text"
                          placeholder="e.g. MarketWise AI"
                          class="dc-input py-2 text-xs"
                          :class="projectErrors.title ? '!border-rose-500' : ''"
                        />
                        <span v-if="projectErrors.title" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.title[0] }}</span>
                      </div>
                      <div class="sm:col-span-4">
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Category *</label>
                        <select
                          v-model="projectForm.category"
                          class="dc-input py-2 text-xs"
                          :class="projectErrors.category ? '!border-rose-500' : ''"
                        >
                          <option value="Full-Stack">Full-Stack</option>
                          <option value="AI & ML">AI &amp; ML</option>
                          <option value="Mobile & Web">Mobile &amp; Web</option>
                          <option value="Backend">Backend</option>
                          <option value="Frontend">Frontend</option>
                          <option value="Tools">Tools</option>
                        </select>
                        <span v-if="projectErrors.category" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.category[0] }}</span>
                      </div>
                      <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Order</label>
                        <input v-model.number="projectForm.sort_order" type="number" class="dc-input py-2 text-xs" />
                      </div>
                    </div>

                    <div>
                      <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Short Summary *</label>
                      <input
                        v-model="projectForm.summary"
                        type="text"
                        placeholder="One crisp sentence describing the project..."
                        class="dc-input py-2 text-xs"
                        :class="projectErrors.summary ? '!border-rose-500' : ''"
                      />
                      <span v-if="projectErrors.summary" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.summary[0] }}</span>
                    </div>

                    <div>
                      <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Full Description *</label>
                      <textarea
                        v-model="projectForm.description"
                        rows="3"
                        placeholder="Detailed breakdown of features and architecture..."
                        class="dc-input py-2 text-xs resize-y"
                        :class="projectErrors.description ? '!border-rose-500' : ''"
                      ></textarea>
                      <span v-if="projectErrors.description" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.description[0] }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Challenge &amp; Solution</label>
                        <textarea
                          v-model="projectForm.problem_solved"
                          rows="2"
                          placeholder="What problem does it solve?"
                          class="dc-input py-2 text-xs resize-y"
                        ></textarea>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Database &amp; Architecture</label>
                        <textarea
                          v-model="projectForm.database_architecture"
                          rows="2"
                          placeholder="Relational schema, APIs, caching, deployment..."
                          class="dc-input py-2 text-xs resize-y"
                        ></textarea>
                      </div>
                    </div>

                    <!-- Thumbnail Upload Zone -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                      <div class="lg:col-span-6 p-3.5 rounded-xl bg-slate-50 dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/60 flex items-center gap-3.5">
                        <div class="w-24 h-16 rounded-lg overflow-hidden bg-slate-200 dark:bg-[#080D14] border border-slate-200 dark:border-slate-700/40 flex items-center justify-center shrink-0">
                          <img v-if="projectForm.thumbnail_url" :src="projectForm.thumbnail_url" alt="Thumbnail preview" class="w-full h-full object-cover" />
                          <ImageIcon v-else class="w-5 h-5 text-slate-400" />
                        </div>
                        <div class="flex-1 min-w-0 space-y-2">
                          <div class="flex flex-wrap items-center gap-2">
                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] text-xs font-semibold cursor-pointer hover:opacity-90">
                              <Upload class="w-3.5 h-3.5" />
                              <span>{{ uploadingThumbnail ? 'Uploading...' : 'Upload Image' }}</span>
                              <input type="file" accept="image/*" class="hidden" @change="handleUploadProjectThumbnail" :disabled="uploadingThumbnail" />
                            </label>
                            <button
                              v-if="projectForm.thumbnail_url"
                              type="button"
                              @click="projectForm.thumbnail_url = ''"
                              class="text-xs text-rose-500 hover:underline cursor-pointer"
                            >
                              Remove
                            </button>
                          </div>
                          <input
                            v-model="projectForm.thumbnail_url"
                            placeholder="Or paste /images/... or https://... URL"
                            class="dc-input py-1.5 text-[11px]"
                            :class="projectErrors.thumbnail_url ? '!border-rose-500' : ''"
                          />
                          <span v-if="projectErrors.thumbnail_url" class="text-[11px] text-rose-500 block">{{ projectErrors.thumbnail_url[0] }}</span>
                        </div>
                      </div>

                      <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-3 content-center">
                        <div>
                          <div class="flex items-center justify-between mb-1">
                            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">
                              <TechIcons name="github" custom-class="w-3.5 h-3.5" />
                              <span>GitHub URL</span>
                            </label>
                            <a
                              v-if="normalizeLinkPreview(projectForm.github_url)"
                              :href="normalizeLinkPreview(projectForm.github_url)"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="text-[10px] font-mono text-[#0E9AA7] dark:text-[#24C9CF] hover:underline"
                            >
                              Test &nearr;
                            </a>
                          </div>
                          <input
                            v-model="projectForm.github_url"
                            placeholder="https://github.com/..."
                            class="dc-input py-2 text-xs"
                            :class="projectErrors.github_url ? '!border-rose-500' : ''"
                          />
                          <span v-if="projectErrors.github_url" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.github_url[0] }}</span>
                        </div>
                        <div>
                          <div class="flex items-center justify-between mb-1">
                            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">
                              <TechIcons name="vercel" custom-class="w-3 h-3" />
                              <span>Vercel URL</span>
                            </label>
                            <a
                              v-if="normalizeLinkPreview(projectForm.vercel_url)"
                              :href="normalizeLinkPreview(projectForm.vercel_url)"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="text-[10px] font-mono text-[#0E9AA7] dark:text-[#24C9CF] hover:underline"
                            >
                              Test &nearr;
                            </a>
                          </div>
                          <input
                            v-model="projectForm.vercel_url"
                            placeholder="https://your-project.vercel.app"
                            class="dc-input py-2 text-xs"
                            :class="projectErrors.vercel_url ? '!border-rose-500' : ''"
                          />
                          <span v-if="projectErrors.vercel_url" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.vercel_url[0] }}</span>
                        </div>
                        <div class="sm:col-span-2">
                          <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">Live Demo URL (optional — for non-Vercel domains)</label>
                            <a
                              v-if="normalizeLinkPreview(projectForm.live_demo_url)"
                              :href="normalizeLinkPreview(projectForm.live_demo_url)"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="text-[10px] font-mono text-[#0E9AA7] dark:text-[#24C9CF] hover:underline"
                            >
                              Test &nearr;
                            </a>
                          </div>
                          <input
                            v-model="projectForm.live_demo_url"
                            placeholder="https://..."
                            class="dc-input py-2 text-xs"
                            :class="projectErrors.live_demo_url ? '!border-rose-500' : ''"
                          />
                          <span v-if="projectErrors.live_demo_url" class="text-[11px] text-rose-500 mt-1 block">{{ projectErrors.live_demo_url[0] }}</span>
                        </div>
                      </div>
                    </div>

                    <!-- Tech Stack Chips -->
                    <div>
                      <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1.5">
                        Attached Technologies ({{ projectForm.skill_ids.length }} selected)
                      </label>
                      <div class="flex flex-wrap gap-1.5 p-3 rounded-xl bg-slate-50 dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 max-h-36 overflow-y-auto">
                        <label
                          v-for="skill in skills"
                          :key="skill.id"
                          class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs cursor-pointer transition-colors border"
                          :class="projectForm.skill_ids.includes(skill.id)
                            ? 'bg-[#0E9AA7]/15 dark:bg-[#24C9CF]/20 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/40 dark:border-[#24C9CF]/45 font-medium'
                            : 'bg-white dark:bg-white/[0.04] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40 hover:border-slate-400'"
                        >
                          <input type="checkbox" :value="skill.id" v-model="projectForm.skill_ids" class="hidden" />
                          <span>{{ skill.name }}</span>
                        </label>
                      </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-200 dark:border-slate-700/35">
                      <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-[#E5ECF2] cursor-pointer">
                        <input type="checkbox" v-model="projectForm.is_featured" class="rounded accent-[#24C9CF]" />
                        <span>Feature on Homepage</span>
                      </label>
                      <div class="flex items-center gap-2">
                        <button type="button" @click="showProjectForm = false" class="dc-btn-secondary py-2 px-4 text-xs">Cancel</button>
                        <button type="submit" :disabled="projectSaving" class="dc-btn-primary py-2 px-5 text-xs disabled:opacity-50">
                          {{ projectSaving ? 'Saving...' : (isEditingProject ? 'Update Project' : 'Save Project') }}
                        </button>
                      </div>
                    </div>
                  </form>

                  <!-- Client Delivery Manager -->
                  <AdminProjectDeliveryDrawer
                    v-if="deliveryProjectId"
                    :project-id="deliveryProjectId"
                    @close="deliveryProjectId = null"
                    @updated="emit('refresh-data')"
                  />

                  <!-- Search & Category Filter -->
                  <div class="flex flex-col sm:flex-row gap-2.5">
                    <div class="relative flex-1">
                      <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                      <input v-model="projectSearch" type="text" placeholder="Search projects by title, summary, or tech..." class="dc-input pl-9 py-2 text-xs" />
                    </div>
                    <div class="flex items-center gap-1.5 overflow-x-auto">
                      <button
                        v-for="cat in projectFilterCategories"
                        :key="cat"
                        type="button"
                        @click="projectCategoryFilter = cat"
                        class="px-3 py-2 rounded-xl text-xs font-medium border whitespace-nowrap transition-colors cursor-pointer"
                        :class="projectCategoryFilter === cat ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/35 dark:border-[#24C9CF]/40' : 'bg-white dark:bg-[#101A28] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40'"
                      >
                        {{ cat }}
                      </button>
                    </div>
                  </div>

                  <!-- Projects List -->
                  <div v-if="filteredAdminProjects.length === 0" class="py-12 text-center rounded-2xl bg-white dark:bg-[#101A28] border border-dashed border-slate-300 dark:border-slate-700/50">
                    <FolderKanban class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" />
                    <p class="text-xs font-medium text-slate-600 dark:text-[#A1ACBA]">No projects match your search.</p>
                  </div>

                  <div v-else class="space-y-3">
                    <div
                      v-for="proj in filteredAdminProjects"
                      :key="proj.id"
                      class="p-3.5 sm:p-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 hover:border-[#0E9AA7]/40 dark:hover:border-[#24C9CF]/35 transition-colors flex flex-col md:flex-row md:items-center justify-between gap-4"
                    >
                      <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                        <div class="w-20 h-14 rounded-xl overflow-hidden bg-slate-100 dark:bg-[#080D14] border border-slate-200 dark:border-slate-700/40 flex items-center justify-center shrink-0">
                          <img v-if="proj.thumbnail_url" :src="proj.thumbnail_url" :alt="proj.title" class="w-full h-full object-cover" />
                          <ImageIcon v-else class="w-4 h-4 text-slate-400" />
                        </div>
                        <div class="min-w-0">
                          <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            <span class="text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA]">{{ proj.title }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF]">
                              {{ proj.category }}
                            </span>
                            <span v-if="proj.is_featured" class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-emerald-500/10 text-emerald-700 dark:text-[#36D6B0] border border-emerald-500/25">
                              Featured
                            </span>
                          </div>
                          <p class="text-xs text-slate-600 dark:text-[#A1ACBA] line-clamp-1 max-w-xl">{{ proj.summary }}</p>
                          <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                            <span
                              v-for="sk in (proj.skills || []).slice(0, 4)"
                              :key="sk.id || sk.name"
                              class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-100 dark:bg-white/[0.05] text-slate-600 dark:text-[#A1ACBA]"
                            >
                              {{ sk.name }}
                            </span>
                            <span v-if="(proj.skills || []).length > 4" class="text-[10px] font-mono text-slate-400">
                              +{{ proj.skills.length - 4 }}
                            </span>
                            <a
                              v-if="normalizeLinkPreview(proj.github_url)"
                              :href="normalizeLinkPreview(proj.github_url)"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-mono border border-slate-200 dark:border-slate-700/50 text-slate-600 dark:text-[#E5ECF2] hover:border-[#0E9AA7] dark:hover:border-[#24C9CF]"
                            >
                              <TechIcons name="github" custom-class="w-3 h-3" />
                              <span>GitHub</span>
                            </a>
                            <a
                              v-if="normalizeLinkPreview(proj.vercel_url)"
                              :href="normalizeLinkPreview(proj.vercel_url)"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-mono font-semibold bg-slate-900 text-white dark:bg-white dark:text-[#0B1220] hover:opacity-85"
                            >
                              <TechIcons name="vercel" custom-class="w-2.5 h-2.5" />
                              <span>Vercel</span>
                            </a>
                          </div>
                        </div>
                      </div>

                      <div class="flex items-center gap-2 shrink-0 self-end md:self-center">
                        <button
                          type="button"
                          @click="deliveryProjectId = proj.id"
                          class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-500/10 text-xs font-medium text-emerald-700 dark:text-[#36D6B0] hover:bg-emerald-500/20 transition-colors cursor-pointer"
                        >
                          <Layers class="w-3.5 h-3.5" />
                          <span>Delivery</span>
                        </button>
                        <button
                          type="button"
                          @click="openProjectForm(proj)"
                          class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-xs font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#0E9AA7]/20 dark:hover:bg-[#24C9CF]/20 transition-colors cursor-pointer"
                        >
                          <Pencil class="w-3.5 h-3.5" />
                          <span>Edit</span>
                        </button>
                        <button
                          type="button"
                          @click="deleteProj(proj.id)"
                          class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-500/10 text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 transition-colors cursor-pointer"
                          title="Delete project"
                        >
                          <Trash2 class="w-3.5 h-3.5" />
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- 5. SKILLS & TECH -->
                <div v-else-if="activeTab === 'skills'" key="tab-skills" class="space-y-5">
                  <form
                    v-if="showSkillForm"
                    @submit.prevent="handleSaveSkill"
                    class="p-5 rounded-2xl bg-white dark:bg-[#0D1420] border border-[#0E9AA7]/40 dark:border-[#24C9CF]/35 space-y-4"
                  >
                    <div class="flex items-center justify-between">
                      <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                        {{ isEditingSkill ? `Edit Skill: ${skillForm.name}` : 'Add New Skill' }}
                      </h5>
                      <button type="button" @click="showSkillForm = false" class="text-xs text-slate-500 hover:text-slate-900 dark:hover:text-white cursor-pointer">
                        Cancel
                      </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Skill Name *</label>
                        <input
                          v-model="skillForm.name"
                          type="text"
                          placeholder="e.g. Docker"
                          class="dc-input py-2 text-xs"
                          :class="skillErrors.name ? '!border-rose-500' : ''"
                        />
                        <span v-if="skillErrors.name" class="text-[11px] text-rose-500 mt-1 block">{{ skillErrors.name[0] }}</span>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Category *</label>
                        <select
                          v-model="skillForm.category"
                          class="dc-input py-2 text-xs"
                          :class="skillErrors.category ? '!border-rose-500' : ''"
                        >
                          <option value="backend">Backend</option>
                          <option value="frontend">Frontend</option>
                          <option value="database">Database</option>
                          <option value="tools">Tools</option>
                        </select>
                        <span v-if="skillErrors.category" class="text-[11px] text-rose-500 mt-1 block">{{ skillErrors.category[0] }}</span>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Proficiency ({{ skillForm.proficiency_percentage }}%)</label>
                        <input
                          v-model.number="skillForm.proficiency_percentage"
                          type="number"
                          min="1"
                          max="100"
                          class="dc-input py-2 text-xs"
                          :class="skillErrors.proficiency_percentage ? '!border-rose-500' : ''"
                        />
                        <span v-if="skillErrors.proficiency_percentage" class="text-[11px] text-rose-500 mt-1 block">{{ skillErrors.proficiency_percentage[0] }}</span>
                      </div>
                    </div>

                    <div class="flex justify-end gap-2">
                      <button type="button" @click="showSkillForm = false" class="dc-btn-secondary py-2 px-4 text-xs">Cancel</button>
                      <button type="submit" :disabled="skillSaving" class="dc-btn-primary py-2 px-5 text-xs disabled:opacity-50">
                        {{ skillSaving ? 'Saving...' : (isEditingSkill ? 'Update Skill' : 'Save Skill') }}
                      </button>
                    </div>
                  </form>

                  <!-- Search & Category Pills -->
                  <div class="flex flex-col sm:flex-row gap-2.5">
                    <div class="relative flex-1">
                      <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                      <input v-model="skillSearch" type="text" placeholder="Search skills..." class="dc-input pl-9 py-2 text-xs" />
                    </div>
                    <div class="flex items-center gap-1.5 overflow-x-auto">
                      <button
                        v-for="cat in skillFilterCategories"
                        :key="cat.id"
                        type="button"
                        @click="skillCategoryFilter = cat.id"
                        class="px-3 py-2 rounded-xl text-xs font-medium border whitespace-nowrap transition-colors cursor-pointer"
                        :class="skillCategoryFilter === cat.id ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/35 dark:border-[#24C9CF]/40' : 'bg-white dark:bg-[#101A28] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40'"
                      >
                        {{ cat.label }}
                      </button>
                    </div>
                  </div>

                  <!-- Skills Grid -->
                  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div
                      v-for="s in filteredAdminSkills"
                      :key="s.id"
                      class="p-4 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 flex items-center justify-between gap-3 hover:border-[#0E9AA7]/40 dark:hover:border-[#24C9CF]/35 transition-colors"
                    >
                      <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                          <span class="text-xs font-bold truncate">{{ s.name }}</span>
                          <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 dark:bg-white/[0.06] text-slate-500 dark:text-[#A1ACBA] uppercase font-mono shrink-0">
                            {{ s.category }}
                          </span>
                        </div>
                        <div class="w-full bg-slate-200 dark:bg-white/10 h-1.5 rounded-full mt-2.5 overflow-hidden">
                          <div class="bg-gradient-to-r from-[#24C9CF] to-[#36D6B0] h-full rounded-full" :style="{ width: `${s.proficiency_percentage}%` }"></div>
                        </div>
                        <span class="text-[10px] text-slate-500 dark:text-[#728091] mt-1 block font-mono">{{ s.proficiency_percentage }}% proficiency</span>
                      </div>

                      <div class="flex flex-col gap-1 shrink-0">
                        <button
                          type="button"
                          @click="openSkillForm(s)"
                          class="p-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#0E9AA7]/20 dark:hover:bg-[#24C9CF]/20 cursor-pointer"
                          title="Edit"
                        >
                          <Pencil class="w-3.5 h-3.5" />
                        </button>
                        <button
                          type="button"
                          @click="deleteSkill(s.id)"
                          class="p-1.5 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 cursor-pointer"
                          title="Delete"
                        >
                          <Trash2 class="w-3.5 h-3.5" />
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- 6. JOURNEY & EXPERIENCE -->
                <div v-else-if="activeTab === 'experiences'" key="tab-experiences" class="space-y-5">
                  <form
                    v-if="showExpForm"
                    @submit.prevent="handleSaveExp"
                    class="p-5 rounded-2xl bg-white dark:bg-[#0D1420] border border-[#0E9AA7]/40 dark:border-[#24C9CF]/35 space-y-4"
                  >
                    <div class="flex items-center justify-between">
                      <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                        {{ isEditingExp ? `Edit Entry: ${expForm.role_title}` : 'New Timeline Entry' }}
                      </h5>
                      <button type="button" @click="showExpForm = false" class="text-xs text-slate-500 hover:text-slate-900 dark:hover:text-white cursor-pointer">
                        Cancel
                      </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Period *</label>
                        <input v-model="expForm.period" type="text" placeholder="2025 – Present" class="dc-input py-2 text-xs" :class="expErrors.period ? '!border-rose-500' : ''" />
                        <span v-if="expErrors.period" class="text-[11px] text-rose-500 mt-1 block">{{ expErrors.period[0] }}</span>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Role / Degree *</label>
                        <input v-model="expForm.role_title" type="text" placeholder="Full-Stack Software Engineer" class="dc-input py-2 text-xs" :class="expErrors.role_title ? '!border-rose-500' : ''" />
                        <span v-if="expErrors.role_title" class="text-[11px] text-rose-500 mt-1 block">{{ expErrors.role_title[0] }}</span>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Organization / University *</label>
                        <input v-model="expForm.institution" type="text" placeholder="Wollo University" class="dc-input py-2 text-xs" :class="expErrors.institution ? '!border-rose-500' : ''" />
                        <span v-if="expErrors.institution" class="text-[11px] text-rose-500 mt-1 block">{{ expErrors.institution[0] }}</span>
                      </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Type *</label>
                        <select v-model="expForm.type" class="dc-input py-2 text-xs" :class="expErrors.type ? '!border-rose-500' : ''">
                          <option value="career">Career</option>
                          <option value="education">Education</option>
                        </select>
                        <span v-if="expErrors.type" class="text-[11px] text-rose-500 mt-1 block">{{ expErrors.type[0] }}</span>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Sort Order</label>
                        <input v-model.number="expForm.sort_order" type="number" class="dc-input py-2 text-xs" />
                      </div>
                      <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Description (one bullet per line)</label>
                        <textarea v-model="expForm.description" rows="3" placeholder="Key achievements, tech stack, focus areas..." class="dc-input py-2 text-xs resize-y"></textarea>
                      </div>
                    </div>

                    <div class="flex justify-end gap-2">
                      <button type="button" @click="showExpForm = false" class="dc-btn-secondary py-2 px-4 text-xs">Cancel</button>
                      <button type="submit" :disabled="expSaving" class="dc-btn-primary py-2 px-5 text-xs disabled:opacity-50">
                        {{ expSaving ? 'Saving...' : (isEditingExp ? 'Update Entry' : 'Save Entry') }}
                      </button>
                    </div>
                  </form>

                  <!-- Type Filter -->
                  <div class="flex items-center gap-1.5">
                    <button
                      v-for="t in expFilters"
                      :key="t.id"
                      type="button"
                      @click="expTypeFilter = t.id"
                      class="px-3 py-1.5 rounded-xl text-xs font-medium border transition-colors cursor-pointer"
                      :class="expTypeFilter === t.id ? 'bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/15 text-[#0E9AA7] dark:text-[#24C9CF] border-[#0E9AA7]/35 dark:border-[#24C9CF]/40' : 'bg-white dark:bg-[#101A28] text-slate-600 dark:text-[#A1ACBA] border-slate-200 dark:border-slate-700/40'"
                    >
                      {{ t.label }}
                    </button>
                  </div>

                  <!-- Timeline List -->
                  <div class="space-y-3">
                    <div
                      v-for="exp in filteredAdminExperiences"
                      :key="exp.id"
                      class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 flex flex-col sm:flex-row sm:items-start justify-between gap-4"
                    >
                      <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                          <span
                            class="px-2 py-0.5 rounded-full text-[10px] font-mono uppercase border"
                            :class="exp.type === 'education' ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-300 border-indigo-500/25' : 'bg-emerald-500/10 text-emerald-700 dark:text-[#36D6B0] border-emerald-500/25'"
                          >
                            {{ exp.type }}
                          </span>
                          <span class="text-xs font-mono text-[#0E9AA7] dark:text-[#24C9CF]">{{ exp.period }}</span>
                        </div>
                        <h5 class="text-sm font-bold text-[#0B1220] dark:text-[#F4F7FA]">{{ exp.role_title }}</h5>
                        <p class="text-xs font-mono text-slate-500 dark:text-[#728091]">{{ exp.institution }}</p>
                        <p v-if="exp.description" class="text-xs text-slate-600 dark:text-[#A1ACBA] whitespace-pre-line leading-relaxed pt-1">
                          {{ exp.description }}
                        </p>
                      </div>

                      <div class="flex items-center gap-2 shrink-0 self-end sm:self-start">
                        <button
                          type="button"
                          @click="openExpForm(exp)"
                          class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0E9AA7]/10 dark:bg-[#24C9CF]/10 text-xs font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:bg-[#0E9AA7]/20 dark:hover:bg-[#24C9CF]/20 cursor-pointer"
                        >
                          <Pencil class="w-3.5 h-3.5" />
                          <span>Edit</span>
                        </button>
                        <button
                          type="button"
                          @click="deleteExp(exp.id)"
                          class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-500/10 text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-500/20 cursor-pointer"
                          title="Delete entry"
                        >
                          <Trash2 class="w-3.5 h-3.5" />
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- 7. PROFILE SETTINGS -->
                <div v-else-if="activeTab === 'profile'" key="tab-profile">
                  <form @submit.prevent="handleSaveProfile" class="space-y-5">
                    <div v-if="profileSaveNotice" class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-[#36D6B0] text-xs font-medium flex items-center gap-2">
                      <CheckCircle2 class="w-4 h-4 shrink-0" />
                      <span>{{ profileSaveNotice }}</span>
                    </div>

                    <!-- Card 1: Identity & Hero -->
                    <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                      <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                        Identity &amp; Hero Section
                      </h5>
                      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Brand Name</label>
                          <input v-model="profileForm.brand_name" class="dc-input py-2 text-xs" />
                        </div>
                        <div>
                          <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Developer Name</label>
                          <input v-model="profileForm.developer_name" class="dc-input py-2 text-xs" />
                        </div>
                        <div>
                          <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Role Tagline</label>
                          <input v-model="profileForm.tagline" class="dc-input py-2 text-xs" />
                        </div>
                        <div>
                          <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Status Badge</label>
                          <input v-model="profileForm.status_badge" class="dc-input py-2 text-xs" />
                        </div>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Hero Title</label>
                        <input v-model="profileForm.hero_title" class="dc-input py-2 text-xs" />
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Hero Subtitle</label>
                        <textarea v-model="profileForm.hero_subtitle" rows="2" class="dc-input py-2 text-xs resize-y"></textarea>
                      </div>
                    </section>

                    <!-- Card 2: About Bio -->
                    <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                      <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                        About Section
                      </h5>
                      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                          <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">About Heading</label>
                          <input v-model="profileForm.about_heading" placeholder="About Me" class="dc-input py-2 text-xs" />
                        </div>
                        <div>
                          <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">About Lead</label>
                          <input v-model="profileForm.about_lead" class="dc-input py-2 text-xs" />
                        </div>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">About Bio</label>
                        <textarea v-model="profileForm.about_bio" rows="4" class="dc-input py-2 text-xs resize-y"></textarea>
                      </div>
                    </section>

                    <!-- Card 3: Media (Avatar & CV) -->
                    <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                      <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                        Profile Photo &amp; CV Document
                      </h5>
                      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/35 flex items-center gap-4">
                          <img
                            v-if="profileForm.avatar_url"
                            :src="profileForm.avatar_url"
                            alt="Avatar preview"
                            class="w-16 h-16 rounded-full object-cover border-2 border-[#24C9CF]/40 shrink-0"
                          />
                          <div v-else class="w-16 h-16 rounded-full bg-[#24C9CF]/10 border border-[#24C9CF]/30 flex items-center justify-center text-[#0E9AA7] dark:text-[#24C9CF] font-display font-bold shrink-0">
                            {{ adminInitial }}
                          </div>
                          <div class="flex-1 min-w-0 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                              <span class="text-xs font-semibold">Avatar Image</span>
                              <label class="inline-flex items-center gap-1 text-xs font-medium text-[#0E9AA7] dark:text-[#24C9CF] hover:underline cursor-pointer">
                                <Upload class="w-3.5 h-3.5" />
                                <span>{{ uploadingAvatar ? 'Uploading...' : 'Upload' }}</span>
                                <input type="file" accept="image/*" class="hidden" @change="handleUploadAvatar" :disabled="uploadingAvatar" />
                              </label>
                            </div>
                            <input v-model="profileForm.avatar_url" placeholder="/images/avatar.png or https://..." class="dc-input py-1.5 text-[11px]" />
                          </div>
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/35 space-y-2.5">
                          <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-semibold">CV Document (PDF)</span>
                            <div class="flex items-center gap-3">
                              <a :href="api.getDownloadCvUrl()" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs text-[#0E9AA7] dark:text-[#24C9CF] hover:underline">
                                <Eye class="w-3.5 h-3.5" />
                                <span>Preview</span>
                              </a>
                              <label class="inline-flex items-center gap-1 text-xs font-medium text-emerald-600 dark:text-[#36D6B0] hover:underline cursor-pointer">
                                <Upload class="w-3.5 h-3.5" />
                                <span>{{ uploadingCv ? 'Uploading...' : 'Upload PDF' }}</span>
                                <input type="file" accept=".pdf" class="hidden" @change="handleUploadCv" :disabled="uploadingCv" />
                              </label>
                            </div>
                          </div>
                          <div class="flex gap-2">
                            <input v-model="profileForm.cv_url" placeholder="/api/v1/download-cv" class="dc-input py-1.5 text-[11px] font-mono flex-1" />
                            <button
                              type="button"
                              @click="profileForm.cv_url = '/api/v1/download-cv'"
                              class="px-3 py-1.5 rounded-xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/50 text-[11px] font-medium text-slate-600 dark:text-[#A1ACBA] hover:text-[#0B1220] dark:hover:text-white shrink-0 cursor-pointer"
                            >
                              Reset Auto
                            </button>
                          </div>
                          <p class="text-[11px] text-slate-500 dark:text-[#728091]">
                            {{ isCustomCvUploaded ? 'Custom uploaded PDF is active.' : 'Using auto-generated dynamic CV from database.' }}
                          </p>
                        </div>
                      </div>
                    </section>

                    <!-- Card 4: Contact & Social Links -->
                    <section class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                      <div>
                        <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                          Contact &amp; Social Links
                        </h5>
                        <p class="text-[11px] text-slate-500 dark:text-[#728091] mt-0.5">
                          Syncs automatically across Hero, About, Contact, and Footer. Leave blank to hide a link.
                        </p>
                      </div>

                      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                          <label for="profile-email" class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">Email Address</label>
                          <input id="profile-email" v-model="profileForm.email" type="email" placeholder="you@example.com" class="dc-input py-2 text-xs" :class="profileErrors.email ? '!border-rose-500' : ''" />
                          <span v-if="profileErrors.email" class="text-[11px] text-rose-500 mt-1 block">{{ profileErrors.email[0] }}</span>
                        </div>
                        <div v-for="social in socialFields" :key="social.key">
                          <div class="flex items-center justify-between mb-1">
                            <label :for="`profile-${social.key}`" class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2]">{{ social.label }}</label>
                            <a
                              v-if="normalizeLinkPreview(profileForm[social.key])"
                              :href="normalizeLinkPreview(profileForm[social.key])"
                              target="_blank"
                              rel="noopener noreferrer"
                              class="text-[10px] font-mono text-[#0E9AA7] dark:text-[#24C9CF] hover:underline"
                            >
                              Test &nearr;
                            </a>
                          </div>
                          <input
                            :id="`profile-${social.key}`"
                            v-model="profileForm[social.key]"
                            type="text"
                            :placeholder="social.placeholder"
                            class="dc-input py-2 text-xs"
                            :class="profileErrors[social.key] ? '!border-rose-500' : ''"
                          />
                          <span v-if="profileErrors[social.key]" class="text-[11px] text-rose-500 mt-1 block">{{ profileErrors[social.key][0] }}</span>
                        </div>
                      </div>
                    </section>

                    <!-- Card 5: Stats Metrics -->
                    <section v-if="Array.isArray(profileForm.stats)" class="p-5 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                      <h5 class="text-xs font-mono font-bold uppercase tracking-wider text-[#0E9AA7] dark:text-[#24C9CF]">
                        Homepage Stats Cards
                      </h5>
                      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div
                          v-for="(st, sIdx) in profileForm.stats"
                          :key="sIdx"
                          class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/35 space-y-2"
                        >
                          <div class="flex items-center justify-between text-[10px] font-mono text-slate-400 dark:text-[#728091]">
                            <span>Metric #{{ sIdx + 1 }}</span>
                            <span class="text-[#0E9AA7] dark:text-[#24C9CF] uppercase">{{ st.accent || 'cyan' }}</span>
                          </div>
                          <input v-model="st.value" placeholder="e.g. 6+" class="dc-input py-1.5 text-xs font-bold" />
                          <input v-model="st.label" placeholder="Short label" class="dc-input py-1.5 text-xs" />
                        </div>
                      </div>
                    </section>

                    <!-- Sticky Save Bar -->
                    <div class="sticky bottom-0 -mx-4 sm:-mx-6 -mb-4 sm:-mb-6 px-4 sm:px-6 py-3.5 bg-white/95 dark:bg-[#0D1420]/95 backdrop-blur border-t border-slate-200 dark:border-slate-700/40 flex flex-wrap items-center justify-between gap-3">
                      <span class="text-xs text-slate-500 dark:text-[#728091]">
                        Updates save directly to the database and refresh your portfolio.
                      </span>
                      <button type="submit" :disabled="profileSaving" class="dc-btn-primary py-2.5 px-6 text-xs disabled:opacity-50">
                        <Save class="w-3.5 h-3.5" />
                        <span>{{ profileSaving ? 'Saving...' : 'Save Profile Changes' }}</span>
                      </button>
                    </div>
                  </form>
                </div>

                <!-- 8. SECURITY -->
                <div v-else-if="activeTab === 'security'" key="tab-security" class="max-w-2xl space-y-5">
                  <div v-if="securityNotice" class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-[#36D6B0] text-xs font-medium flex items-center gap-2">
                    <CheckCircle2 class="w-4 h-4 shrink-0" />
                    <span>{{ securityNotice }}</span>
                  </div>

                  <div v-if="securityGeneralError" class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-300 text-xs">
                    {{ securityGeneralError }}
                  </div>

                  <form @submit.prevent="handleChangePassword" class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-[#101A28] border border-slate-200 dark:border-slate-700/40 space-y-4">
                    <div>
                      <h5 class="text-sm font-bold flex items-center gap-2">
                        <KeyRound class="w-4 h-4 text-[#0E9AA7] dark:text-[#24C9CF]" />
                        <span>Change Administrator Password</span>
                      </h5>
                      <p class="text-xs text-slate-500 dark:text-[#728091] mt-1">
                        Use a strong, unique password with at least 8 characters.
                      </p>
                    </div>

                    <div v-for="field in passwordFieldsConfig" :key="field.key">
                      <label class="block text-xs font-medium text-slate-700 dark:text-[#E5ECF2] mb-1">{{ field.label }}</label>
                      <div class="relative">
                        <input
                          v-model="passwordForm[field.key]"
                          :type="showPasswords[field.key] ? 'text' : 'password'"
                          placeholder="••••••••"
                          @input="handlePasswordInput(field.key)"
                          @blur="handlePasswordBlur(field.key)"
                          class="dc-input py-2.5 pr-10 text-xs"
                          :class="getPasswordInputClass(field.key)"
                        />
                        <button
                          type="button"
                          @click="showPasswords[field.key] = !showPasswords[field.key]"
                          class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer"
                          :aria-label="showPasswords[field.key] ? 'Hide password' : 'Show password'"
                        >
                          <EyeOff v-if="showPasswords[field.key]" class="w-4 h-4" />
                          <Eye v-else class="w-4 h-4" />
                        </button>
                      </div>
                      <span v-if="passwordErrors[field.key]" class="text-[11px] text-rose-500 mt-1 block">
                        {{ Array.isArray(passwordErrors[field.key]) ? passwordErrors[field.key][0] : passwordErrors[field.key] }}
                      </span>
                    </div>

                    <!-- Strength Bar & Checklist -->
                    <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-[#0D1420] border border-slate-200 dark:border-slate-700/35 space-y-2.5">
                      <div class="flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 dark:text-[#A1ACBA]">Password Strength</span>
                        <span class="font-mono font-semibold" :class="passwordStrength.textClass">{{ passwordStrength.label }}</span>
                      </div>
                      <div class="w-full h-1.5 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                        <div
                          class="h-full rounded-full transition-all duration-300"
                          :class="passwordStrength.barClass"
                          :style="{ width: `${passwordStrength.percent}%` }"
                        ></div>
                      </div>
                      <ul class="grid grid-cols-1 sm:grid-cols-3 gap-1.5 pt-1 text-[11px]">
                        <li
                          v-for="rule in passwordRules"
                          :key="rule.label"
                          class="flex items-center gap-1.5"
                          :class="rule.ok ? 'text-emerald-600 dark:text-[#36D6B0]' : 'text-slate-400 dark:text-[#728091]'"
                        >
                          <CheckCircle2 class="w-3.5 h-3.5 shrink-0" />
                          <span>{{ rule.label }}</span>
                        </li>
                      </ul>
                    </div>

                    <div class="pt-1">
                      <button type="submit" :disabled="passwordSaving" class="dc-btn-primary py-2.5 px-6 text-xs disabled:opacity-50">
                        <Shield class="w-3.5 h-3.5" />
                        <span>{{ passwordSaving ? 'Updating...' : 'Update Password' }}</span>
                      </button>
                    </div>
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
  ArrowLeft,
  Briefcase,
  CheckCircle2,
  Cpu,
  Eye,
  EyeOff,
  FileText,
  FolderKanban,
  Image as ImageIcon,
  Inbox,
  KeyRound,
  Layers,
  LayoutDashboard,
  LogOut,
  MessageSquare,
  Pencil,
  Plus,
  RefreshCw,
  Save,
  Search,
  Send,
  Settings,
  Shield,
  Trash2,
  Upload,
  Users,
  X,
} from 'lucide-vue-next'
import { api } from '../services/api'
import { normalizeSocialUrl, safeExternalUrl } from '../utils/urlHelpers'
import { useAuth } from '../composables/useAuth'
import { useToast } from '../composables/useToast'
import AdminOverviewTab from './admin/AdminOverviewTab.vue'
import AdminClientsTab from './admin/AdminClientsTab.vue'
import AdminContentTab from './admin/AdminContentTab.vue'
import AdminProjectDeliveryDrawer from './admin/AdminProjectDeliveryDrawer.vue'
import TechIcons from './TechIcons.vue'

const toast = useToast()
const { user, isAuthenticated, isAdmin, logout } = useAuth()

const props = defineProps({
  isOpen: Boolean,
  currentProfile: Object,
  projects: {
    type: Array,
    default: () => [],
  },
  skills: {
    type: Array,
    default: () => [],
  },
  experiences: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['close', 'refresh-data', 'signed-out'])

const activeTab = ref('overview')

const navGroups = computed(() => [
  {
    label: 'Workspace',
    items: [
      { id: 'overview', name: 'Overview', shortName: 'Overview', icon: LayoutDashboard, subtitle: 'Live analytics, system health, and quick actions.' },
      { id: 'clients', name: 'Clients & Access', shortName: 'Clients', icon: Users, subtitle: 'Manage client accounts, project assignments, and RBAC.' },
    ],
  },
  {
    label: 'Portfolio CMS',
    items: [
      { id: 'projects', name: 'Projects', shortName: 'Projects', icon: FolderKanban, count: props.projects.length, subtitle: 'Create, edit, feature, and manage client delivery for projects.' },
      { id: 'content', name: 'Articles & Reviews', shortName: 'Content', icon: FileText, subtitle: 'Publish engineering articles and verified testimonials.' },
      { id: 'skills', name: 'Skills & Tech', shortName: 'Skills', icon: Cpu, count: props.skills.length, subtitle: 'Organize your technical stack across categories.' },
      { id: 'experiences', name: 'Journey', shortName: 'Journey', icon: Briefcase, count: props.experiences.length, subtitle: 'Edit your career and education timeline.' },
    ],
  },
  {
    label: 'Communication',
    items: [
      { id: 'messages', name: 'Messages', shortName: 'Inbox', icon: Inbox, subtitle: 'Read project inquiries, update status, and reply via email.' },
    ],
  },
  {
    label: 'System',
    items: [
      { id: 'profile', name: 'Profile Settings', shortName: 'Profile', icon: Settings, subtitle: 'Customize hero copy, bio, photo, CV, social links, and metrics.' },
      { id: 'security', name: 'Security', shortName: 'Security', icon: Shield, subtitle: 'Update your administrator password securely.' },
    ],
  },
])

const allFlatTabs = computed(() => navGroups.value.flatMap((g) => g.items))
const activeTabMeta = computed(() => allFlatTabs.value.find((t) => t.id === activeTab.value) || allFlatTabs.value[0])

const firstAdminName = computed(() => {
  const full = user.value?.name || props.currentProfile?.developer_name || ''
  return full.trim().split(/\s+/)[0] || ''
})

const adminInitial = computed(() => (user.value?.name || props.currentProfile?.developer_name || 'A').charAt(0).toUpperCase())

const selectTab = (tabId) => {
  activeTab.value = tabId
}

const handleQuickCreate = (tabId) => {
  activeTab.value = tabId
  if (tabId === 'projects') {
    showProjectForm.value = false
    openProjectForm(null)
  } else if (tabId === 'skills') {
    showSkillForm.value = false
    openSkillForm(null)
  }
}

const clientAccounts = ref([])
const deliveryProjectId = ref(null)

// Messages State
const messages = ref([])
const unreadMessagesCount = ref(0)
const messageSearch = ref('')
const messageFilter = ref('all')
const messageFilters = [
  { id: 'all', label: 'All' },
  { id: 'unread', label: 'Unread' },
  { id: 'pending', label: 'Pending' },
  { id: 'in_progress', label: 'In Progress' },
  { id: 'completed', label: 'Completed' },
]

const filteredMessages = computed(() => {
  const q = messageSearch.value.trim().toLowerCase()
  return messages.value.filter((msg) => {
    if (messageFilter.value === 'unread' && msg.is_read) return false
    if (['pending', 'in_progress', 'completed'].includes(messageFilter.value) && (msg.status || 'pending') !== messageFilter.value) {
      return false
    }
    if (!q) return true
    return (
      msg.sender_name?.toLowerCase().includes(q) ||
      msg.sender_email?.toLowerCase().includes(q) ||
      msg.project_type?.toLowerCase().includes(q) ||
      msg.message?.toLowerCase().includes(q)
    )
  })
})

// Projects State
const projectSearch = ref('')
const projectCategoryFilter = ref('All')
const projectFilterCategories = computed(() => {
  const cats = new Set(['All'])
  props.projects.forEach((p) => {
    if (p.category) cats.add(p.category)
  })
  return Array.from(cats)
})

const filteredAdminProjects = computed(() => {
  const q = projectSearch.value.trim().toLowerCase()
  return props.projects.filter((p) => {
    if (projectCategoryFilter.value !== 'All' && p.category !== projectCategoryFilter.value) return false
    if (!q) return true
    return (
      p.title?.toLowerCase().includes(q) ||
      p.summary?.toLowerCase().includes(q) ||
      p.category?.toLowerCase().includes(q) ||
      p.skills?.some((s) => s.name?.toLowerCase().includes(q))
    )
  })
})

const showProjectForm = ref(false)
const isEditingProject = ref(false)
const editingProjectId = ref(null)
const projectSaving = ref(false)
const projectGeneralError = ref('')
const projectErrors = ref({})
const projectForm = reactive({
  title: '',
  category: 'Full-Stack',
  summary: '',
  description: '',
  problem_solved: '',
  database_architecture: '',
  thumbnail_url: '',
  live_demo_url: '',
  github_url: '',
  vercel_url: '',
  is_featured: false,
  sort_order: 0,
  skill_ids: [],
})

// Skills State
const skillSearch = ref('')
const skillCategoryFilter = ref('all')
const skillFilterCategories = [
  { id: 'all', label: 'All' },
  { id: 'backend', label: 'Backend' },
  { id: 'frontend', label: 'Frontend' },
  { id: 'database', label: 'Database' },
  { id: 'tools', label: 'Tools' },
]

const filteredAdminSkills = computed(() => {
  const q = skillSearch.value.trim().toLowerCase()
  return props.skills.filter((s) => {
    if (skillCategoryFilter.value !== 'all' && s.category?.toLowerCase() !== skillCategoryFilter.value) return false
    if (!q) return true
    return s.name?.toLowerCase().includes(q) || s.category?.toLowerCase().includes(q)
  })
})

const showSkillForm = ref(false)
const isEditingSkill = ref(false)
const editingSkillId = ref(null)
const skillSaving = ref(false)
const skillErrors = ref({})
const skillForm = reactive({
  name: '',
  category: 'backend',
  proficiency_percentage: 90,
  icon_class: '',
  sort_order: 0,
})

// Experiences State
const expTypeFilter = ref('all')
const expFilters = [
  { id: 'all', label: 'All Entries' },
  { id: 'career', label: 'Career' },
  { id: 'education', label: 'Education' },
]

const filteredAdminExperiences = computed(() => {
  if (expTypeFilter.value === 'all') return props.experiences
  return props.experiences.filter((e) => e.type === expTypeFilter.value)
})

const showExpForm = ref(false)
const isEditingExp = ref(false)
const editingExpId = ref(null)
const expSaving = ref(false)
const expErrors = ref({})
const expForm = reactive({
  period: '',
  role_title: '',
  institution: '',
  type: 'career',
  description: '',
  sort_order: 0,
})

// Profile State
const socialFields = [
  { key: 'github_url', label: 'GitHub URL', placeholder: 'https://github.com/username' },
  { key: 'linkedin_url', label: 'LinkedIn URL', placeholder: 'https://linkedin.com/in/username' },
  { key: 'telegram_url', label: 'Telegram URL', placeholder: 'https://t.me/username' },
  { key: 'twitter_url', label: 'X / Twitter URL', placeholder: 'https://x.com/username' },
]

const profileSaving = ref(false)
const profileSaveNotice = ref('')
const profileErrors = ref({})
const profileForm = reactive({ ...props.currentProfile })

// Password Security State
const passwordFieldsConfig = [
  { key: 'current_password', label: 'Current Password *' },
  { key: 'new_password', label: 'New Password *' },
  { key: 'new_password_confirmation', label: 'Confirm New Password *' },
]

const showPasswords = reactive({
  current_password: false,
  new_password: false,
  new_password_confirmation: false,
})

const passwordSaving = ref(false)
const securityNotice = ref('')
const securityGeneralError = ref('')
const passwordErrors = ref({})
const passwordForm = reactive({
  current_password: '',
  new_password: '',
  new_password_confirmation: '',
})
const passwordTouched = reactive({
  current_password: false,
  new_password: false,
  new_password_confirmation: false,
})

const passwordRules = computed(() => [
  { label: '8+ characters', ok: passwordForm.new_password.length >= 8 },
  { label: 'Different from current', ok: !!passwordForm.new_password && passwordForm.new_password !== passwordForm.current_password },
  { label: 'Matches confirmation', ok: !!passwordForm.new_password_confirmation && passwordForm.new_password_confirmation === passwordForm.new_password },
])

const passwordStrength = computed(() => {
  const pw = passwordForm.new_password || ''
  if (!pw) return { label: 'Empty', percent: 0, barClass: 'bg-slate-400', textClass: 'text-slate-400' }
  let score = 0
  if (pw.length >= 8) score++
  if (pw.length >= 12) score++
  if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) score++
  if (/\d/.test(pw)) score++
  if (/[^A-Za-z0-9]/.test(pw)) score++
  if (score <= 1) return { label: 'Weak', percent: 25, barClass: 'bg-rose-500', textClass: 'text-rose-500' }
  if (score === 2) return { label: 'Fair', percent: 50, barClass: 'bg-amber-500', textClass: 'text-amber-500' }
  if (score === 3 || score === 4) return { label: 'Good', percent: 75, barClass: 'bg-[#24C9CF]', textClass: 'text-[#0E9AA7] dark:text-[#24C9CF]' }
  return { label: 'Strong', percent: 100, barClass: 'bg-emerald-500', textClass: 'text-emerald-600 dark:text-[#36D6B0]' }
})

watch(() => props.currentProfile, (newVal) => {
  if (newVal) {
    Object.assign(profileForm, newVal)
  }
}, { deep: true, immediate: true })

watch(() => props.isOpen, (isOpen) => {
  if (isOpen && isAuthenticated.value && isAdmin.value) {
    fetchMessages()
    fetchClientsList()
  }
})

const handleKeydown = (e) => {
  if (e.key === 'Escape' && props.isOpen) {
    emit('close')
  }
}

onMounted(() => {
  window.addEventListener('keydown', handleKeydown)
  if (isAuthenticated.value && isAdmin.value) {
    fetchMessages()
    fetchClientsList()
  }
})

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown)
})

const fetchClientsList = async () => {
  try {
    const res = await api.getClients()
    clientAccounts.value = res.data?.data || []
  } catch {
    clientAccounts.value = []
  }
}

const handleLinkMessageClient = async (messageId, userId) => {
  try {
    await api.linkMessageToClient(messageId, userId ? Number(userId) : null)
    if (selectedMessage.value?.id === messageId) {
      selectedMessage.value.user_id = userId ? Number(userId) : null
    }
    toast.success('Inquiry client assignment updated.')
  } catch (err) {
    toast.error(err.response?.data?.message || 'Failed to link client.')
  }
}

const handleLogout = async () => {
  await logout()
  emit('signed-out')
  emit('close')
}

// Messages Handlers
const selectedMessage = ref(null)
const adminReplyText = ref('')
const sendingAdminReply = ref(false)
const updatingStatus = ref(false)
const notifyEmailClient = ref(true)

const fetchMessages = async () => {
  if (!isAuthenticated.value) return
  try {
    const res = await api.getMessages()
    messages.value = res.data.data || []
    unreadMessagesCount.value = res.data.unread_count || 0
  } catch (_) {}
}

const openMessageConversation = async (msg) => {
  try {
    const res = await api.getAdminMessage(msg.id)
    selectedMessage.value = res.data.data
    adminReplyText.value = ''
    if (!msg.is_read) {
      msg.is_read = true
      unreadMessagesCount.value = Math.max(0, unreadMessagesCount.value - 1)
    }
  } catch {
    toast.error('Could not load conversation.')
  }
}

const handleSendAdminReply = async () => {
  if (!selectedMessage.value || !adminReplyText.value.trim()) return
  sendingAdminReply.value = true
  try {
    const res = await api.replyAdminMessage(selectedMessage.value.id, {
      message: adminReplyText.value.trim(),
      notify_email: notifyEmailClient.value,
    })
    if (!selectedMessage.value.conversations) selectedMessage.value.conversations = []
    selectedMessage.value.conversations.push(res.data.data.conversation)
    adminReplyText.value = ''
    toast.success(res.data.message || 'Reply sent to client.')
    fetchMessages()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not send reply.')
  } finally {
    sendingAdminReply.value = false
  }
}

const handleChangeStatus = async (newStatus) => {
  if (!selectedMessage.value || !newStatus) return
  updatingStatus.value = true
  try {
    const res = await api.updateAdminMessageStatus(selectedMessage.value.id, {
      status: newStatus,
    })
    selectedMessage.value = res.data.data
    toast.success(res.data.message || 'Status updated.')
    fetchMessages()
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not update status.')
  } finally {
    updatingStatus.value = false
  }
}

const getStatusLabel = (status) => {
  const map = {
    pending: 'Pending',
    in_progress: 'In Progress',
    needs_revision: 'Revision',
    completed: 'Completed',
    cancelled: 'Cancelled',
  }
  return map[status] || status || 'Pending'
}

const getStatusClasses = (status) => {
  switch (status) {
    case 'in_progress':
      return 'bg-cyan-500/10 border-cyan-500/35 text-cyan-700 dark:text-cyan-300'
    case 'completed':
      return 'bg-emerald-500/10 border-emerald-500/35 text-emerald-700 dark:text-emerald-300'
    case 'needs_revision':
      return 'bg-purple-500/10 border-purple-500/35 text-purple-700 dark:text-purple-300'
    case 'cancelled':
      return 'bg-rose-500/10 border-rose-500/35 text-rose-700 dark:text-rose-300'
    default:
      return 'bg-amber-500/10 border-amber-500/35 text-amber-700 dark:text-amber-300'
  }
}

const deleteMsg = async (id) => {
  if (!confirm('Delete this inquiry permanently?')) return
  try {
    await api.deleteMessage(id)
    if (selectedMessage.value?.id === id) {
      selectedMessage.value = null
    }
    toast.success('Inquiry deleted.')
    await fetchMessages()
  } catch {
    toast.error('Failed to delete inquiry.')
  }
}

// Projects Handlers
const openProjectForm = (proj = null) => {
  projectGeneralError.value = ''
  projectErrors.value = {}

  if (proj) {
    isEditingProject.value = true
    editingProjectId.value = proj.id
    projectForm.title = proj.title || ''
    projectForm.category = proj.category || 'Full-Stack'
    projectForm.summary = proj.summary || ''
    projectForm.description = proj.description || ''
    projectForm.problem_solved = proj.problem_solved || ''
    projectForm.database_architecture = proj.database_architecture || ''
    projectForm.thumbnail_url = proj.thumbnail_url || ''
    projectForm.live_demo_url = proj.live_demo_url || ''
    projectForm.github_url = proj.github_url || ''
    projectForm.vercel_url = proj.vercel_url || ''
    projectForm.is_featured = !!proj.is_featured
    projectForm.sort_order = proj.sort_order || 0
    projectForm.skill_ids = proj.skills ? proj.skills.map((s) => s.id) : []
    showProjectForm.value = true
  } else {
    const wasEditing = isEditingProject.value
    isEditingProject.value = false
    editingProjectId.value = null
    projectForm.title = ''
    projectForm.category = 'Full-Stack'
    projectForm.summary = ''
    projectForm.description = ''
    projectForm.problem_solved = ''
    projectForm.database_architecture = ''
    projectForm.thumbnail_url = ''
    projectForm.live_demo_url = ''
    projectForm.github_url = ''
    projectForm.vercel_url = ''
    projectForm.is_featured = false
    projectForm.sort_order = 0
    projectForm.skill_ids = []
    showProjectForm.value = wasEditing ? true : !showProjectForm.value
  }
}

const handleSaveProject = async () => {
  projectSaving.value = true
  projectGeneralError.value = ''
  projectErrors.value = {}

  try {
    if (isEditingProject.value) {
      await api.updateProject(editingProjectId.value, projectForm)
      toast.success('Project updated.')
    } else {
      await api.createProject(projectForm)
      toast.success('Project created.')
    }
    showProjectForm.value = false
    emit('refresh-data')
  } catch (err) {
    if (err.response?.status === 422) {
      projectErrors.value = err.response.data.errors || {}
      projectGeneralError.value = 'Please fix the highlighted validation errors.'
    } else {
      projectGeneralError.value = err.response?.data?.message || err.message
    }
  } finally {
    projectSaving.value = false
  }
}

const deleteProj = async (id) => {
  if (!confirm('Delete this project?')) return
  try {
    await api.deleteProject(id)
    if (deliveryProjectId.value === id) deliveryProjectId.value = null
    toast.success('Project deleted.')
    emit('refresh-data')
  } catch (err) {
    toast.error(err.response?.data?.message || err.message)
  }
}

// Skills Handlers
const openSkillForm = (skill = null) => {
  skillErrors.value = {}
  if (skill) {
    isEditingSkill.value = true
    editingSkillId.value = skill.id
    skillForm.name = skill.name
    skillForm.category = skill.category
    skillForm.proficiency_percentage = skill.proficiency_percentage
    skillForm.icon_class = skill.icon_class || ''
    skillForm.sort_order = skill.sort_order || 0
    showSkillForm.value = true
  } else {
    const wasEditing = isEditingSkill.value
    isEditingSkill.value = false
    editingSkillId.value = null
    skillForm.name = ''
    skillForm.category = 'backend'
    skillForm.proficiency_percentage = 90
    skillForm.icon_class = ''
    skillForm.sort_order = 0
    showSkillForm.value = wasEditing ? true : !showSkillForm.value
  }
}

const handleSaveSkill = async () => {
  skillSaving.value = true
  skillErrors.value = {}

  try {
    if (isEditingSkill.value) {
      await api.updateSkill(editingSkillId.value, skillForm)
      toast.success('Skill updated.')
    } else {
      await api.createSkill(skillForm)
      toast.success('Skill added.')
    }
    showSkillForm.value = false
    emit('refresh-data')
  } catch (err) {
    if (err.response?.status === 422) {
      skillErrors.value = err.response.data.errors || {}
    } else {
      toast.error(err.response?.data?.message || err.message)
    }
  } finally {
    skillSaving.value = false
  }
}

const deleteSkill = async (id) => {
  if (!confirm('Delete this skill?')) return
  try {
    await api.deleteSkill(id)
    toast.success('Skill deleted.')
    emit('refresh-data')
  } catch (err) {
    toast.error(err.response?.data?.message || err.message)
  }
}

// Experiences Handlers
const openExpForm = (exp = null) => {
  expErrors.value = {}
  if (exp) {
    isEditingExp.value = true
    editingExpId.value = exp.id
    expForm.period = exp.period
    expForm.role_title = exp.role_title
    expForm.institution = exp.institution
    expForm.type = exp.type
    expForm.description = exp.description || ''
    expForm.sort_order = exp.sort_order || 0
    showExpForm.value = true
  } else {
    const wasEditing = isEditingExp.value
    isEditingExp.value = false
    editingExpId.value = null
    expForm.period = ''
    expForm.role_title = ''
    expForm.institution = ''
    expForm.type = 'career'
    expForm.description = ''
    expForm.sort_order = 0
    showExpForm.value = wasEditing ? true : !showExpForm.value
  }
}

const handleSaveExp = async () => {
  expSaving.value = true
  expErrors.value = {}

  try {
    if (isEditingExp.value) {
      await api.updateExperience(editingExpId.value, expForm)
      toast.success('Entry updated.')
    } else {
      await api.createExperience(expForm)
      toast.success('Entry added.')
    }
    showExpForm.value = false
    emit('refresh-data')
  } catch (err) {
    if (err.response?.status === 422) {
      expErrors.value = err.response.data.errors || {}
    } else {
      toast.error(err.response?.data?.message || err.message)
    }
  } finally {
    expSaving.value = false
  }
}

const deleteExp = async (id) => {
  if (!confirm('Delete this timeline entry?')) return
  try {
    await api.deleteExperience(id)
    toast.success('Entry deleted.')
    emit('refresh-data')
  } catch (err) {
    toast.error(err.response?.data?.message || err.message)
  }
}

// Profile Handlers
const SOCIAL_URL_FIELDS = ['github_url', 'linkedin_url', 'telegram_url', 'twitter_url']
const normalizeLinkPreview = (raw) => safeExternalUrl(raw)

const handleSaveProfile = async () => {
  profileSaveNotice.value = ''
  profileErrors.value = {}

  const localErrors = {}
  for (const field of SOCIAL_URL_FIELDS) {
    const res = normalizeSocialUrl(profileForm[field])
    if (!res.ok) {
      localErrors[field] = [res.error]
    } else {
      profileForm[field] = res.value
    }
  }

  if (Object.keys(localErrors).length > 0) {
    profileErrors.value = localErrors
    toast.error('Please fix the highlighted social link URLs.')
    return
  }

  profileSaving.value = true
  try {
    const res = await api.updateProfile(profileForm)
    profileSaveNotice.value = 'Profile settings saved successfully.'
    toast.success('Profile updated.')
    emit('refresh-data', res.data?.data)
  } catch (err) {
    if (err.response?.status === 422) {
      profileErrors.value = err.response.data.errors || {}
    }
    toast.error(err.response?.data?.message || err.message)
  } finally {
    profileSaving.value = false
  }
}

// Security Handlers
const validatePasswordChangeField = (field) => {
  const newErr = { ...passwordErrors.value }

  if (field === 'current_password') {
    if (!passwordForm.current_password) {
      newErr.current_password = ['Current password is required.']
    } else {
      delete newErr.current_password
    }
  }

  if (field === 'new_password') {
    if (!passwordForm.new_password) {
      newErr.new_password = ['New password is required.']
    } else if (passwordForm.new_password.length < 8) {
      newErr.new_password = ['New password must be at least 8 characters.']
    } else if (passwordForm.current_password && passwordForm.new_password === passwordForm.current_password) {
      newErr.new_password = ['New password must be different from current password.']
    } else {
      delete newErr.new_password
    }
  }

  if (field === 'new_password_confirmation' || (field === 'new_password' && passwordTouched.new_password_confirmation)) {
    if (!passwordForm.new_password_confirmation) {
      newErr.new_password_confirmation = ['Please confirm your new password.']
    } else if (passwordForm.new_password_confirmation !== passwordForm.new_password) {
      newErr.new_password_confirmation = ['Passwords do not match.']
    } else {
      delete newErr.new_password_confirmation
    }
  }

  passwordErrors.value = newErr
  return !passwordErrors.value[field]
}

const handlePasswordInput = (field) => {
  if (passwordTouched[field] || passwordErrors.value[field]) {
    validatePasswordChangeField(field)
  }
}

const handlePasswordBlur = (field) => {
  passwordTouched[field] = true
  validatePasswordChangeField(field)
}

const getPasswordInputClass = (field) => {
  if (passwordTouched[field] && passwordErrors.value[field]) return '!border-rose-500'
  if (passwordTouched[field] && !passwordErrors.value[field] && passwordForm[field]) return '!border-emerald-500/70'
  return ''
}

const handleChangePassword = async () => {
  passwordTouched.current_password = true
  passwordTouched.new_password = true
  passwordTouched.new_password_confirmation = true
  securityNotice.value = ''
  securityGeneralError.value = ''

  const v1 = validatePasswordChangeField('current_password')
  const v2 = validatePasswordChangeField('new_password')
  const v3 = validatePasswordChangeField('new_password_confirmation')

  if (!v1 || !v2 || !v3) {
    securityGeneralError.value = 'Please fix the highlighted validation errors.'
    return
  }

  passwordSaving.value = true
  passwordErrors.value = {}

  try {
    const res = await api.changePassword(passwordForm)
    securityNotice.value = res.data.message || 'Password updated successfully.'
    passwordForm.current_password = ''
    passwordForm.new_password = ''
    passwordForm.new_password_confirmation = ''
    passwordTouched.current_password = false
    passwordTouched.new_password = false
    passwordTouched.new_password_confirmation = false
  } catch (err) {
    if (err.response?.status === 422) {
      passwordErrors.value = err.response.data.errors || {}
    } else {
      securityGeneralError.value = err.response?.data?.message || 'Could not update password. Please try again.'
    }
  } finally {
    passwordSaving.value = false
  }
}

// Upload Handlers
const uploadingThumbnail = ref(false)
const uploadingAvatar = ref(false)
const uploadingCv = ref(false)

const handleUploadProjectThumbnail = async (event) => {
  const file = event.target.files?.[0]
  if (!file) return
  uploadingThumbnail.value = true
  try {
    const res = await api.uploadFile(file, 'thumbnails')
    projectForm.thumbnail_url = res.data.data.url
    toast.success('Project image uploaded.')
  } catch (err) {
    toast.error(err.response?.data?.message || err.message)
  } finally {
    uploadingThumbnail.value = false
    event.target.value = ''
  }
}

const handleUploadAvatar = async (event) => {
  const file = event.target.files?.[0]
  if (!file) return
  uploadingAvatar.value = true
  try {
    const res = await api.uploadFile(file, 'avatars')
    profileForm.avatar_url = res.data.data.url
    toast.success('Avatar uploaded.')
  } catch (err) {
    toast.error(err.response?.data?.message || err.message)
  } finally {
    uploadingAvatar.value = false
    event.target.value = ''
  }
}

const isCustomCvUploaded = computed(() => {
  return profileForm.cv_url && profileForm.cv_url !== '/api/v1/download-cv' && (profileForm.cv_url.includes('/storage/') || /^https?:\/\//i.test(profileForm.cv_url))
})

const handleUploadCv = async (event) => {
  const file = event.target.files?.[0]
  if (!file) return
  uploadingCv.value = true
  try {
    const res = await api.uploadFile(file, 'cv')
    profileForm.cv_url = res.data.data.url
    await api.updateProfile(profileForm)
    toast.success('CV PDF uploaded and saved.')
    emit('refresh-data')
  } catch (err) {
    toast.error(err.response?.data?.message || err.message)
  } finally {
    uploadingCv.value = false
    event.target.value = ''
  }
}
</script>
