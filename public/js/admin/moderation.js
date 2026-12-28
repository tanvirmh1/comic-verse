const BASE_URL = document.body.dataset.baseUrl || "/";
const ROUTE_URL = document.body.dataset.routeUrl || (BASE_URL + "index.php?route=");

const reportTbody = document.getElementById("report-tbody");
const totalCount = document.getElementById("stat-total");
const pendingCount = document.getElementById("stat-pending");
const resolvedCount = document.getElementById("stat-resolved");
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

function displayReports(reports) {
    reportTbody.innerHTML = "";

    if (reports.length === 0) {
        emptyRow(reportTbody, 7, "No reports match this filter.");
        return;
    }

    reports.forEach(function (report) {
        let row = document.createElement("tr");

        let idCell = document.createElement("td");
        idCell.textContent = report.id;
        row.appendChild(idCell);

        let typeCell = document.createElement("td");
        typeCell.textContent = report.type;
        typeCell.style.textTransform = "capitalize";
        row.appendChild(typeCell);

        let authorCell = document.createElement("td");
        authorCell.textContent = report.author;
        row.appendChild(authorCell);

        let targetCell = document.createElement("td");
        targetCell.textContent = report.target;
        row.appendChild(targetCell);

        let reasonCell = document.createElement("td");
        reasonCell.textContent = report.reason;
        row.appendChild(reasonCell);

        let statusCell = document.createElement("td");
        let statusSpan = document.createElement("span");
        if (report.status === "pending") {
            statusSpan.className = "status-pending";
            statusSpan.textContent = "Pending";
        } else {
            statusSpan.className = "status-approved";
            statusSpan.textContent = "Resolved";
        }
        statusCell.appendChild(statusSpan);
        row.appendChild(statusCell);

        let actionCell = document.createElement("td");

        if (report.status === "pending") {
            actionCell.appendChild(makeButton("Resolve", "action-btn approve-btn small-btn", function () {
                sendAction("admin/moderation/resolve", report.id);
            }));
            actionCell.appendChild(makeButton("Delete", "action-btn danger-btn small-btn", function () {
                if (confirm("Do you want to delete this report?")) {
                    sendAction("admin/moderation/delete", report.id);
                }
            }));
        } else {
            let span = document.createElement("span");
            span.textContent = "No action needed";
            span.style.color = "#9CA3AF";
            span.style.fontSize = "0.85rem";
            actionCell.appendChild(span);
        }

        row.appendChild(actionCell);
        reportTbody.appendChild(row);
    });
}

function showData(data) {
    displayReports(data.reports);
    totalCount.textContent = data.counts.total;
    pendingCount.textContent = data.counts.pending;
    resolvedCount.textContent = data.counts.resolved;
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

function loadReports() {
    sendAjax("GET", ROUTE_URL + "admin/moderation/data&filter=" + currentFilter, null, function (data) {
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
        loadReports();
    });
});

loadReports();
