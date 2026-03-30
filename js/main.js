// ============================================
// SKILLSWAP - Main JavaScript
// ============================================

// ============================================
// DATA
// ============================================

const skillsData = [
  {
    id: "1",
    title: "Portrait Photography Masterclass",
    description: "Learn the art of capturing stunning portraits with natural light and professional techniques.",
    image: "https://images.unsplash.com/photo-1542038784456-1ea8e935640e?w=600&q=80",
    instructor: "Elena Rodriguez",
    rating: 4.9,
    price: 45,
    duration: "2hrs",
    category: "Photography",
    level: "Intermediate"
  },
  {
    id: "2",
    title: "Electric Guitar Fundamentals",
    description: "Master the basics of electric guitar from chords to solos in this comprehensive course.",
    image: "https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=600&q=80",
    instructor: "Marcus Chen",
    rating: 4.8,
    price: 35,
    duration: "1.5hrs",
    category: "Music",
    level: "Beginner"
  },
  {
    id: "3",
    title: "Vinyasa Yoga for Beginners",
    description: "Start your yoga journey with gentle flows and breathing techniques for mind-body balance.",
    image: "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600&q=80",
    instructor: "Ananya Patel",
    rating: 5.0,
    price: 30,
    duration: "1hr",
    category: "Wellness",
    level: "Beginner"
  },
  {
    id: "4",
    title: "Watercolor Painting Techniques",
    description: "Discover the beautiful world of watercolor with step-by-step guidance for all levels.",
    image: "https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=600&q=80",
    instructor: "Sofia Andersson",
    rating: 4.7,
    price: 40,
    duration: "2hrs",
    category: "Art",
    level: "Beginner"
  },
  {
    id: "5",
    title: "Italian Cuisine Essentials",
    description: "Learn to cook authentic Italian dishes from pasta to tiramisu with a professional chef.",
    image: "https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=600&q=80",
    instructor: "Marco Bianchi",
    rating: 4.9,
    price: 50,
    duration: "2.5hrs",
    category: "Cooking",
    level: "Intermediate"
  },
  {
    id: "6",
    title: "Full-Stack Web Development",
    description: "Build modern web applications with React, Node.js, and database integration.",
    image: "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600&q=80",
    instructor: "David Kim",
    rating: 4.8,
    price: 60,
    duration: "3hrs",
    category: "Technology",
    level: "Intermediate"
  },
  {
    id: "7",
    title: "Spanish Conversation Practice",
    description: "Improve your Spanish speaking skills through interactive conversation sessions.",
    image: "https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600&q=80",
    instructor: "Carmen Lopez",
    rating: 4.9,
    price: 25,
    duration: "1hr",
    category: "Languages",
    level: "Intermediate"
  },
  {
    id: "8",
    title: "Aerial Drone Photography",
    description: "Capture breathtaking aerial shots and learn drone piloting techniques.",
    image: "https://images.unsplash.com/photo-1473968512647-3e447244af8f?w=600&q=80",
    instructor: "James Wright",
    rating: 4.6,
    price: 55,
    duration: "2hrs",
    category: "Photography",
    level: "Advanced"
  },
  {
    id: "9",
    title: "Pottery & Ceramics Basics",
    description: "Create beautiful pottery pieces using wheel throwing and hand-building techniques.",
    image: "https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=600&q=80",
    instructor: "Yuki Tanaka",
    rating: 4.8,
    price: 45,
    duration: "2hrs",
    category: "Crafts",
    level: "Beginner"
  },
  {
    id: "10",
    title: "Urban Gardening & Plants",
    description: "Grow your own herbs and vegetables in small spaces with urban gardening techniques.",
    image: "https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=600&q=80",
    instructor: "Olivia Green",
    rating: 4.7,
    price: 35,
    duration: "1.5hrs",
    category: "Lifestyle",
    level: "Beginner"
  },
  {
    id: "11",
    title: "Contemporary Dance Basics",
    description: "Express yourself through contemporary dance with fluid movements and techniques.",
    image: "https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=600&q=80",
    instructor: "Nina Volkov",
    rating: 4.9,
    price: 40,
    duration: "1.5hrs",
    category: "Dance",
    level: "Beginner"
  },
  {
    id: "12",
    title: "Wine Tasting & Pairing",
    description: "Develop your palate and learn the art of wine appreciation and food pairing.",
    image: "https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=600&q=80",
    instructor: "Pierre Dubois",
    rating: 4.8,
    price: 65,
    duration: "2hrs",
    category: "Lifestyle",
    level: "Intermediate"
  },
  {
    id: "13",
    title: "Fashion Sewing & Design",
    description: "Create your own clothing with professional sewing techniques and pattern making.",
    image: "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80",
    instructor: "Emma Thompson",
    rating: 4.7,
    price: 50,
    duration: "2.5hrs",
    category: "Crafts",
    level: "Intermediate"
  },
  {
    id: "14",
    title: "Chess Strategy & Tactics",
    description: "Improve your chess game with advanced strategies and tactical training.",
    image: "https://images.unsplash.com/photo-1529699211952-734e80c4d42b?w=600&q=80",
    instructor: "Viktor Petrov",
    rating: 4.9,
    price: 30,
    duration: "1hr",
    category: "Lifestyle",
    level: "Intermediate"
  },
  {
    id: "15",
    title: "Podcast Production & Editing",
    description: "Start your own podcast with professional recording and editing techniques.",
    image: "https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=600&q=80",
    instructor: "Alex Rivera",
    rating: 4.6,
    price: 45,
    duration: "2hrs",
    category: "Technology",
    level: "Beginner"
  },
  {
    id: "16",
    title: "Mindfulness Meditation",
    description: "Learn meditation techniques for stress relief and mental clarity.",
    image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600&q=80",
    instructor: "Maya Sharma",
    rating: 5.0,
    price: 25,
    duration: "1hr",
    category: "Wellness",
    level: "Beginner"
  }
];

