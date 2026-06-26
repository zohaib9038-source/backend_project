// Sidebar Toggle
const menuBtn = document.getElementById("menu-btn");
const closeBtn = document.getElementById("close-btn");
const sidebar = document.getElementById("sidebar");

menuBtn.addEventListener("click", () => {
    sidebar.classList.add("show");
});

closeBtn.addEventListener("click", () => {
    sidebar.classList.remove("show");
});

// Login Form Validation
let loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
        let username = document.getElementById("username")?.value.trim();
        let password = document.getElementById("password")?.value.trim();
        if (username === "" || password === "") {
            e.preventDefault();
            alert("Please fill all fields");
        }
    });
}

// Registration Form Validation
let registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function (e) {
        let username = document.getElementById("username").value.trim();
        let email = document.getElementById("email").value.trim();
        let password = document.getElementById("password").value.trim();
        if (username === "" || email === "" || password === "") {
            e.preventDefault(); alert("Please fill all fields");
        }
    });
}

// Delete Confirmation
let deleteButtons = document.querySelectorAll(".delete-btn");
deleteButtons.forEach(function (btn) {
    btn.addEventListener("click", function (e) {
        if (!confirm("Are you sure to delete?")) e.preventDefault();
    });
});
