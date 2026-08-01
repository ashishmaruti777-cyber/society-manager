// ==================== SIDEBAR TOGGLE ====================
document.getElementById('toggleSidebar')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
});

// Close sidebar on outside click (mobile)
document.addEventListener('click', (e) => {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('toggleSidebar');
  if (sidebar && !sidebar.contains(e.target) && !toggleBtn?.contains(e.target)) {
    sidebar.classList.remove('open');
  }
});

// ==================== FULLSCREEN TOGGLE ====================
document.getElementById('fullscreenBtn')?.addEventListener('click', () => {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen().catch(err => {
      console.log('Fullscreen error:', err);
    });
    document.getElementById('fullscreenBtn').innerHTML = '<i class="fa-solid fa-compress"></i>';
  } else {
    document.exitFullscreen();
    document.getElementById('fullscreenBtn').innerHTML = '<i class="fa-solid fa-expand"></i>';
  }
});

// ==================== NOTIFICATION DROPDOWN ====================
document.getElementById('notificationBtn')?.addEventListener('click', (e) => {
  e.stopPropagation();
  const wrapper = document.querySelector('.notification-wrapper');
  wrapper.classList.toggle('active');
  // Close profile menu
  document.querySelector('.profile-dropdown')?.classList.remove('active');
});

// ==================== PROFILE DROPDOWN ====================
document.getElementById('profileDropdown')?.addEventListener('click', (e) => {
  e.stopPropagation();
  const dropdown = document.querySelector('.profile-dropdown');
  dropdown.classList.toggle('active');
  // Close notification
  document.querySelector('.notification-wrapper')?.classList.remove('active');
});

// Close dropdowns on outside click
document.addEventListener('click', () => {
  document.querySelector('.notification-wrapper')?.classList.remove('active');
  document.querySelector('.profile-dropdown')?.classList.remove('active');
});

// Prevent dropdown close when clicking inside
document.querySelector('.notification-dropdown')?.addEventListener('click', (e) => e.stopPropagation());
document.querySelector('.profile-menu')?.addEventListener('click', (e) => e.stopPropagation());

// ==================== ANIMATED COUNTERS ====================
function animateCounters() {
  const counters = document.querySelectorAll('.counter-animate');
  
  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute('data-target')) || 0;
    const duration = 2000;
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        counter.textContent = target.toLocaleString();
        clearInterval(timer);
      } else {
        counter.textContent = Math.floor(current).toLocaleString();
      }
    }, 16);
  });
}

// ==================== LOADING SKELETON ====================
function showSkeleton(container) {
  const skeletonHTML = `
    <div class="skeleton skeleton-title"></div>
    <div class="skeleton skeleton-text"></div>
    <div class="skeleton skeleton-text" style="width: 80%"></div>
    <div class="skeleton skeleton-text-sm"></div>
  `;
  container.innerHTML = skeletonHTML;
}

// ==================== SEARCH FUNCTIONALITY ====================
const searchInput = document.getElementById('searchInput');
if (searchInput) {
  let searchTimeout;
  searchInput.addEventListener('input', (e) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      const query = e.target.value.toLowerCase().trim();
      if (query.length > 2) {
        // You can add AJAX search here
        console.log('Searching for:', query);
      }
    }, 300);
  });
}

// ==================== SMOOTH SCROLL ====================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// ==================== TOOLTIP INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', () => {
  // Initialize Bootstrap tooltips
  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
  tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
  
  // Animate counters on page load
  setTimeout(animateCounters, 500);
  
  // Add animation class to elements
  const animateElements = document.querySelectorAll('.animate-in');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
      }
    });
  }, { threshold: 0.1 });
  
  animateElements.forEach(el => observer.observe(el));
});

// ==================== AJAX HELPER ====================
async function apiPost(url, data) {
  const fd = new FormData();
  for (const k in data) fd.append(k, data[k]);
  const res = await fetch(url, { method: 'POST', body: fd });
  return res.json();
}

// Get current CSRF token value from DOM
function csrf() {
  return document.querySelector('input[name="csrf_token"]')?.value || '';
}

// HTML-escape for safe innerHTML rendering
function esc(s) {
  return (s ?? '').toString().replace(/[&<>"']/g, c => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));
}

// Confirm delete with SweetAlert2
function confirmDelete(url, rowId) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then(async (result) => {
    if (result.isConfirmed) {
      const res = await apiPost(url, { confirm: 1 });
      if (res.success) {
        document.getElementById(rowId)?.remove();
        Swal.fire('Deleted!', res.msg || 'Record deleted.', 'success');
      } else {
        Swal.fire('Error', res.msg || 'Could not delete.', 'error');
      }
    }
  });
}

// ==================== NOTIFICATION BADGE UPDATE ====================
function updateNotificationBadge(count) {
  const badge = document.querySelector('.notification-badge');
  if (badge) {
    badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
  }
}

// ==================== THEME TOGGLE (Optional) ====================
function toggleTheme() {
  const html = document.documentElement;
  const currentTheme = html.getAttribute('data-theme');
  const newTheme = currentTheme === 'light' ? 'dark' : 'light';
  html.setAttribute('data-theme', newTheme);
  localStorage.setItem('theme', newTheme);
}

// Load saved theme
const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
  document.documentElement.setAttribute('data-theme', savedTheme);
}

// ==================== KEYBOARD SHORTCUTS ====================
document.addEventListener('keydown', (e) => {
  // Ctrl/Cmd + K for search
  if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
    e.preventDefault();
    searchInput?.focus();
  }
  
  // Escape to close dropdowns
  if (e.key === 'Escape') {
    document.querySelector('.notification-wrapper')?.classList.remove('active');
    document.querySelector('.profile-dropdown')?.classList.remove('active');
    document.getElementById('sidebar')?.classList.remove('open');
  }
});
