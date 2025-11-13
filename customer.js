function onclickmenu() {
    const menu = document.getElementById("menu");
    const navbar = document.getElementById("navbar");

    menu.classList.toggle("icon"); // animate hamburger to X
    navbar.classList.toggle("show"); // show/hide menu
}
