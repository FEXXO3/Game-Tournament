'use strict';

document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('accessModal');
  const modalTitle = document.getElementById('accessModalTitle');
  const modalEyebrow = document.getElementById('accessModalEyebrow');
  const modalButton = document.getElementById('accessModalBtn');
  const accessForm = document.getElementById('accessForm');
  const mobileMenuButton = document.getElementById('mobileMenuButton');
  const mobileNavigation = document.getElementById('mobileNavigation');
  let lastModalTrigger = null;

  function filterTournaments(status, button) {
    document.querySelectorAll('.tour-filter').forEach((filterButton) => {
      filterButton.className = 'tour-filter px-md py-sm rounded-md bg-transparent text-on-surface-variant hover:bg-surface-container-high font-label text-label-md transition-colors duration-state-change ease-state-change';
      filterButton.setAttribute('aria-selected', 'false');
    });

    button.className = 'tour-filter px-md py-sm rounded-md bg-primary-container text-on-primary-container font-label text-label-md transition-colors duration-state-change ease-state-change';
    button.setAttribute('aria-selected', 'true');

    document.querySelectorAll('.tour-card').forEach((card) => {
      const isVisible = status === 'ALL' || card.dataset.status === status;
      card.classList.toggle('hidden', !isVisible);
    });
  }

  document.querySelectorAll('[data-filter-status]').forEach((button) => {
    button.addEventListener('click', () => {
      filterTournaments(button.dataset.filterStatus, button);
    });
  });

  function openAccessModal(mode, trigger) {
    lastModalTrigger = trigger;

    if (mode === 'register') {
      modalEyebrow.textContent = 'Nueva cuenta';
      modalTitle.textContent = 'Crear cuenta de Jugador';
      modalButton.textContent = 'Registrarme';
    } else {
      modalEyebrow.textContent = 'Acceso';
      modalTitle.textContent = 'Iniciar sesión';
      modalButton.textContent = 'Entrar';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    document.getElementById('modalEmail').focus();
  }

  function closeAccessModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
    accessForm.reset();

    if (lastModalTrigger) {
      lastModalTrigger.focus();
    }
  }

  document.querySelectorAll('[data-modal-mode]').forEach((button) => {
    button.addEventListener('click', () => {
      openAccessModal(button.dataset.modalMode, button);
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach((button) => {
    button.addEventListener('click', closeAccessModal);
  });

  modal.addEventListener('click', (event) => {
    if (event.target === modal) {
      closeAccessModal();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
      closeAccessModal();
    }
  });

  accessForm.addEventListener('submit', (event) => {
    event.preventDefault();
    closeAccessModal();
  });

  mobileMenuButton.addEventListener('click', () => {
    const isOpen = mobileMenuButton.getAttribute('aria-expanded') === 'true';
    mobileMenuButton.setAttribute('aria-expanded', String(!isOpen));
    mobileMenuButton.setAttribute('aria-label', isOpen ? 'Abrir menú de navegación' : 'Cerrar menú de navegación');
    mobileNavigation.classList.toggle('hidden', isOpen);
  });

  document.querySelectorAll('.mobile-nav-link').forEach((link) => {
    link.addEventListener('click', () => {
      mobileMenuButton.setAttribute('aria-expanded', 'false');
      mobileMenuButton.setAttribute('aria-label', 'Abrir menú de navegación');
      mobileNavigation.classList.add('hidden');
    });
  });
});
