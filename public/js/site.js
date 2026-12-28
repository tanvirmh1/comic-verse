// Catalogue comes from the database (see SiteController). Publisher text is escaped
// here because the functions below build HTML strings.
function escapeHtml(text) {
  return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
}

var comics = window.COMICVERSE_COMICS.map(function (c) {
  ["title", "description", "rating", "type", "status", "cover"].forEach(function (key) {
    c[key] = escapeHtml(c[key]);
  });
  c.genres = c.genres.map(escapeHtml);
  return c;
});

function pageUrl(route, params) {
  var url = window.ROUTE_URL + route;
  for (var key in params) {
    url += "&" + key + "=" + encodeURIComponent(params[key]);
  }
  return url;
}

function getElement(id) {
  return document.getElementById(id);
}

function getComicId() {
  var parts = window.location.search.substring(1).split("&");
  var i;
  for (i = 0; i < parts.length; i++) {
    if (parts[i].indexOf("id=") == 0) {
      // Turns %20 back into a space.
      return decodeURIComponent(parts[i].substring(3).replace(/\+/g, " "));
    }
  }
  return "";
}

function getChapterNumber() {
  var parts = window.location.search.substring(1).split("&");
  var i;
  for (i = 0; i < parts.length; i++) {
    if (parts[i].indexOf("chapter=") == 0) {
      return parts[i].substring(8);
    }
  }
  return "1";
}

function findComic(id) {
  var i;
  for (i = 0; i < comics.length; i++) {
    if (comics[i].id == id) {
      return comics[i];
    }
  }
  return comics[0];
}

function makeComicCard(comic) {
  var card = '<a class="comic-card" href="' + pageUrl("series", { id: comic.id }) + '">';
  card +=
    '<div class="comic-cover cover-art"><img src="' +
    comic.cover +
    '" alt=""></div>';
  card += '<h3 class="comic-title">' + comic.title + "</h3>";
  card += '<span class="comic-subtitle">Ch. ' + comic.chapter + "</span>";
  card += "</a>";
  return card;
}

function showHomePage() {
  var popularGrid = getElement("popularGrid");
  var updatesGrid = getElement("updatesGrid");
  var popularText = "";
  var updateText = "";
  var i;

  if (popularGrid != null) {
    var popular = comics.slice().sort(function (a, b) {
      return (parseFloat(b.rating) || 0) - (parseFloat(a.rating) || 0);
    });
    for (i = 0; i < popular.length; i++) {
      popularText += makeComicCard(popular[i]);
    }
    popularGrid.innerHTML = popularText;
  }

  if (updatesGrid != null) {
    for (i = 0; i < Math.min(4, comics.length); i++) {
      updateText +=
        '<a class="update-card" href="' + pageUrl("series", { id: comics[i].id }) + '">';
      updateText +=
        '<div class="update-cover cover-art"><img src="' +
        comics[i].cover +
        '" alt=""></div>';
      updateText +=
        '<div><h3 class="update-title">' + comics[i].title + "</h3>";
      updateText +=
        '<span class="update-meta">Chapter ' +
        comics[i].chapter +
        "</span></div></a>";
    }
    updatesGrid.innerHTML = updateText;
  }
}

function showDetailsPage() {
  var chapterList = getElement("chapterList");
  if (chapterList == null) {
    return;
  }

  var comic = findComic(getComicId());
  document.title = comic.title + " - ComicVerse";
  getElement("seriesTitle").innerHTML = comic.title;
  getElement("seriesRating").innerHTML = comic.rating;
  getElement("seriesStatus").innerHTML = comic.status;
  getElement("seriesType").innerHTML = comic.type;
  getElement("chapterCount").innerHTML = comic.chapters.length;
  getElement("seriesDescription").innerHTML = comic.description;
  getElement("detailCover").innerHTML =
    '<img src="' + comic.cover + '" alt="">';

  getElement("readFirst").href = pageUrl("reader", { id: comic.id, chapter: comic.chapters[0] });
  getElement("continueReading").innerHTML = "Continue Ch. " + comic.chapter;
  getElement("continueReading").href = pageUrl("reader", { id: comic.id, chapter: comic.chapter });

  var genreText = "";
  var i;
  for (i = 0; i < comic.genres.length; i++) {
    genreText += "<span>" + comic.genres[i] + "</span>";
  }
  getElement("seriesGenres").innerHTML = genreText;

  showChapters(comic, "desc");
  getElement("chapterSort").onchange = function () {
    showChapters(comic, this.value);
  };

  setupBookmark(comic);
}

// AJAX: send a request to PHP without reloading the page.
// If data is given it is sent as JSON with POST, otherwise GET is used.
function sendAjax(url, data, onSuccess) {
  var xhr = new XMLHttpRequest();
  xhr.open(data == null ? "GET" : "POST", url, true);
  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      onSuccess(JSON.parse(xhr.responseText));
    }
  };

  if (data == null) {
    xhr.send();
  } else {
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.send(JSON.stringify(data));
  }
}

