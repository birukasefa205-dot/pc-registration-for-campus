const translations = {
  en: {
    logo: '💻 PC Registration',
    nav_home: 'Home',
    nav_about: 'About',
    nav_services: 'Services',
    nav_contact: 'Contact',
    welcome: 'Welcome to PC Registration',
    hero_text: 'Your digital safeguard for campus technology. Our platform helps secure your investment by registering your device\'s details, allowing security and administration to verify ownership instantly, deter theft, and issue official identification for complete peace of mind. Register today to keep your PC safe.',
    get_started: 'Get Started',
    about_heading: 'About PC Registration',
    about_text: 'PC Registration is a simple platform for students and staff to register their devices with campus administration. We store device details securely and provide official verification tools to help recover lost or stolen equipment.',
    about_item1: '✅ Quick device registration',
    about_item2: '✅ Secure ownership verification',
    about_item3: '✅ Theft deterrence and recovery support',
    services_heading: 'Our Services',
    service_item1: '📋 Device Registration: Easily register your PC with our secure platform.',
    service_item2: '🔍 Ownership Verification: Campus security can quickly verify ownership of registered devices.',
    service_item3: '🆔 Record Management: Admin can view, search, and manage all registered devices.',
    service_item4: '🔒 Theft Deterrence: Registered devices are less likely to be stolen and easier to recover.',
    dashboards_heading: 'Dashboards',
    admin_dashboard: 'Admin Dashboard',
    admin_text: 'Access administrative tools to manage registrations, users, and records.',
    open_admin: 'Open Admin',
    security_dashboard: 'Security Dashboard',
    security_text: 'Quick lookup and verification tools for campus security staff.',
    open_security: 'Open Security',
    contact_heading: 'Contact Us',
    contact_text: 'If you have any questions or need assistance, please feel free to contact us:',
    contact_email: '📧 Email: info@pcregistration.com',
    contact_phone: '📞 Phone: (123) 456-7890',
    footer_title: 'PC Registration',
    footer_text: 'Your trusted partner in campus device security.',
    footer_copy: '© 2026 PC Registration. All Rights Reserved.'
  },
  am: {
    logo: '💻 የኮምፒተር ምዝገባ',
    nav_home: 'መነሻ',
    nav_about: 'ስለእኛ',
    nav_services: 'አገልግሎቶች',
    nav_contact: 'አገናኝ',
    welcome: 'ወደ የኮምፒተር ምዝገባ በደህና መጡ',
    hero_text: 'ለካምፓስ ቴክኖሎጂ የሚያበረክትዎ ዲጂታል አሳሽ ነን። ድርጅታችን የመሣሪያዎን ዝርዝሮች በመመዝገብ ባለትኛነቱን ለድህነት እና ለአስተዳደር በፍጥነት ማረጋገጥ እንዲያደርግ፣ ማስጠፋትን ለማቋረጥ እና ለሙሉ ውስጥ የውስጥ መታወቂያ ለማቅረብ ይረዳል።',
    get_started: 'ጀምር',
    about_heading: 'ስለ የኮምፒተር ምዝገባ',
    about_text: 'የኮምፒተር ምዝገባ ለ talእና ለሰርቪስ ሲስተም የመሣሪያ ንብረታቸውን ለማስመዝገብ ቀላል መድረክ ነው። እኛ የመረጃውን ደህንነት እና የማረጋገጫ ዕቃዎችን እንጠብቃለን።',
    about_item1: '✅ ፈጣን የመሣሪያ ምዝገባ',
    about_item2: '✅ የባለጋራ የባለብትነት ማረጋገጫ',
    about_item3: '✅ የማስጠፋት እና የመለያየት ድጋፍ',
    services_heading: 'አገልግሎቶች',
    service_item1: '📋 የመሣሪያ ምዝገባ፡ በደህና መደበቂያ ይመዝገቡ።',
    service_item2: '🔍 የባለብትነት ማረጋገጫ፡ የካምፓስ ደህንነት በፍጥነት ሊያረጋግጥ ይችላል።',
    service_item3: '🆔 የመዝገብ አስተዳደር፡ አስተዳዳሪ ማንኛውንም የተመዘገበ መረጃ ሊያዩ ይችላሉ።',
    service_item4: '🔒 የማስጠፋት እርምጃ፡ የተመዘገበ መሣሪያ በቀላሉ እንዲወረድ እና እንዲረዳ ይችላል።',
    dashboards_heading: 'ዳሽቦርድ ስርዓቶች',
    admin_dashboard: 'አድሚን ዳሽቦርድ',
    admin_text: 'የመዝገብ አስተዳደር፣ ተጠቃሚዎች እና መረጃዎች ለማስተካከያ የሚረዱ መሣሪያዎች።',
    open_admin: 'አድሚን ክፈት',
    security_dashboard: 'የደህንነት ዳሽቦርድ',
    security_text: 'ለካምፓስ ደህንነት ሰራተኞች ፈጣን ፍለጋ እና ማረጋገጫ መሣሪያዎች።',
    open_security: 'ደህንነት ክፈት',
    contact_heading: 'አገናኝ',
    contact_text: 'ማንኛውንም ጥያቄ ካለዎት ወይም እርዳታ ከፈለጉ፣ እባክዎን እኛን ያግኙ።',
    contact_email: '📧 ኢሜይል፡ info@pcregistration.com',
    contact_phone: '📞 ስልክ፡ (123) 456-7890',
    footer_title: 'የኮምፒተር ምዝገባ',
    footer_text: 'በካምፓስ መሣሪያ ደህንነት የታመነ እአገልግሎትዎ ነን።',
    footer_copy: '© 2026 የኮምፒተር ምዝገባ። ሁሉም መብቶች የተጠበቁ ናቸው።'
  }
};

