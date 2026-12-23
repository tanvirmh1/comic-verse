const BASE_URL = document.body.dataset.baseUrl || "/";
const ROUTE_URL = document.body.dataset.routeUrl || (BASE_URL + "index.php?route=");

const annTbody = document.getElementById("ann-tbody");
const form = document.getElementById("announcementForm");
const annTitle = document.getElementById("title");
const annBody = document.getElementById("body");
const annFeatured = document.getElementById("featured");

function sendAjax(method, url, formData, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            let data;
            try {
                data = JSON.parse(xhr.responseText);
            } catch (e) {
                alert("Server error (" + xhr.status + ").");
                return;
            }
            if (data.loginRequired) {
                window.location.href = data.redirect;
                return;
            }
            callback(data);
        }
    };
    xhr.send(formData);
}

function capitalize(text) {
    return text.charAt(0).toUpperCase() + text.slice(1);
}

function emptyRow(tbody, columns, text) {
    let row = document.createElement("tr");
    let cell = document.createElement("td");
    cell.colSpan = columns;
    cell.textContent = text;
    cell.style.textAlign = "center";
    cell.style.color = "#9CA3AF";
    row.appendChild(cell);
    tbody.appendChild(row);
}

function makeButton(text, className, onClick) {
    let button = document.createElement("button");
    button.className = className;
    button.textContent = text;
    button.addEventListener("click", onClick);
    return button;
}

document.getElementById("logoutBtn").addEventListener("click", function (event) {
    event.preventDefault();
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = ROUTE_URL + "logout";
    }
});

function displayAnnouncements(announcements) {
    annTbody.innerHTML = "";

    if (announcements.length === 0) {
        emptyRow(annTbody, 5, "No announcements yet.");
        return;
    }

    announcements.forEach(function (announcement) {
        let row = document.createElement("tr");

        let idCell = document.createElement("td");
        idCell.textContent = announcement.id;
        row.appendChild(idCell);

        let titleCell = document.createElement("td");
        titleCell.textContent = announcement.title;
        titleCell.style.fontWeight = "600";
        row.appendChild(titleCell);

        let bodyCell = document.createElement("td");
        bodyCell.textContent = announcement.body;
        bodyCell.style.color = "#9CA3AF";
        bodyCell.style.whiteSpace = "pre-line";
        row.appendChild(bodyCell);

        let featuredCell = document.createElement("td");
        if (Number(announcement.featured) === 1) {
            let featuredSpan = document.createElement("span");
            featuredSpan.className = "status-active";
            featuredSpan.textContent = "Yes";
            featuredCell.appendChild(featuredSpan);
        } else {
            let noSpan = document.createElement("span");
            noSpan.textContent = "No";
            noSpan.style.color = "#9CA3AF";
            noSpan.style.fontSize = "0.85rem";
            featuredCell.appendChild(noSpan);
        }
        row.appendChild(featuredCell);

        let actionCell = document.createElement("td");
        actionCell.appendChild(makeButton("Delete", "action-btn danger-btn small-btn", function () {
            deleteAnnouncement(announcement.id);
        }));
        row.appendChild(actionCell);

        annTbody.appendChild(row);
    });
}

function deleteAnnouncement(id) {
    if (!confirm("Are you sure you want to delete this announcement?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id", id);

    sendAjax("POST", ROUTE_URL + "admin/announcements/delete", formData, function (data) {
        alert(data.message);
        if (data.success) {
            displayAnnouncements(data.announcements);
        }
    });
}

function loadAnnouncements() {
    sendAjax("GET", ROUTE_URL + "admin/announcements/data", null, function (data) {
        if (!data.success) {
            alert(data.message);
            return;
        }
        displayAnnouncements(data.announcements);
    });
}

form.addEventListener("submit", function (event) {
    event.preventDefault();
    clearErrors();

    let valid = true;

    if (annTitle.value.trim() === "") {
        showError(annTitle, "titleError", "Please enter an announcement title.");
        valid = false;
    } else if (annTitle.value.trim().length > 100) {
        showError(annTitle, "titleError", "Title must be 100 characters or less.");
        valid = false;
    } else {
        showSuccess(annTitle);
    }

    if (annBody.value.trim() === "") {
        showError(annBody, "bodyError", "Please enter the announcement message.");
        valid = false;
    } else if (annBody.value.trim().length > 1000) {
        showError(annBody, "bodyError", "Message must be 1000 characters or less.");
        valid = false;
    } else {
        showSuccess(annBody);
    }

    if (!valid) return;

    const formData = new FormData();
    formData.append("title", annTitle.value.trim());
    formData.append("body", annBody.value.trim());
    formData.append("featured", annFeatured.checked ? "yes" : "");

    sendAjax("POST", ROUTE_URL + "admin/announcements/store", formData, function (data) {
        if (!data.success && data.errors) {
            Object.keys(data.errors).forEach(function (field) {
                const input = document.getElementById(field);
                if (input) showError(input, field + "Error", data.errors[field]);
            });
            return;
        }

        if (!data.success) {
            alert(data.message);
            return;
        }

        alert(data.message);
        annTitle.value = "";
        annBody.value = "";
        annFeatured.checked = false;
        clearErrors();
        displayAnnouncements(data.announcements);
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
    document.querySelectorAll(".error").forEach(function (item) {
        item.textContent = "";
    });
    document.querySelectorAll("#announcementForm input, #announcementForm textarea").forEach(function (item) {
        item.classList.remove("errorBorder", "successBorder");
    });
}

loadAnnouncements();
