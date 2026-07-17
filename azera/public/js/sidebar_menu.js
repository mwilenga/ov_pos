function toggleMenu() {
    var sidebar = document.querySelector('.sidebar');
    if (sidebar.style.left === "-250px") {
        sidebar.style.left = "0";
    } else {
        sidebar.style.left = "-250px";
    }
}
