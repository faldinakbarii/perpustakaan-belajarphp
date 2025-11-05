function toggleMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

// Close menu when clicking outside
document.addEventListener('click', function (event) {
    const navMenu = document.getElementById('navMenu');
    const menuToggle = document.querySelector('.menu-toggle');
    const navContainer = document.querySelector('.nav-container');

    if (!navContainer.contains(event.target)) {
        navMenu.classList.remove('active');
    }
});

// Close menu when clicking a link
document.querySelectorAll('.nav-menu a').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById('navMenu').classList.remove('active');
    });
});

const keyword = document.getElementById('keyword');
const cari = document.getElementById('cari');
const list = document.getElementById('list');

keyword.addEventListener('keyup', function () {

    const xhr = new XMLHttpRequest();

    // cek ajax
    xhr.onreadystatechange = function () {
        if (xhr.status == 200 && xhr.readyState == 4) {
            list.innerHTML = xhr.responseText;
        }
    }

    xhr.open('GET', 'ajax/searchIndex.php?keyword=' + keyword.value, true);
    xhr.send();

})

// Profile dropdown toggle
function toggleDropdown(event) {
    event.stopPropagation();
    const trigger = event.currentTarget;
    const dropdown = document.getElementById('dropdownMenu');

    trigger.classList.toggle('active');
    dropdown.classList.toggle('active');
}

// Logout confirmation
function confirmLogout() {
    return confirm('Apakah Anda yakin ingin logout?');
}

// Close dropdown when clicking outside
document.addEventListener('click', function (event) {
    const dropdown = document.getElementById('dropdownMenu');
    const trigger = document.querySelector('.profile-trigger');

    if (dropdown && !event.target.closest('.user-profile')) {
        dropdown.classList.remove('active');
        if (trigger) trigger.classList.remove('active');
    }
});

// Enhanced toggleMenu function for mobile
function toggleMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

// Close menu when clicking outside (mobile)
document.addEventListener('click', function (event) {
    const navMenu = document.getElementById('navMenu');
    const menuToggle = document.querySelector('.menu-toggle');
    const navContainer = document.querySelector('.nav-container');

    if (navMenu && !navContainer.contains(event.target)) {
        navMenu.classList.remove('active');
    }
});