const storageKey = 'pc_home_lang';

function getSavedLanguage() {
  const params = new URLSearchParams(window.location.search);
  const requested = params.get('lang');
  if (requested && translations[requested]) return requested;
  const saved = localStorage.getItem(storageKey);
  return saved && translations[saved] ? saved : 'en';
}

function applyLanguage(lang) {
  const nodes = document.querySelectorAll('[data-i18n]');
  nodes.forEach((node) => {
    const key = node.dataset.i18n;
    if (translations[lang] && translations[lang][key]) {
      node.textContent = translations[lang][key];
    }
  });

  const select = document.getElementById('lang-select');
  if (select) select.value = lang;
  localStorage.setItem(storageKey, lang);
}

document.addEventListener('DOMContentLoaded', function(){
  const lang = getSavedLanguage();
  applyLanguage(lang);

  const select = document.getElementById('lang-select');
  if (select) {
    select.addEventListener('change', function(){
      applyLanguage(this.value);
    });
  }

  // Nav toggle for mobile
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.nav-links');
  if(toggle && nav){
    toggle.addEventListener('click', ()=> nav.classList.toggle('open'));
  }

  // Smooth scroll for internal links
  document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click', function(e){
      const href = this.getAttribute('href');
      if(href.length>1){
        e.preventDefault();
        document.querySelector(href).scrollIntoView({behavior:'smooth',block:'start'});
        if(nav && nav.classList.contains('open')) nav.classList.remove('open');
      }
    });
  });

  // Reveal on scroll
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting) entry.target.classList.add('in-view');
    });
  },{threshold:0.12});
  document.querySelectorAll('.fade-up').forEach(el=>io.observe(el));

  // Simple typewriter for hero heading
  const el = document.querySelector('.welcome');
  if(el){
    const full = el.textContent.trim();
    el.textContent='';
    let i=0;
    setTimeout(function type(){
      if(i<=full.length){
        el.textContent = full.slice(0,i);
        i++;
        setTimeout(type,18);
      }
    },200);
  }
});
