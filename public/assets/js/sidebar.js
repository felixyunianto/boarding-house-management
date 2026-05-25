function toggleSidebar() {
    document.body.classList.toggle("sidebar-collapsed");

    localStorage.setItem(
        "sidebar-collapsed",
        document.body.classList.contains("sidebar-collapsed"),
    );
}

if (localStorage.getItem("sidebar-collapsed") === "true") {
    document.body.classList.add("sidebar-collapsed");
}
