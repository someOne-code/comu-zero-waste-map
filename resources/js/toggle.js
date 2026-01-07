
    const menuToggle = document.getElementById('menuToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const content = document.getElementById('contentbox');
    const userBox = document.getElementById('userBox');

    menuToggle.addEventListener('click', function() {
        content.classList.toggle('extentedcontent');
    sidebarMenu.classList.toggle('menucollapse');
});