function setupBookmark(comic) {
  var button = getElement("bookmarkButton");

  function showState(bookmarked) {
    button.innerHTML = bookmarked ? "♥ Bookmarked" : "♥ Bookmark";
  }

  // When the page opens, ask PHP whether this comic is already saved.
  sendAjax(
    pageUrl("bookmark", { comicId: comic.id }),
    null,
    function (reply) {
      showState(reply.bookmarked);
    },
  );

  button.onclick = function () {
    sendAjax(pageUrl("bookmark"), { comicId: comic.id }, function (reply) {
      if (!reply.loggedIn) {
        showMessage("Please log in to bookmark");
        return;
      }
      showState(reply.bookmarked);
      showMessage(
        reply.bookmarked ? "Added to bookmarks" : "Removed from bookmarks",
      );
    });
  };
}

function showChapters(comic, order) {
  var numbers = comic.chapters.slice();
  if (order == "desc") {
    numbers.reverse();
  }
  getElement("chapterList").innerHTML = numbers
    .map(function (number) {
      return (
        '<a class="chapter-row" href="' + pageUrl("reader", { id: comic.id, chapter: number }) +
        '"><span>Chapter ' + number + '</span><span class="chapter-date"></span></a>'
      );
    })
    .join("");
}

function showReaderPage() {
  var readerPages = getElement("readerPages");
  var data = window.COMICVERSE_CHAPTER;
  if (readerPages == null || data == null) {
    return;
  }

  var comic = findComic(getComicId());
  getElement("readerTitle").innerHTML = comic.title;
  getElement("readerChapter").innerHTML = "Chapter " + data.number;
  getElement("backToSeries").href = pageUrl("series", { id: comic.id });

  var html = data.pages
    .map(function (path) {
      return '<img src="' + escapeHtml(path) + '" alt="">';
    })
    .join("");
  if (data.text) {
    html += '<p style="white-space: pre-wrap; line-height: 1.8">' + escapeHtml(data.text) + "</p>";
  }
  readerPages.innerHTML = html;

  var index = comic.chapters.indexOf(data.number);
  [["previousChapter", index - 1], ["nextChapter", index + 1]].forEach(function (pair) {
    var button = getElement(pair[0]);
    var number = comic.chapters[pair[1]];
    if (number === undefined) {
      button.style.visibility = "hidden";
    } else {
      button.href = pageUrl("reader", { id: comic.id, chapter: number });
    }
  });
}

function showMessage(message) {
  var box = getElement("toast");
  if (box != null) {
    box.innerHTML = message;
    box.className = "toast show";
    setTimeout(function () {
      box.className = "toast";
    }, 2000);
  }
}

function showCollectionPage() {
  var grid = getElement("collectionGrid");
  if (grid == null) {
    return;
  }

  var pageType = window.COMICVERSE_PAGE;
  var selectedGenre = "all";
  var list = [];
  var i;
  var sortSelect = getElement("collectionSort");

  // Keep the homepage "Latest Updates > View all" link working.
  var query = window.location.search;
  if (sortSelect != null && query.indexOf("sort=latest") != -1) {
    sortSelect.value = "latest";
  } else if (sortSelect != null && query.indexOf("sort=popular") != -1) {
    sortSelect.value = "popular";
  }

  for (i = 0; i < comics.length; i++) {
    if (pageType == "novels" && comics[i].type == "Novel") {
      list.push(comics[i]);
    }
    if (pageType == "comics" && comics[i].type == "Comic") {
      list.push(comics[i]);
    }
  }

  drawCollection(list, selectedGenre);

  var filterArea = getElement("collectionFilters");
  if (filterArea != null) {
    filterArea.onclick = function (event) {
      var target = event.target;
      while (target && target != this && !target.getAttribute("data-filter")) {
        target = target.parentNode;
      }

      if (target && target != this && target.getAttribute("data-filter") != null) {
        selectedGenre = target.getAttribute("data-filter");
        var buttons = this.getElementsByTagName("button");
        var j;

        for (j = 0; j < buttons.length; j++) {
          buttons[j].className = "filter-chip";
        }

        target.className = "filter-chip active";
        drawCollection(list, selectedGenre);
      }
    };
  }

  if (sortSelect != null) {
    sortSelect.onchange = function () {
      drawCollection(list, selectedGenre);
    };
  }
}

