const BASE_URL = document.body.dataset.baseUrl || "/";
const ROUTE_URL = document.body.dataset.routeUrl || (BASE_URL + "index.php?route=");

const pendingTbody = document.getElementById("pending-tbody");
const allTbody = document.getElementById("all-tbody");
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

function displayPending(comics) {
    pendingTbody.innerHTML = "";

    if (comics.length === 0) {
        emptyRow(pendingTbody, 7, "No pending content.");
        return;
    }

    comics.forEach(function (comic) {
        let row = document.createElement("tr");

        let idCell = document.createElement("td");
        idCell.textContent = comic.id;
        row.appendChild(idCell);

        let titleCell = document.createElement("td");
        titleCell.textContent = comic.title;
        row.appendChild(titleCell);

        let publisherCell = document.createElement("td");
        publisherCell.textContent = comic.publisher;
        row.appendChild(publisherCell);

        let typeCell = document.createElement("td");
        typeCell.textContent = comic.type;
        typeCell.className = "type-cell";
        row.appendChild(typeCell);

        let chaptersCell = document.createElement("td");
        chaptersCell.textContent = comic.chapters;
        row.appendChild(chaptersCell);

        let statusCell = document.createElement("td");
        let statusSpan = document.createElement("span");
        statusSpan.className = "status-pending";
        statusSpan.textContent = "Pending";
        statusCell.appendChild(statusSpan);
        row.appendChild(statusCell);

        let actionCell = document.createElement("td");
        actionCell.appendChild(makeButton("Approve", "action-btn approve-btn small-btn", function () {
            sendAction("admin/content/approve", comic.id);
        }));
        actionCell.appendChild(makeButton("Reject", "action-btn reject-btn small-btn", function () {
            if (confirm("Do you want to reject this content?")) {
                sendAction("admin/content/reject", comic.id);
            }
        }));
        row.appendChild(actionCell);

        pendingTbody.appendChild(row);
    });
}

function displayAll(comics) {
    allTbody.innerHTML = "";

    if (comics.length === 0) {
        emptyRow(allTbody, 7, "No series yet.");
        return;
    }

    comics.forEach(function (comic) {
        let row = document.createElement("tr");

        let idCell = document.createElement("td");
        idCell.textContent = comic.id;
        row.appendChild(idCell);

        let titleCell = document.createElement("td");
        titleCell.textContent = comic.title;
        row.appendChild(titleCell);

        let publisherCell = document.createElement("td");
        publisherCell.textContent = comic.publisher;
        row.appendChild(publisherCell);

        let typeCell = document.createElement("td");
        typeCell.textContent = comic.type;
        typeCell.className = "type-cell";
        row.appendChild(typeCell);

        let chaptersCell = document.createElement("td");
        chaptersCell.textContent = comic.chapters;
        row.appendChild(chaptersCell);

        let statusCell = document.createElement("td");
        let statusSpan = document.createElement("span");
        statusSpan.className = "status-" + comic.status;
        statusSpan.textContent = capitalize(comic.status);
        statusCell.appendChild(statusSpan);
        row.appendChild(statusCell);

        let actionCell = document.createElement("td");
        actionCell.appendChild(makeButton("Delete", "action-btn danger-btn small-btn", function () {
            if (confirm("Do you want to delete this series permanently?")) {
                sendAction("admin/content/delete", comic.id);
            }
        }));
        row.appendChild(actionCell);

        allTbody.appendChild(row);
    });
}

function showData(data) {
    displayPending(data.pending);
    displayAll(data.comics);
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

function loadContent() {
    sendAjax("GET", ROUTE_URL + "admin/content/data&filter=" + currentFilter, null, function (data) {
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
        loadContent();
    });
});

loadContent();
