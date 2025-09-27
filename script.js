document.addEventListener("DOMContentLoaded", function () {
    const chatButton = document.querySelector(".fixed-button");

    if (chatButton) {
        chatButton.addEventListener("click", function () {
            alert("Chat feature coming soon!");
        });
    }

    // Search icon click event
    const searchIcon = document.querySelector(".fa-search");
    if (searchIcon) {
        searchIcon.addEventListener("click", function () {
            alert("Search functionality is under development!");
        });
    }

    // User icon click event
    const userIcon = document.querySelector(".fa-user");
    if (userIcon) {
        userIcon.addEventListener("click", function () {
            alert("User login feature coming soon!");
        });
    }
});

let lastScrollY = window.scrollY;
const nav = document.getElementById('mainNav');

window.addEventListener('scroll', () => {
  if (window.scrollY > lastScrollY && window.scrollY > 50) {      // scrolling down
    nav.style.transform = 'translateY(-100%)';                    // slide up (hide)
  } else {                                                        // scrolling up
    nav.style.transform = 'translateY(0)';
  }
  lastScrollY = window.scrollY;
});





