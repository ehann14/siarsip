import './bootstrap';
import { createIcons, LayoutDashboard, LogOut, Menu, Archive, Tags, Camera, Users, FileText, History, DatabaseBackup } from 'lucide';

createIcons({ icons: { LayoutDashboard, LogOut, Menu, Archive, Tags, Camera, Users, FileText, History, DatabaseBackup } });
if (document.getElementById('scanner')) import('./scanner');
if (document.getElementById('export-pdf')) import('./report');

const sidebar = document.getElementById('sidebar');
const toggle = document.getElementById('menu-toggle');
const backdrop = document.getElementById('backdrop');

const setMenu = (buka) => {
    sidebar.classList.toggle('-translate-x-full', !buka);
    backdrop.classList.toggle('hidden', !buka);
    toggle.setAttribute('aria-expanded', String(buka));
};

toggle?.addEventListener('click', () => setMenu(sidebar.classList.contains('-translate-x-full')));
backdrop?.addEventListener('click', () => setMenu(false));
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && toggle) setMenu(false);
});

document.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    const pesan = e.target.dataset.confirm;
    if (pesan && !window.confirm(pesan)) return e.preventDefault();
    if (e.submitter) setTimeout(() => (e.submitter.disabled = true));
});

setTimeout(() => document.getElementById('toast')?.remove(), 4000);