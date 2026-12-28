const BASE_URL = document.body.dataset.baseUrl || "/";
const ROUTE_URL = document.body.dataset.routeUrl || (BASE_URL + "index.php?route=");

const userTbody = document.getElementById("user-tbody");
const appTbody = document.getElementById("app-tbody");
const filterButtons = document.querySelectorAll(".filter-btn");

let currentFilter = "all";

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

function displayUsers(users) {
    userTbody.innerHTML = "";

    if (users.length === 0) {
        emptyRow(userTbody, 6, "No users match this filter.");
        return;
    }

    users.forEach(function (user) {
        let row = document.createElement("tr");

        let idCell = document.createElement("td");
        idCell.textContent = user.id;
        row.appendChild(idCell);

        let nameCell = document.createElement("td");
        nameCell.textContent = user.full_name;
        row.appendChild(nameCell);

        let emailCell = document.createElement("td");
        emailCell.textContent = user.email;
        row.appendChild(emailCell);

        let roleCell = document.createElement("td");
        roleCell.textContent = user.role;
        roleCell.style.textTransform = "capitalize";
        row.appendChild(roleCell);

        let statusCell = document.createElement("td");
        let statusSpan = document.createElement("span");
        statusSpan.className = "status-" + user.status;
        statusSpan.textContent = capitalize(user.status);
        statusCell.appendChild(statusSpan);
        row.appendChild(statusCell);

        let actionCell = document.createElement("td");

        if (user.status === "active" || user.status === "pending") {
            actionCell.appendChild(makeButton("Suspend", "action-btn reject-btn small-btn", function () {
                if (confirm("Do you want to suspend this user?")) {
                    sendAction("admin/users/suspend", user.id);
                }
            }));
        } else {
            actionCell.appendChild(makeButton("Reactivate", "action-btn approve-btn small-btn", function () {
                sendAction("admin/users/reactivate", user.id);
            }));
        }

        actionCell.appendChild(makeButton("Delete", "action-btn danger-btn small-btn", function () {
            if (confirm("Do you want to delete this user permanently?")) {
                sendAction("admin/users/delete", user.id);
            }
        }));

        row.appendChild(actionCell);
        userTbody.appendChild(row);
    });
}

function displayApplications(applications) {
    appTbody.innerHTML = "";

    if (applications.length === 0) {
        emptyRow(appTbody, 5, "No applications yet.");
        return;
    }

    applications.forEach(function (app) {
        let row = document.createElement("tr");

        let nameCell = document.createElement("td");
        nameCell.textContent = app.applicant;
        row.appendChild(nameCell);

        let emailCell = document.createElement("td");
        emailCell.textContent = app.email;
        row.appendChild(emailCell);

        let messageCell = document.createElement("td");
        messageCell.textContent = app.message;
        row.appendChild(messageCell);

        let statusCell = document.createElement("td");
        let statusSpan = document.createElement("span");
        statusSpan.className = "status-" + app.status;
        statusSpan.textContent = capitalize(app.status);
        statusCell.appendChild(statusSpan);
        row.appendChild(statusCell);

        let actionCell = document.createElement("td");

        if (app.status === "pending") {
            actionCell.appendChild(makeButton("Approve", "action-btn approve-btn", function () {
                sendAction("admin/users/approve", app.id);
            }));
            actionCell.appendChild(makeButton("Reject", "action-btn reject-btn", function () {
                if (confirm("Do you want to reject this application?")) {
                    sendAction("admin/users/reject", app.id);
                }
            }));
        } else {
            let span = document.createElement("span");
            span.textContent = "Resolved";
            span.style.color = "#9CA3AF";
            span.style.fontSize = "0.85rem";
            actionCell.appendChild(span);
        }

        row.appendChild(actionCell);
        appTbody.appendChild(row);
    });
}

function showData(data) {
    displayUsers(data.users);
    displayApplications(data.applications);
}

function sendAction(route, id) {
    const formData = new FormData();
    formData.append("id", id);
    formData.append("filter", currentFilter);

    sendAjax("POST", ROUTE_URL + route, formData, function (data) {
        alert(data.message);
        if (data.success) {
            showData(data);
        }
    });
}

function loadUsers() {
    sendAjax("GET", ROUTE_URL + "admin/users/data&filter=" + currentFilter, null, function (data) {
        if (!data.success) {
            alert(data.message);
            return;
        }
        showData(data);
    });
}

filterButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        filterButtons.forEach(function (btn) {
            btn.classList.remove("active-filter");
        });
        button.classList.add("active-filter");
        currentFilter = button.getAttribute("data-filter");
        loadUsers();
    });
});

loadUsers();