const teachingRequestsData = [
  {
    id: "t1",
    title: "Looking for Advanced Piano Lessons",
    description: "I want to improve my classical piano skills, specifically Chopin and Debussy pieces.",
    image: "https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?w=600&q=80",
    learner: "Michael Brown",
    budget: "$50-70/hr",
    postedAt: "2 hours ago",
    category: "Music",
    level: "Advanced"
  },
  {
    id: "t2",
    title: "Need Help with React Native",
    description: "Building my first mobile app and need guidance on React Native best practices.",
    image: "https://images.unsplash.com/photo-1551650975-87deedd944c3?w=600&q=80",
    learner: "Sarah Johnson",
    budget: "$40-60/hr",
    postedAt: "5 hours ago",
    category: "Technology",
    level: "Intermediate"
  },
  {
    id: "t3",
    title: "French Conversation Partner",
    description: "Looking for native French speaker to practice conversational French.",
    image: "https://images.unsplash.com/photo-1549144511-f099e773c147?w=600&q=80",
    learner: "Tom Wilson",
    budget: "$25-35/hr",
    postedAt: "1 day ago",
    category: "Languages",
    level: "Intermediate"
  },
  {
    id: "t4",
    title: "Sourdough Bread Making",
    description: "Want to learn the art of making artisan sourdough bread at home.",
    image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&q=80",
    learner: "Emily Davis",
    budget: "$30-45/hr",
    postedAt: "1 day ago",
    category: "Cooking",
    level: "Beginner"
  },
  {
    id: "t5",
    title: "Wedding Photography Tips",
    description: "Amateur photographer wanting to learn wedding photography techniques.",
    image: "https://images.unsplash.com/photo-1539735497-8eac-6e45a48eb98d?w=600&q=80",
    learner: "Chris Lee",
    budget: "$45-55/hr",
    postedAt: "2 days ago",
    category: "Photography",
    level: "Intermediate"
  },
  {
    id: "t6",
    title: "Oil Painting for Beginners",
    description: "Complete beginner wanting to learn oil painting from scratch.",
    image: "https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=600&q=80",
    learner: "Rachel Kim",
    budget: "$35-50/hr",
    postedAt: "2 days ago",
    category: "Art",
    level: "Beginner"
  },
  {
    id: "t7",
    title: "Salsa Dancing Lessons",
    description: "Looking for salsa dance instructor for private lessons.",
    image: "https://images.unsplash.com/photo-1504609813442-a8924e83f76e?w=600&q=80",
    learner: "Carlos Martinez",
    budget: "$40-55/hr",
    postedAt: "3 days ago",
    category: "Dance",
    level: "Beginner"
  },
  {
    id: "t8",
    title: "3D Modeling with Blender",
    description: "Want to learn 3D modeling and animation using Blender software.",
    image: "https://images.unsplash.com/photo-1617802690992-15d93263d3a9?w=600&q=80",
    learner: "Alex Turner",
    budget: "$50-70/hr",
    postedAt: "3 days ago",
    category: "Technology",
    level: "Beginner"
  },
  {
    id: "t9",
    title: "Advanced Yoga Training",
    description: "Experienced yogi looking to advance practice with inversions and arm balances.",
    image: "https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=600&q=80",
    learner: "Jennifer Wu",
    budget: "$35-45/hr",
    postedAt: "4 days ago",
    category: "Wellness",
    level: "Advanced"
  },
  {
    id: "t10",
    title: "Japanese Cooking Techniques",
    description: "Interested in learning authentic Japanese cuisine and knife skills.",
    image: "https://images.unsplash.com/photo-1357985353168-92c6158e5782?w=600&q=80",
    learner: "Daniel Park",
    budget: "$45-60/hr",
    postedAt: "4 days ago",
    category: "Cooking",
    level: "Intermediate"
  },
  {
    id: "t11",
    title: "Knitting & Crochet Basics",
    description: "Want to learn knitting and crochet to make scarves and blankets.",
    image: "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80",
    learner: "Lisa Anderson",
    budget: "$25-35/hr",
    postedAt: "5 days ago",
    category: "Crafts",
    level: "Beginner"
  },
  {
    id: "t12",
    title: "Meditation Teacher Training",
    description: "Looking to become a certified meditation instructor.",
    image: "https://images.unsplash.com/photo-1026622266668-380a6e6a88f9?w=600&q=80",
    learner: "Robert Chen",
    budget: "$40-55/hr",
    postedAt: "5 days ago",
    category: "Wellness",
    level: "Advanced"
  }
];

