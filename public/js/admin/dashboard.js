const BASE_URL = document.body.dataset.baseUrl || "/";
const ROUTE_URL = document.body.dataset.routeUrl || (BASE_URL + "index.php?route=");

const statUsers = document.getElementById("stat-users");
const statSeries = document.getElementById("stat-series");
const statPending = document.getElementById("stat-pending");
const statReports = document.getElementById("stat-reports");
const pendingAppsBody = document.getElementById("pending-apps-body");
const activityList = document.getElementById("activity-list");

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

function showData(data) {
    statUsers.textContent = data.stats.users;
    statSeries.textContent = data.stats.series;
    statPending.textContent = data.stats.pending;
    statReports.textContent = data.stats.reports;
    displayPendingApps(data.applications);
    displayActivity(data.activity);
}

function displayPendingApps(applications) {
    pendingAppsBody.innerHTML = "";

    if (applications.length === 0) {
        emptyRow(pendingAppsBody, 5, "No pending applications.");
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
        statusSpan.className = "status-pending";
        statusSpan.textContent = "Pending";
        statusCell.appendChild(statusSpan);
        row.appendChild(statusCell);

        let actionCell = document.createElement("td");
        actionCell.appendChild(makeButton("Approve", "action-btn approve-btn", function () {
            sendDecision("admin/dashboard/approve", app.id);
        }));
        actionCell.appendChild(makeButton("Reject", "action-btn reject-btn", function () {
            if (confirm("Do you want to reject this application?")) {
                sendDecision("admin/dashboard/reject", app.id);
            }
        }));
        row.appendChild(actionCell);

        pendingAppsBody.appendChild(row);
    });
}

function displayActivity(items) {
    activityList.innerHTML = "";

    if (items.length === 0) {
        let li = document.createElement("li");
        li.textContent = "No recent activity available.";
        li.style.color = "#9CA3AF";
        activityList.appendChild(li);
        return;
    }

    items.forEach(function (text) {
        let li = document.createElement("li");
        li.textContent = text;
        activityList.appendChild(li);
    });
}

function sendDecision(route, id) {
    const formData = new FormData();
    formData.append("id", id);

    sendAjax("POST", ROUTE_URL + route, formData, function (data) {
        if (!data.success) {
            alert(data.message);
            return;
        }
        alert(data.message);
        showData(data);
    });
}

function loadDashboard() {
    sendAjax("GET", ROUTE_URL + "admin/dashboard/data", null, function (data) {
        if (!data.success) {
            alert(data.message);
            return;
        }
        showData(data);
    });
}

loadDashboard();
