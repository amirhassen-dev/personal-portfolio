import { ref, computed } from 'vue'

const currentLang = ref(localStorage.getItem('portfolio_lang') || 'en')

const translations = {
  en: {
    // Navigation
    nav_home: 'Home',
    nav_projects: 'Projects',
    nav_skills: 'Skills',
    nav_articles: 'Articles',
    nav_testimonials: 'Testimonials',
    nav_about: 'About',
    nav_contact: 'Contact',
    nav_login: 'Login',
    nav_account_access: 'Login / Account Access',
    nav_dashboard: 'Dashboard',
    nav_logout: 'Sign Out',
    nav_admin: 'Admin',
    nav_hire_me: 'Get in Touch',

    // Hero
    hero_status: '1+ Year of Hands-On Software Engineering Experience',
    hero_tagline: 'Full-Stack Software Engineer | 4th-Year Software Engineering Student',
    hero_title: 'Building Scalable Web, Mobile & AI Systems',
    hero_subtitle: 'Building scalable web applications, mobile platforms, and AI-powered systems with Laravel, Vue, React, FastAPI, and Flutter.',
    hero_cta_projects: 'View My Projects',
    hero_cta_contact: 'Get in Touch',
    hero_cta_cv: 'Download CV',

    // Stats
    stat_projects: 'Full-Stack & ML Projects',
    stat_uptime: 'Engineering Focus',
    stat_years: 'Hands-On Experience',
    stat_satisfaction: 'Bilingual UI/UX',

    // Projects
    projects_badge: 'SELECTED WORK',
    projects_title: 'Featured Projects',
    projects_subtitle: 'Full-stack web, mobile, and ML systems designed from requirements specs through deployment.',
    projects_search_placeholder: 'Search projects by name, category, or stack...',
    projects_showing: 'Showing',
    projects_of: 'of',
    projects_count_label: 'projects',
    projects_filter_active: 'Filter Active',
    projects_empty_title: 'No Matching Projects Found',
    projects_empty_desc: 'No projects matched your criteria. Try adjusting your query or category filter.',
    projects_empty_reset: 'Reset Filters',
    projects_view_case_study: 'Case Study',
    projects_live_demo: 'Live Demo',
    projects_github: 'GitHub',
    projects_vercel: 'Vercel',

    // Tech Stack
    skills_badge: 'TECHNICAL SKILLS',
    skills_title: 'Technical Skills & Stack',
    skills_subtitle: 'Production technologies and workflows across backend APIs, frontend & mobile apps, databases, AI/ML, and deployment.',
    skills_all: 'All',
    skills_backend: 'Backend & APIs',
    skills_frontend: 'Frontend & Mobile',
    skills_database: 'Databases & AI/ML',
    skills_tools: 'DevOps & Workflow',

    // Articles
    articles_badge: 'INSIGHTS & ARCHITECTURE',
    articles_title: 'Engineering Articles',
    articles_subtitle: 'Practical notes on Laravel REST APIs, offline-first Flutter caching, and serving scikit-learn models.',
    articles_read_time: 'min read',
    articles_read_more: 'Read Article',

    // Testimonials
    testimonials_badge: 'TESTIMONIALS',
    testimonials_title: 'What Collaborators & Advisors Say',
    testimonials_subtitle: 'Feedback from project teammates, peer reviewers, and advisors.',

    // About
    about_badge: 'ABOUT & JOURNEY',
    about_title: 'About Me',
    about_lead: '4th-year Software Engineering student at Wollo University building clean, production-ready full-stack software.',
    about_story_btn: 'Full Profile & Journey',
    about_experience: 'Experience & Education',

    // Contact
    contact_badge: 'GET IN TOUCH',
    contact_title: "Let's Work Together",
    contact_subtitle: 'Open to remote and on-site software engineering internships, freelance builds, and technical collaborations.',
    contact_name_label: 'Your Name',
    contact_email_label: 'Email Address',
    contact_type_label: 'Project Type',
    contact_message_label: 'Message',
    contact_send_btn: 'Send Message',
    contact_sending_btn: 'Sending Message...',

    // Footer
    footer_tagline: 'Full-Stack Software Engineer building with Laravel, Vue, React, FastAPI, and Flutter.',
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
    nav_hire_me: 'ያግኙኝ',

    // Hero
    hero_status: '1+ ዓመት የተግባር ሶፍትዌር ኢንጂነሪንግ ልምድ',
    hero_tagline: 'ፉል-ስታክ ሶፍትዌር ኢንጂነር | የ4ኛ ዓመት ሶፍትዌር ኢንጂነሪንግ ተማሪ',
    hero_title: 'ዘመናዊ የድረ-ገጽ፣ ሞባይል እና AI ሲስተሞች ግንባታ',
    hero_subtitle: 'በ Laravel፣ Vue፣ React፣ FastAPI እና Flutter ሊሰፉ የሚችሉ የድረ-ገጽ መተግበሪያዎችን፣ የሞባይል ፕላትፎርሞችን እና AI ሲስተሞችን እገነባለሁ።',
    hero_cta_projects: 'ፕሮጀክቶችን ይመልከቱ',
    hero_cta_contact: 'ያግኙኝ',
    hero_cta_cv: 'ሲቪ (CV) ያውርዱ',

    // Stats
    stat_projects: 'ሙሉ ፕሮጀክቶች',
    stat_uptime: 'የኢንጂነሪንግ ትኩረት',
    stat_years: 'የተግባር ልምድ',
    stat_satisfaction: 'ባለ ሁለት ቋንቋ UI/UX',

    // Projects
    projects_badge: 'የተሰሩ ስራዎች',
    projects_title: 'ተለይተው የቀረቡ ፕሮጀክቶች',
    projects_subtitle: 'ከመስፈርት ትንተና እስከ ክላውድ ጭነት የተሰሩ የድረ-ገጽ፣ ሞባይል እና ML ሲስተሞች።',
    projects_search_placeholder: 'ፕሮጀክቶችን በስም፣ በምድብ ወይም በቴክኖሎጂ ይፈልጉ...',
    projects_showing: 'የሚታዩት',
    projects_of: 'ከ',
    projects_count_label: 'ፕሮጀክቶች ውስጥ',
    projects_filter_active: 'ማጣሪያ ነቅቷል',
    projects_empty_title: 'ተዛማጅ ፕሮጀክት አልተገኘም',
    projects_empty_desc: 'ለፈለጉት ቃል ወይም ምድብ ምንም ውጤት አልተገኘም። እባክዎ ቃልዎን አስተካክለው ይሞክሩ።',
    projects_empty_reset: 'ማጣሪያዎችን አጽዳ',
    projects_view_case_study: 'ዝርዝር ይመልከቱ',
    projects_live_demo: 'የቀጥታ ማሳያ',
    projects_github: 'GitHub',
    projects_vercel: 'Vercel',

    // Tech Stack
    skills_badge: 'የቴክኒክ ክህሎቶች',
    skills_title: 'የቴክኖሎጂ ክህሎቶች እና ስታክ',
    skills_subtitle: 'በጀርባ ኤፒአይ፣ ፍሮንት-ኤንድ እና ሞባይል፣ ዳታቤዝ፣ AI/ML እና DevOps ላይ የምጠቀምባቸው ቴክኖሎጂዎች።',
    skills_all: 'ሁሉም',
    skills_backend: 'Backend & APIs',
    skills_frontend: 'Frontend & Mobile',
    skills_database: 'Databases & AI/ML',
    skills_tools: 'DevOps & Workflow',

    // Articles
    articles_badge: 'የቴክኖሎጂ ጽሑፎች',
    articles_title: 'ኢንጂነሪንግ ጽሑፎች',
    articles_subtitle: 'ስለ Laravel REST APIs፣ Flutter SQLite ካሺንግ እና scikit-learn ሞዴሎች የተጻፉ ማስታወሻዎች።',
    articles_read_time: 'ደቂቃ ንባብ',
    articles_read_more: 'ጽሑፉን አንብብ',

    // Testimonials
    testimonials_badge: 'ምስክርነቶች',
    testimonials_title: 'የተባባሪዎች እና አማካሪዎች አስተያየት',
    testimonials_subtitle: 'ከፕሮጀክት ቡድን አባላት፣ ገምጋሚዎች እና አማካሪዎች የተሰጡ ግብረ-መልሶች።',

    // About
    about_badge: 'ስለ እኔ እና ጉዞዬ',
    about_title: 'ስለ እኔ',
    about_lead: 'በወሎ ዩኒቨርሲቲ የ4ኛ ዓመት የሶፍትዌር ኢንጂነሪንግ ተማሪ እና ፉል-ስታክ ገንቢ።',
    about_story_btn: 'ሙሉ ፕሮፋይል እና ጉዞ',
    about_experience: 'የሥራ ልምድ እና ትምህርት',

    // Contact
    contact_badge: 'ያግኙኝ',
    contact_title: 'አብረን እንስራ',
    contact_subtitle: 'ለርቀት (Remote) እና በአካል ኢንተርንሺፕ፣ ፍሪላንስ ስራዎች እና የቴክኒክ ትብብር ዝግጁ ነኝ።',
    contact_name_label: 'ሙሉ ስምዎ',
    contact_email_label: 'የኢሜይል አድራሻ',
    contact_type_label: 'የፕሮጀክት ዓይነት',
    contact_message_label: 'መልዕክትዎ',
    contact_send_btn: 'መልዕክት ላክ',
    contact_sending_btn: 'መልዕክት በመላክ ላይ...',

    // Footer
    footer_tagline: 'በ Laravel፣ Vue፣ React፣ FastAPI እና Flutter የተገነባ ፖርትፎሊዮ።',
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
