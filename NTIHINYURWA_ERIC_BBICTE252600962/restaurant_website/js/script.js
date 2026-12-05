document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('navToggle');
  const nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const opened = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
    });
  }

  const search = document.getElementById('menuSearch');
  const buttons = document.querySelectorAll('.filter-btn');
  const items = document.querySelectorAll('.menu-item');
  const noResults = document.getElementById('noResults');
  let activeCategory = 'all';

  function filterMenu() {
    const term = search ? search.value.trim().toLowerCase() : '';
    let visible = 0;
    items.forEach(item => {
      const matchesText = item.dataset.name.includes(term);
      const matchesCategory = activeCategory === 'all' || item.dataset.category === activeCategory;
      item.hidden = !(matchesText && matchesCategory);
      if (!item.hidden) visible++;
    });
    if (noResults) noResults.hidden = visible !== 0;
  }
  if (search) search.addEventListener('input', filterMenu);
  buttons.forEach(button => button.addEventListener('click', () => {
    buttons.forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');
    activeCategory = button.dataset.category;
    filterMenu();
  }));

  const reservationForm = document.getElementById('reservationForm');
  if (reservationForm) {
    reservationForm.addEventListener('submit', event => {
      const guests = Number(reservationForm.elements.guests.value);
      if (guests < 1 || guests > 30) {
        event.preventDefault();
        alert('Please enter between 1 and 30 guests.');
      }
    });
  }
});
