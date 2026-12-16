
// MOBILE NAVIGATION
let menuButton = document.getElementById("menu-button");
let navLinks = document.querySelector(".nav-links");

if (menuButton && navLinks) {
    menuButton.onclick = function () {
        navLinks.classList.toggle("show");
    };

    document.querySelectorAll(".nav-links a").forEach(function (link) {
        link.onclick = function () {
            navLinks.classList.remove("show");
        };
    });
}


// FOOTER YEAR
let year = document.getElementById("year");

if (year) {
    year.textContent = new Date().getFullYear();
}


// CONTACT FORM
let contactForm = document.getElementById("contact-form");

if (contactForm) {
    contactForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        let submitButton = contactForm.querySelector('button[type="submit"]');

        if (!contactForm.checkValidity()) {
            alert("Please fill in all fields correctly.");
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = "Sending...";

        try {
            let response = await fetch(contactForm.action, {
                method: "POST",
                body: new FormData(contactForm)
            });

            let result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Message sending failed.");
            }

            alert(result.message);
            contactForm.reset();

        } catch (error) {
            alert(error.message || "Unable to send your message.");
            console.error(error);

        } finally {
            submitButton.disabled = false;
            submitButton.textContent = "Send Message";
        }
    });
}