// ============================================
// CARD GENERATORS
// ============================================

function escapeHtml(text) {
  if (text == null) return '';
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

function formatSkillRating(rating) {
  const n = Number(rating);
  if (Number.isFinite(n) && n > 0) {
    return n.toFixed(1);
  }
  return 'New';
}

function formatSkillPrice(price) {
  const n = Number(price);
  if (!Number.isFinite(n) || n < 0) {
    return '—';
  }
  return String(Math.round(n));
}

function createSkillCard(skill, index) {
  if (!skill || typeof skill !== 'object') {
    return '';
  }
  const title = escapeHtml(skill.title);
  const description = escapeHtml(skill.description || '');
  const category = escapeHtml(skill.category);
  const instructor = escapeHtml(skill.instructor);
  const ratingLabel = formatSkillRating(skill.rating);
  const priceLabel = formatSkillPrice(skill.price);
  const delay = Number.isFinite(Number(index)) ? Number(index) * 0.1 : 0;
  const teacherId = skill.teacher_id ?? skill.teacherId ?? skill.user_id ?? skill.userId ?? skill.id;
  const cardInner = `
    <div class="card animate-fade-in-up" style="animation-delay: ${delay}s;">
      <div class="card-image">
        <img src="${escapeHtml(skill.image)}" alt="${title}" loading="lazy">
        <div class="card-image-overlay"></div>
        <span class="card-badge card-badge-category">${category}</span>
        <span class="card-badge card-badge-price">$${priceLabel}/hr</span>
      </div>
      <div class="card-content">
        <h3 class="card-title">${title}</h3>
        <p class="card-description">${description}</p>
        <div class="card-meta">
          <div class="card-instructor">
            <div class="card-instructor-avatar">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
            </div>
            <span class="card-instructor-name">${instructor}</span>
          </div>
          <div class="card-stats">
            <div class="card-stat">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="#A69580" stroke="none">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
              </svg>
              <span>${ratingLabel}</span>
            </div>
            <div class="card-stat">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
              <span>${escapeHtml(skill.duration)}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  `;
  const tid = Number(teacherId);
  const href = 'messages.html?teacher_id=' + encodeURIComponent(String(Number.isFinite(tid) && tid > 0 ? tid : 0));
  return `<a href="${href}" class="skill-card-link" onclick="window.location.href=this.href; return false;">${cardInner}</a>`;
}

function createRequestCard(request, index) {
  return `
    <div class="card animate-fade-in-up" style="animation-delay: ${index * 0.1}s;">
      <div class="card-image">
        <img src="${request.image}" alt="${request.title}" loading="lazy">
        <div class="card-image-overlay"></div>
        <span class="card-badge card-badge-category">${request.category}</span>
        <span class="card-badge card-badge-price">${request.budget}</span>
      </div>
      <div class="card-content">
        <h3 class="card-title">${request.title}</h3>
        <p class="card-description">${request.description}</p>
        <div class="card-meta">
          <div class="card-instructor">
            <div class="card-instructor-avatar">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
            </div>
            <span class="card-instructor-name">${request.learner}</span>
          </div>
          <span style="font-size: 0.75rem; font-family: var(--font-mono); color: var(--warm-gray);">${request.postedAt}</span>
        </div>
      </div>
    </div>
  `;
}

// ============================================
// MOBILE MENU
// ============================================

document.addEventListener('DOMContentLoaded', function() {
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  
  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', function() {
      mobileMenu.classList.toggle('open');
      
      // Toggle icon
      const icon = mobileMenuBtn.querySelector('svg');
      if (mobileMenu.classList.contains('open')) {
        icon.innerHTML = '<line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>';
      } else {
        icon.innerHTML = '<line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>';
      }
    });
  }
  
  // Close menu on link click
  const mobileLinks = mobileMenu ? mobileMenu.querySelectorAll('.nav-link') : [];
  mobileLinks.forEach(link => {
    link.addEventListener('click', function() {
      mobileMenu.classList.remove('open');
    });
  });
});

// ============================================
// SCROLL ANIMATIONS
// ============================================

document.addEventListener('DOMContentLoaded', function() {
  const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.1
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);
  
  document.querySelectorAll('.animate-fade-in-up').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });
});

// ============================================
// SMOOTH SCROLL
// ============================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});
