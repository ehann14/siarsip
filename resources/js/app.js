import './bootstrap';
import { createIcons, LayoutDashboard, LogOut, Menu, Archive, Tags, Camera, Users } from 'lucide';

createIcons({ icons: { LayoutDashboard, LogOut, Menu, Archive, Tags, Camera, Users } });
if (document.getElementById('scanner')) import('./scanner');

const sidebar = document.getElementById('sidebar');
const toggle = document.getElementById('menu-toggle');
toggle?.addEventListener('click', () => {
    const tertutup = sidebar.classList.toggle('-translate-x-full');
    toggle.setAttribute('aria-expanded', String(!tertutup));
});

document.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    const pesan = e.target.dataset.confirm;
    if (pesan && !window.confirm(pesan)) return e.preventDefault();
    if (e.submitter) setTimeout(() => (e.submitter.disabled = true));
});

setTimeout(() => document.getElementById('toast')?.remove(), 4000);