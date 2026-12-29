/*
   EventPro JavaScript
   Handles: form validation, image preview, live search
*/

document.addEventListener("DOMContentLoaded", function () {

    /* ---------- 1. image preview before upload ---------- */
    var fileInputs = document.querySelectorAll('input[type=file]');
    fileInputs.forEach(function (input) {
        input.addEventListener("change", function () {
            var preview = document.getElementById("preview");
            if (!preview) return;

            var file = this.files[0];
            if (!file) { preview.style.display = "none"; return; }

            // basic client side check (the server checks again)
            if (file.size > 2 * 1024 * 1024) {
                alert("That picture is bigger than 2MB.");
                this.value = "";
                preview.style.display = "none";
                return;
            }
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
                alert("Only JPG, PNG or WEBP images are allowed.");
                this.value = "";
                preview.style.display = "none";
                return;
            }

            var reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
                preview.style.display = "block";
            };
            reader.readAsDataURL(file);
        });
    });

    /* ---------- 2. register form validation ---------- */
    var registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            var errors = [];

            var name = document.getElementById("full_name").value.trim();
            var email = document.getElementById("email").value.trim();
            var pass = document.getElementById("password").value;
            var confirm = document.getElementById("confirm_password").value;

            if (name === "") errors.push("Please enter your full name.");

            // very simple email pattern
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errors.push("Please enter a valid email address.");
            }
            if (pass.length < 8) {
                errors.push("Password must be at least 8 characters.");
            }
            if (pass !== confirm) {
                errors.push("Passwords do not match.");
            }

            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join("\n"));
            }
        });
    }

    /* ---------- 3. login validation ---------- */
    var loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            var email = document.getElementById("email").value.trim();
            var pass = document.getElementById("password").value;

            if (email === "" || pass === "") {
                e.preventDefault();
                alert("Please fill in both your email and password.");
            }
        });
    }

    /* ---------- 4. event form validation ---------- */
    var eventForm = document.getElementById("eventForm");
    if (eventForm) {
        eventForm.addEventListener("submit", function (e) {
            var title = document.getElementById("title").value.trim();
            var date = document.getElementById("event_date").value;
            var location = document.getElementById("location").value.trim();
            var category = document.getElementById("category").value;

            var errors = [];
            if (title === "") errors.push("Event name is required.");
            if (date === "") errors.push("Event date is required.");
            if (location === "") errors.push("Location is required.");
            if (category === "") errors.push("Please choose a category.");

            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join("\n"));
            }
        });
    }

    /* ---------- 5. reset password validation ---------- */
    var resetForm = document.getElementById("resetForm");
    if (resetForm) {
        resetForm.addEventListener("submit", function (e) {
            var p1 = document.getElementById("password").value;
            var p2 = document.getElementById("confirm").value;

            if (p1.length < 8) {
                e.preventDefault();
                alert("Password must be at least 8 characters.");
            } else if (p1 !== p2) {
                e.preventDefault();
                alert("The two passwords do not match.");
            }
        });
    }

    /* ---------- 6. live search (AJAX) ---------- */
    var liveInput = document.getElementById("liveSearch");
    var liveBox = document.getElementById("liveResults");

    if (liveInput && liveBox) {
        var timer = null;

        liveInput.addEventListener("keyup", function () {
            var q = this.value.trim();

            clearTimeout(timer);

            if (q.length < 2) {
                liveBox.innerHTML = "";
                return;
            }

            timer = setTimeout(function () {
                fetch("api_search.php?q=" + encodeURIComponent(q))
                    .then(function (res) {
                        if (!res.ok) throw new Error("Search request failed.");
                        return res.json();
                    })
                    .then(function (data) {
                        liveBox.replaceChildren();

                        if (data.users && data.users.length > 0) {
                            var usersHeading = document.createElement("h4");
                            usersHeading.textContent = "Users";
                            liveBox.appendChild(usersHeading);
                            data.users.forEach(function (u) {
                                var row = document.createElement("div");
                                row.className = "result-row";
                                var details = document.createElement("div");
                                var link = document.createElement("a");
                                link.href = "user_profile.php?id=" + encodeURIComponent(u.id);
                                link.textContent = u.full_name;
                                var email = document.createElement("div");
                                email.className = "muted small";
                                email.textContent = u.email;
                                details.append(link, email);
                                row.appendChild(details);
                                liveBox.appendChild(row);
                            });
                        }

                        if (data.events && data.events.length > 0) {
                            var eventsHeading = document.createElement("h4");
                            eventsHeading.textContent = "Events";
                            liveBox.appendChild(eventsHeading);
                            data.events.forEach(function (ev) {
                                var event = document.createElement("div");
                                event.className = "mini-event";
                                var title = document.createElement("strong");
                                title.textContent = ev.title;
                                var details = document.createElement("div");
                                details.className = "muted small";
                                details.textContent = ev.event_date + " • " + ev.location;
                                event.append(title, details);
                                liveBox.appendChild(event);
                            });
                        }

                        if (!liveBox.hasChildNodes()) {
                            var empty = document.createElement("p");
                            empty.className = "muted small";
                            empty.textContent = "No results found.";
                            liveBox.appendChild(empty);
                        }
                    })
                    .catch(function (error) {
                        console.error(error);
                        liveBox.textContent = "Search failed.";
                    });
            }, 250);
        });
    }
});