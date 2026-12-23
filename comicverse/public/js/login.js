const BASE_URL = document.body.dataset.baseUrl || "/";
const ROUTE_URL = document.body.dataset.routeUrl || (BASE_URL + "index.php?route=");
const form = document.getElementById("loginForm");
const cookieBanner = document.getElementById("cookieBanner");
const acceptCookiesBtn = document.getElementById("acceptCookiesBtn");
const rejectCookiesBtn = document.getElementById("rejectCookiesBtn");
const rememberMe = document.getElementById("rememberMe");

function sendAjax(method, url, formData, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            try {
                callback(JSON.parse(xhr.responseText));
            } catch (e) {
                document.getElementById("result").textContent = "Server error (" + xhr.status + ").";
            }
        }
    };
    xhr.send(formData);
}

function saveConsent(choice) {
    const formData = new FormData();
    formData.append("consent", choice);

    sendAjax("POST", ROUTE_URL + "cookie-consent", formData, function (data) {
        if (data.success) {
            cookieBanner.dataset.consent = data.consent;
            cookieBanner.classList.add("hidden");
            if (data.consent === "rejected") {
                rememberMe.checked = false;
                rememberMe.disabled = true;
            } else {
                rememberMe.disabled = false;
            }
            clearErrors();
        }
    });
}

acceptCookiesBtn.addEventListener("click", function () {
    saveConsent("accepted");
});

rejectCookiesBtn.addEventListener("click", function () {
    saveConsent("rejected");
});

form.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors();

    if (!cookieBanner.dataset.consent) {
        cookieBanner.classList.remove("hidden");
        document.getElementById("identityError").textContent = "Please accept or reject cookies first.";
        return;
    }

    let identity = document.getElementById("identity");
    let password = document.getElementById("password");
    let valid = true;

    if (identity.value.trim() === "") {
        showError(identity, "identityError", "Email or username is required.");
        valid = false;
    } else {
        showSuccess(identity);
    }

    if (password.value === "") {
        showError(password, "passwordError", "Password is required.");
        valid = false;
    } else if (password.value.length < 6) {
        showError(password, "passwordError", "Password must be at least 6 characters.");
        valid = false;
    } else {
        showSuccess(password);
    }

    if (!valid) return;

    const formData = new FormData();
    formData.append("identity", identity.value.trim());
    formData.append("password", password.value);
    formData.append("rememberMe", (!rememberMe.disabled && rememberMe.checked) ? "1" : "0");

    sendAjax("POST", ROUTE_URL + "login", formData, function (data) {
        if (data.needConsent) {
            cookieBanner.classList.remove("hidden");
            showError(identity, "identityError", data.message);
            return;
        }
        if (!data.success) {
            showError(password, "passwordError", data.message || "Invalid credentials.");
            return;
        }
        if (data.redirect) {
            alert(data.message);
            window.location.href = data.redirect;
        } else {
            document.getElementById("result").textContent = data.message;
        }
    });
});

function showError(input, errorId, message) {
    document.getElementById(errorId).textContent = message;
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
}
function showSuccess(input) {
    input.classList.add("successBorder");
    input.classList.remove("errorBorder");
}
function clearErrors() {
    document.querySelectorAll(".error").forEach(item => item.textContent = "");
    document.querySelectorAll("input").forEach(item => {
        item.classList.remove("errorBorder", "successBorder");
    });
    document.getElementById("result").textContent = "";
}