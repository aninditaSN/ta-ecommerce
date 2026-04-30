<!-- footer.php -->
 
</body>
</html>
<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const overlay = document.getElementById('sidebarOverlay');
const menuLinks = document.querySelectorAll('#sidebarMenu a');

function openSidebar() {
  sidebar.classList.remove('-translate-x-full');
  overlay.classList.remove('hidden');
  toggleBtn.textContent = '✕';
  document.body.classList.add('overflow-hidden');
}

function closeSidebar() {
  sidebar.classList.add('-translate-x-full');
  overlay.classList.add('hidden');
  toggleBtn.textContent = '☰';
  document.body.classList.remove('overflow-hidden');
}

toggleBtn.addEventListener('click', () => {
  sidebar.classList.contains('-translate-x-full')
    ? openSidebar()
    : closeSidebar();
});

overlay.addEventListener('click', closeSidebar);

// AUTO CLOSE saat klik menu (mobile)
menuLinks.forEach(link => {
  link.addEventListener('click', () => {
    if (window.innerWidth < 768) closeSidebar();
  });
});
</script>
