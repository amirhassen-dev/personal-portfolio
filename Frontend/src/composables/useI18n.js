import { ref, computed } from 'vue'

const currentLang = ref(localStorage.getItem('portfolio_lang') || 'en')

const translations = {
  en: {
    // Navigation
    nav_home: 'Home',
    nav_projects: 'Projects',
    nav_skills: 'Stack',
    nav_articles: 'Articles',
    nav_testimonials: 'Testimonials',
    nav_about: 'About',
    nav_contact: 'Contact',
    nav_login: 'Login',
    nav_account_access: 'Login / Account Access',
    nav_dashboard: 'Dashboard',
    nav_logout: 'Sign Out',
    nav_admin: 'Admin',
    nav_hire_me: 'Hire Me',

    // Hero
    hero_status: 'Available for freelance & full-time',
    hero_tagline: 'FULL-STACK DEVELOPER',
    hero_title: 'Building Digital Experiences That Matter',
    hero_subtitle: "I'm a passionate full-stack developer who builds robust backend architectures and modern user interfaces using Laravel, Vue.js, and MySQL. I turn ideas into reliable, scalable digital experiences.",
    hero_cta_projects: 'View My Projects',
    hero_cta_contact: 'Get in Touch',
    hero_cta_cv: 'Download Resume',

    // Stats
    stat_projects: 'Projects Completed',
    stat_uptime: 'Uptime Architected',
    stat_years: 'Years Experience',
    stat_satisfaction: 'Client Satisfaction',

    // Projects
    projects_badge: 'SELECTED WORK',
    projects_title: 'Featured Projects',
    projects_subtitle: 'Selected work demonstrating scalable architecture, clean interfaces, and real-world problem solving.',
    projects_search_placeholder: 'Search projects by name, category, or stack...',
    projects_showing: 'Showing',
    projects_of: 'of',
    projects_count_label: 'projects',
    projects_filter_active: 'Filter Active',
    projects_empty_title: 'No Matching Projects Found',
    projects_empty_desc: 'No projects matched your criteria. Try adjusting your query or category filter.',
    projects_empty_reset: 'Reset Filters',
    projects_view_case_study: 'View Case Study',
    projects_live_demo: 'Live Demo',
    projects_github: 'Source Code',

    // Tech Stack
    skills_badge: 'CAPABILITIES',
    skills_title: 'Tech Stack & Expertise',
    skills_subtitle: 'Modern languages, frameworks, and database architectures utilized in production.',
    skills_all: 'All',
    skills_backend: 'Backend',
    skills_frontend: 'Frontend',
    skills_database: 'Database',
    skills_tools: 'DevOps & Tools',

    // Articles
    articles_badge: 'INSIGHTS & ARCHITECTURE',
    articles_title: 'Engineering Articles',
    articles_subtitle: 'Technical deep-dives into backend resilience, database optimization, and modern frontend design.',
    articles_read_time: 'min read',
    articles_read_more: 'Read Deep Dive',

    // Testimonials
    testimonials_badge: 'ENDORSEMENTS',
    testimonials_title: 'Client & Peer Testimonials',
    testimonials_subtitle: 'Feedback from CTOs, product leaders, and engineering colleagues on delivered solutions.',

    // About
    about_badge: 'ABOUT ME',
    about_title: 'Engineering With Precision',
    about_lead: 'My passion for bridging robust back-end systems with pixel-perfect interfaces.',
    about_story_btn: 'Read Full Journey',
    about_experience: 'Career & Education Journey',

    // Contact
    contact_badge: 'GET IN TOUCH',
    contact_title: "Let's Build Something Great",
    contact_subtitle: "Have a project in mind or looking to hire? Drop me a message and let's discuss how we can bring your ideas to life.",
    contact_name_label: 'Your Name',
    contact_email_label: 'Email Address',
    contact_type_label: 'Project Type',
    contact_message_label: 'Message',
    contact_send_btn: 'Send Message',
    contact_sending_btn: 'Sending Message...',

    // Footer
    footer_tagline: 'High-performance engineering with Laravel, Vue 3, and MySQL.',
    footer_rights: 'All rights reserved.',
  },
  am: {
    // Navigation
    nav_home: 'መነሻ',
    nav_projects: 'ፕሮጀክቶች',
    nav_skills: 'ክህሎቶች',
    nav_articles: 'ጽሑፎች',
    nav_testimonials: 'ምስክርነቶች',
    nav_about: 'ስለ እኔ',
    nav_contact: 'ያግኙኝ',
    nav_login: 'ግባ',
    nav_account_access: 'መግቢያ / የመለያ መዳረሻ',
    nav_dashboard: 'ዳሽቦርድ',
    nav_logout: 'ውጣ',
    nav_admin: 'አስተዳዳሪ',
    nav_hire_me: 'አብረን እንስራ',

    // Hero
    hero_status: 'ለኮንትራት እና ለሙሉ ጊዜ ስራ ዝግጁ',
    hero_tagline: 'ፉል-ስታክ ሶፍትዌር ኢንጂነር // ስፔሻሊስት',
    hero_title: 'አስተማማኝ እና ፈጣን የዲጂታል ሲስተሞች ግንባታ',
    hero_subtitle: 'ጠንካራ የ Laravel የጀርባ አሰራር፣ ፈጣን የ MySQL ዳታቤዝ አደረጃጀት እና ዘመናዊ የ Vue 3 የተጠቃሚ ገጽታዎችን በጥራት አቀናጅቼ እገነባለሁ።',
    hero_cta_projects: 'ፕሮጀክቶችን ይመልከቱ',
    hero_cta_contact: 'መልዕክት ይላኩ',
    hero_cta_cv: 'ሲቪ (CV) ያውርዱ',

    // Stats
    stat_projects: 'የተጠናቀቁ ፕሮጀክቶች',
    stat_uptime: 'የሲስተም አስተማማኝነት',
    stat_years: 'የዓመታት የሥራ ልምድ',
    stat_satisfaction: 'የደንበኞች እርካታ',

    // Projects
    projects_badge: 'የተሰሩ ስራዎች',
    projects_title: 'ተለይተው የቀረቡ ፕሮጀክቶች',
    projects_subtitle: 'ለፕሮዳክሽን ደረጃ የተዘጋጁ የክላውድ ሲስተሞች፣ ኤፒአይዎች እና ዘመናዊ የድረ-ገጽ መተግበሪያዎች።',
    projects_search_placeholder: 'ፕሮጀክቶችን በስም፣ በቴክኖሎጂ ወይም በቁልፍ ቃላት ይፈልጉ (ለምሳሌ Laravel, Redis, API)...',
    projects_showing: 'የሚታዩት',
    projects_of: 'ከ',
    projects_count_label: 'ፕሮጀክቶች ውስጥ',
    projects_filter_active: 'ማጣሪያ ነቅቷል',
    projects_empty_title: 'ተዛማጅ ፕሮጀክት አልተገኘም',
    projects_empty_desc: 'ለፈለጉት ቃል ወይም ምድብ ምንም ውጤት አልተገኘም። እባክዎ ቃልዎን አስተካክለው ይሞክሩ።',
    projects_empty_reset: 'ማጣሪያዎችን አጽዳ',
    projects_view_case_study: 'ዝርዝር ጥናት ይመልከቱ',
    projects_live_demo: 'የቀጥታ ማሳያ',
    projects_github: 'የኮድ ምንጭ (GitHub)',

    // Tech Stack
    skills_badge: 'የሙያ ብቃት',
    skills_title: 'የቴክኖሎጂ ክህሎቶች እና ልምድ',
    skills_subtitle: 'በፕሮዳክሽን ሲስተሞች ላይ የምጠቀምባቸው ዘመናዊ ቋንቋዎች፣ ፍሬምወርኮች እና ዳታቤዞች።',
    skills_all: 'ሁሉም',
    skills_backend: 'የጀርባ (Backend)',
    skills_frontend: 'የፊት (Frontend)',
    skills_database: 'ዳታቤዝ (Database)',
    skills_tools: 'ዴቭኦፕስ እና መሳሪያዎች',

    // Articles
    articles_badge: 'የቴክኖሎጂ ጽሑፎች',
    articles_title: 'ኢንጂነሪንግ ጦማር እና ልምዶች',
    articles_subtitle: 'ስለ ሲስተም አርክቴክቸር፣ ዳታቤዝ ማሻሻያ እና ዘመናዊ ፍሮንት-ኤንድ የተጻፉ ጥልቅ ትንታኔዎች።',
    articles_read_time: 'ደቂቃ ንባብ',
    articles_read_more: 'ሙሉውን ጽሑፍ አንብብ',

    // Testimonials
    testimonials_badge: 'የደንበኞች ምስክርነት',
    testimonials_title: 'የደንበኞች እና የስራ ባልደረቦች አስተያየት',
    testimonials_subtitle: 'ከቴክኒክ መሪዎች እና ደንበኞች ጋር በነበረኝ የስራ ቆይታ የተሰጡ እውነተኛ ግብረ-መልሶች።',

    // About
    about_badge: 'ስለ እኔ',
    about_title: 'በጥራት እና በጽናት የተገነባ የሙያ ጉዞ',
    about_lead: 'አስተማማኝ የጀርባ አሰራርን ከውብ የተጠቃሚ ተሞክሮ ጋር ማጣመር የዕለት ተዕለት ፍላጎቴ ነው።',
    about_story_btn: 'ሙሉ የሙያ ጉዞዬን ይመልከቱ',
    about_experience: 'የትምህርት እና የሥራ ታሪክ',

    // Contact
    contact_badge: 'ያግኙኝ',
    contact_title: 'አዲስ ፕሮጀክት አብረን እንገንባ',
    contact_subtitle: 'ጥያቄ፣ አዲስ የሥራ ዕድል ወይም የፕሮጀክት ሀሳብ ካለዎት መልዕክትዎን ይላኩ፤ በ24 ሰዓት ውስጥ ምላሽ ያገኛሉ።',
    contact_name_label: 'ሙሉ ስምዎ',
    contact_email_label: 'የኢሜይል አድራሻ',
    contact_type_label: 'የፕሮጀክት ዓይነት',
    contact_message_label: 'መልዕክትዎ',
    contact_send_btn: 'መልዕክት ላክ',
    contact_sending_btn: 'መልዕክት በመላክ ላይ...',

    // Footer
    footer_tagline: 'በ Laravel፣ Vue 3 እና MySQL የተገነባ ከፍተኛ አፈጻጸም ያለው ፖርትፎሊዮ።',
    footer_rights: 'መብቱ በህግ የተጠበቀ ነው።',
  },
}

export function useI18n() {
  const lang = computed(() => currentLang.value)
  const isAmharic = computed(() => currentLang.value === 'am')

  const setLanguage = (newLang) => {
    if (translations[newLang]) {
      currentLang.value = newLang
      localStorage.setItem('portfolio_lang', newLang)
      document.documentElement.lang = newLang
    }
  }

  const toggleLanguage = () => {
    setLanguage(currentLang.value === 'en' ? 'am' : 'en')
  }

  const t = (key, fallback = '') => {
    const dict = translations[currentLang.value] || translations.en
    return dict[key] || translations.en[key] || fallback || key
  }

  return {
    lang,
    isAmharic,
    setLanguage,
    toggleLanguage,
    t,
  }
}
