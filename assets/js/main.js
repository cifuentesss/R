/*
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
const navToggle = document.getElementById('navToggle');
const mainNav = document.getElementById('mainNav');

/**
 * Controla la apertura del menú de navegación en móviles.
 */
if (navToggle && mainNav) {
  navToggle.addEventListener('click', () => {
    mainNav.classList.toggle('open');
    const expanded = mainNav.classList.contains('open');
    navToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
  });
}