function drawCollection(list, genre) {
  var grid = getElement("collectionGrid");
  var count = getElement("collectionCount");
  var text = "";
  var total = 0;
  var filtered = [];
  var i;
  var j;

  for (i = 0; i < list.length; i++) {
    var showThis = false;

    if (genre == "all") {
      showThis = true;
    } else {
      for (j = 0; j < list[i].genres.length; j++) {
        if (list[i].genres[j] == genre) {
          showThis = true;
          break;
        }
      }
    }

    if (showThis) {
      filtered.push(list[i]);
    }
  }

  var sortSelect = getElement("collectionSort");
  var sortMode = sortSelect ? sortSelect.value : "popular";

  if (sortMode == "title") {
    filtered.sort(function (a, b) {
      return a.title.localeCompare(b.title);
    });
  } else if (sortMode == "popular") {
    filtered.sort(function (a, b) {
      return parseFloat(b.rating) - parseFloat(a.rating);
    });
  }
  // "latest" keeps the catalogue's existing newest-first order.

  for (i = 0; i < filtered.length; i++) {
    total++;
    text += makeComicCard(filtered[i]);
  }

  if (total == 0) {
    text =
      '<div class="empty-state">No titles found in this category yet.</div>';
  }

  grid.innerHTML = text;
  count.innerHTML = total + " titles found";
}

function showGenresPage() {
  var genreGrid = getElement("genreGrid");
  if (genreGrid == null) {
    return;
  }

  var genres = [
    "Action",
    "Adventure",
    "Fantasy",
    "Romance",
    "Mystery",
    "Sci-Fi",
    "Drama",
    "School",
  ];
  var symbols = ["⚔", "➤", "✦", "♡", "⌕", "◈", "✧", "▤"];
  var text = "";
  var i;
  var j;
  var total;

  for (i = 0; i < genres.length; i++) {
    total = 0;
    for (j = 0; j < comics.length; j++) {
      if (comics[j].genres.indexOf(genres[i]) != -1) {
        total++;
      }
    }
    text +=
      '<button class="genre-card" type="button" data-genre="' +
      genres[i] +
      '">';
    text +=
      "<span><strong>" +
      genres[i] +
      "</strong><span>" +
      total +
      " titles</span></span>";
    text += '<span class="genre-symbol">' + symbols[i] + "</span></button>";
  }
  genreGrid.innerHTML = text;

  genreGrid.onclick = function (event) {
    var genre = event.target.getAttribute("data-genre");
    if (genre == null && event.target.parentNode.getAttribute) {
      genre = event.target.parentNode.getAttribute("data-genre");
    }
    if (genre != null) {
      var resultText = "";
      var k;
      for (k = 0; k < comics.length; k++) {
        if (comics[k].genres.indexOf(genre) != -1) {
          resultText += makeComicCard(comics[k]);
        }
      }
      getElement("genreResultsSection").hidden = false;
      getElement("genreResultsTitle").innerHTML = genre + " titles";
      getElement("genreResults").innerHTML = resultText;
    }
  };
  getElement("clearGenre").onclick = function () {
    getElement("genreResultsSection").hidden = true;
  };
}

// Drop-down list of matching titles while the user types (AJAX + JSON).
function setupSuggestions(form) {
  var input = getElement("searchInput");
  var list = document.createElement("div");
  list.className = "search-suggestions";
  list.hidden = true;
  form.appendChild(list);
  input.setAttribute("autocomplete", "off");

  input.oninput = function () {
    var word = input.value.trim();
    list.hidden = true;
    if (word == "") {
      return;
    }

    sendAjax(
      pageUrl("search", { word: word }),
      null,
      function (results) {
        // Ignore an old reply if the user has typed something else since.
        if (word != input.value.trim()) {
          return;
        }

        list.innerHTML = "";
        var i;
        for (i = 0; i < results.length; i++) {
          var link = document.createElement("a");
          link.href = pageUrl("series", { id: results[i].id });
          link.textContent = results[i].title;
          list.appendChild(link);
        }
        if (results.length == 0) {
          list.textContent = "No matching series found";
        }
        list.hidden = false;
      },
    );
  };

  // Close the list when the user clicks somewhere else.
  document.addEventListener("click", function (event) {
    if (!form.contains(event.target)) {
      list.hidden = true;
    }
  });
}

function setupSearch() {
  var form = getElement("searchForm");
  if (form == null) {
    return;
  }
  setupSuggestions(form);
  form.onsubmit = function (event) {
    event.preventDefault();
    var word = getElement("searchInput").value.toLowerCase();
    var i;
    for (i = 0; i < comics.length; i++) {
      if (comics[i].title.toLowerCase().indexOf(word) != -1) {
        window.location.href = pageUrl("series", { id: comics[i].id });
        return;
      }
    }
    showMessage("No matching series found");
  };
}

function setupMenu() {
  var menuButton = getElement("menuToggle");
  if (menuButton != null) {
    menuButton.onclick = function () {
      var menu = document.querySelector(".main-nav");
      if (menu.className.indexOf("open") == -1) {
        menu.className += " open";
      } else {
        menu.className = "main-nav";
      }
    };
  }
}

window.onload = function () {
  showHomePage();
  showDetailsPage();
  showReaderPage();
  showCollectionPage();
  showGenresPage();
  setupSearch();
  setupMenu();
};
