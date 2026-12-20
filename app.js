var comics = [
  {
    id: "eleceed",
    title: "Eleceed",
    chapter: 1,
    rating: "4.9 (2k)",
    status: "Ongoing",
    type: "Comic",
    genres: ["Action", "Fantasy", "Adventure"],
    comments: 128,
    cover: "images/eleceed/cover.webp",
    description:
      "A kind-hearted young man with extraordinary speed meets a powerful secretive figure. Together, they face dangerous opponents and discover the world of awakened abilities.",
    chapterPages: {
      1: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 41; pageNumber++) {
          pageList.push(
            "images/eleceed/chapter-1/page-" + pageNumber + ".webp",
          );
        }

        return pageList;
      })(),
    },
  },
  {
    id: "reborn-as-a-hatchling",
    title: "Reborn As A Hatchling",
    chapter: 1,
    rating: "9.5 (1.2k)",
    status: "Ongoing",
    type: "Comic",
    genres: ["Action", "Fantasy", "Adventure"],
    comments: 18,
    cover: "images/reborn-as-a-hatchling/cover.webp",
    description:
      "After 999 years of painful endurance, Imugi can't wait to finally become a dragon. But after his death with just one year until ascension, he wakes up to find himself reborn as a hatchling with stubby little legs and a squishable cheek to boot! Having never known kindness, he sets out into a world filled with magic and dragons, and with the love and help from those around him, gradually opens the door to his heart. To become a dragon, he will have to take baby steps... and make friends along the way.",
    chapterPages: {
      1: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 10; pageNumber++) {
          pageList.push(
            "images/reborn-as-a-hatchling/chapter-1/" + pageNumber + ".webp",
          );
        }

        return pageList;
      })(),
      2: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 9; pageNumber++) {
          pageList.push(
            "images/reborn-as-a-hatchling/chapter-2/" + pageNumber + ".webp",
          );
        }

        return pageList;
      })(),
    },
  },
  {
    id: "Solo-Max-Level-Newbie",
    title: "Solo Max-Level Newbie",
    chapter: 1,
    rating: "4.8 (980)",
    status: "Ongoing",
    type: "Comic",
    genres: ["Fantasy", "Mystery"],
    comments: 86,
    cover: "images/Solo-Max-Level-Newbie/cover.webp",
    description:
      "Jinhyuk, a gaming Nutuber, was the only person who saw the ending of the game [Tower of Trials]. However, when the game's popularity declined, it became difficult for him to continue making a living as a gaming Nutuber. Since he already saw the ending of the game, he was about to quit playing. But that day, [Tower of Trials] became reality, and Jinhyuk, who knew about every single thing in the game, took over everything faster than anyone possibly could!",
    chapterPages: {
      1: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 10; pageNumber++) {
          pageList.push(
            "images/Solo-Max-Level-Newbie/chapter-1/" + pageNumber + ".webp",
          );
        }

        return pageList;
      })(),
    },
  },
  {
    id: "Overgeared",
    title: "Overgeared",
    chapter: 1,
    rating: "4.6 (760)",
    status: "Ongoing",
    type: "Comic",
    genres: ["Action", "Adventure"],
    comments: 64,
    cover: "images/Overgeared/cover.webp",
    description:
      "Shin Youngwoo (a.k.a. Greed), an unlucky man in life and a low-level player in the popular VR game “Satisfy,” finds a powerful item that earns him a rare legendary class title: “Pagma’s Successor.” He’s now a skilled blacksmith who can forge unique weapons and equip the game’s most powerful gear. Grid resolves to use his new abilities to achieve fame and fortune, but as his very existence begins to stir up trouble in Satisfy, he realizes that life as a legend may be more than he bargained fo",
    chapterPages: {
      1: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 10; pageNumber++) {
          pageList.push("images/Overgeared/chapter-1/" + pageNumber + ".webp");
        }

        return pageList;
      })(),
    },
  },
  {
    id: "Reincarnation of the Suicidal Battle God",
    title: "Reincarnation of the Suicidal Battle God",
    chapter: 1,
    rating: "4.5 (540)",
    status: "Ongoing",
    type: "Comic",
    genres: ["Sci-Fi", "Action"],
    comments: 42,
    cover: "images/Reincarnation of the Suicidal Battle God/cover.webp",
    description:
      "A time travel action fantasy of the strongest of mankind. “Even if the disgusting gods gave me this chance, an opportunity is still an opportunity. Since they want to end up dead, I will kill them.” The last survivor of mankind, Zephyr. The fight with the demons ended in defeat and the gods gave him a chance to go back 10 years in time. The demons who took everything away from humans and the gods who treated humans as beings for sight-seeing. This time, I will tear them to pieces.",
    chapterPages: {
      1: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 10; pageNumber++) {
          pageList.push(
            "images/Reincarnation of the Suicidal Battle God/chapter-1/" +
              pageNumber +
              ".webp",
          );
        }

        return pageList;
      })(),
    },
  },
  {
    id: "Return of The Frozen Player",
    title: "Return of The Frozen Player",
    chapter: 1,
    rating: "4.9 (2k)",
    status: "Completed",
    type: "Novel",
    genres: ["Romance", "Drama"],
    comments: 210,
    cover: "images/Return of The Frozen Player/cover.webp",
    description:
      "When Seo Junho and his companions sacrificed themselves to defeat the frost queen, they thought they were restoring peace to Earth. But after 25 years of being frozen solid, Junho thaws out only to find that nine more floors appeared in his absence, only one of which has been cleared! As the only one who holds the key to clearing the next floor and defrosting his friends, Junho must step up once again. But has this hero been in hibernation too long to take on the world's fearsome new foes?",
    chapterPages: {
      1: (function () {
        var pageList = [];
        var pageNumber;

        for (pageNumber = 1; pageNumber <= 10; pageNumber++) {
          pageList.push(
            "images/Return of The Frozen Player/chapter-1/" +
              pageNumber +
              ".webp",
          );
        }

        return pageList;
      })(),
    },
  },
];

function getElement(id) {
  return document.getElementById(id);
}

function getComicId() {
  var parts = window.location.search.substring(1).split("&");
  var i;
  for (i = 0; i < parts.length; i++) {
    if (parts[i].indexOf("id=") == 0) {
      return parts[i].substring(3);
    }
  }
  return "eleceed";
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
  var card = '<a class="comic-card" href="series.php?id=' + comic.id + '">';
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
    for (i = 0; i < comics.length; i++) {
      popularText += makeComicCard(comics[i]);
    }
    popularGrid.innerHTML = popularText;
  }

  if (updatesGrid != null) {
    for (i = 0; i < 4; i++) {
      updateText +=
        '<a class="update-card" href="series.php?id=' + comics[i].id + '">';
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
  getElement("chapterCount").innerHTML = comic.chapter;
  getElement("seriesDescription").innerHTML = comic.description;
  getElement("detailCover").innerHTML =
    '<img src="' + comic.cover + '" alt="">';

  getElement("readFirst").href = "reader.php?id=" + comic.id + "&chapter=1";
  getElement("continueReading").innerHTML = "Continue Ch. " + comic.chapter;
  getElement("continueReading").href =
    "reader.php?id=" + comic.id + "&chapter=" + comic.chapter;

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

  getElement("bookmarkButton").onclick = function () {
    if (this.innerHTML == "♥ Bookmark") {
      this.innerHTML = "♥ Bookmarked";
      showMessage("Added to bookmarks");
    } else {
      this.innerHTML = "♥ Bookmark";
      showMessage("Removed from bookmarks");
    }
  };
}

function showChapters(comic, order) {
  var chapterList = getElement("chapterList");
  var chapterText = "";
  var i;
  var chapterNumber;

  for (i = 0; i < comic.chapter; i++) {
    if (order == "desc") {
      chapterNumber = comic.chapter - i;
    } else {
      chapterNumber = i + 1;
    }
    chapterText +=
      '<a class="chapter-row" href="reader.php?id=' +
      comic.id +
      "&chapter=" +
      chapterNumber +
      '">';
    chapterText +=
      "<span>Chapter " +
      chapterNumber +
      '</span><span class="chapter-date"></span></a>';
  }
  chapterList.innerHTML = chapterText;
}

function showReaderPage() {
  var readerPages = getElement("readerPages");
  if (readerPages == null) {
    return;
  }

  var comic = findComic(getComicId());
  var chapter = getChapterNumber();
  var pages = comic.chapterPages[chapter];
  var pageText = "";
  var i;

  getElement("readerTitle").innerHTML = comic.title;
  getElement("readerChapter").innerHTML = "Chapter " + chapter;
  document.title = comic.title + " Chapter " + chapter + " - ComicVerse";
  getElement("backToSeries").href = "series.php?id=" + comic.id;

  if (pages == null) {
    pages = ["images/" + comic.id + "/chapter-" + chapter + "/page-1.webp"];
  }

  for (i = 0; i < pages.length; i++) {
    pageText += '<img src="' + pages[i] + '" alt="">';
  }
  readerPages.innerHTML = pageText;

  var previous = Number(chapter) - 1;
  var next = Number(chapter) + 1;
  var previousButton = getElement("previousChapter");
  var nextButton = getElement("nextChapter");

  if (previous < 1) {
    previousButton.style.visibility = "hidden";
  } else {
    previousButton.href = "reader.php?id=" + comic.id + "&chapter=" + previous;
  }
  if (next > comic.chapter) {
    nextButton.style.visibility = "hidden";
  } else {
    nextButton.href = "reader.php?id=" + comic.id + "&chapter=" + next;
  }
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

function setupSearch() {
  var form = getElement("searchForm");
  if (form == null) {
    return;
  }
  form.onsubmit = function (event) {
    event.preventDefault();
    var word = getElement("searchInput").value.toLowerCase();
    var i;
    for (i = 0; i < comics.length; i++) {
      if (comics[i].title.toLowerCase().indexOf(word) != -1) {
        window.location.href = "series.php?id=" + comics[i].id;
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
  showAccountArea();
  setupRegistration();
  setupLogin();
};

function getSavedUsers() {
  var users = localStorage.getItem("comicverseUsers");
  if (users == null) {
    return [];
  }
  return JSON.parse(users);
}

function showAccountArea() {
  var area = getElement("accountArea");
  if (area == null) {
    return;
  }

  var currentUser = localStorage.getItem("comicverseCurrentUser");
  if (currentUser == null) {
    area.innerHTML =
      '<a class="login-link" href="login.php">Login</a><a class="register-link" href="register.php">Register</a>';
  } else {
    var firstLetter = currentUser.substring(0, 1).toUpperCase();
    area.innerHTML =
      '<div class="account-profile"><span class="user-name" id="accountUsername"></span><span class="avatar" id="accountAvatar"></span><button class="logout-link" id="logoutButton" type="button">Logout</button></div>';
    getElement("accountUsername").textContent = currentUser;
    getElement("accountAvatar").textContent = firstLetter;
    getElement("logoutButton").onclick = function () {
      localStorage.removeItem("comicverseCurrentUser");
      window.location.href = "index.php";
    };
  }
}

function setupRegistration() {
  var form = getElement("registerForm");
  if (form == null) {
    return;
  }

  form.onsubmit = function (event) {
    event.preventDefault();

    var email = getElement("registerEmail").value.trim().toLowerCase();
    var username = getElement("registerUsername").value.trim();
    var password = getElement("registerPassword").value;
    var confirmPassword = getElement("confirmPassword").value;
    var error = getElement("registerError");
    var users = getSavedUsers();
    var i;

    error.textContent = "";

    if (
      email == "" ||
      username == "" ||
      password == "" ||
      confirmPassword == ""
    ) {
      error.textContent = "Please fill in all fields.";
      return;
    }
    if (password.length < 6) {
      error.textContent = "Password must be at least 6 characters.";
      return;
    }
    if (password != confirmPassword) {
      error.textContent = "Passwords do not match.";
      return;
    }
    for (i = 0; i < users.length; i++) {
      if (users[i].email == email) {
        error.textContent = "An account with this email already exists.";
        return;
      }
    }

    users.push({ email: email, username: username, password: password });
    localStorage.setItem("comicverseUsers", JSON.stringify(users));
    localStorage.setItem("comicverseCurrentUser", username);
    window.location.href = "index.php";
  };
}

function setupLogin() {
  var form = getElement("loginForm");
  if (form == null) {
    return;
  }

  form.onsubmit = function (event) {
    event.preventDefault();

    var email = getElement("loginEmail").value.trim().toLowerCase();
    var password = getElement("loginPassword").value;
    var error = getElement("loginError");
    var users = getSavedUsers();
    var i;

    error.textContent = "";
    for (i = 0; i < users.length; i++) {
      if (users[i].email == email && users[i].password == password) {
        localStorage.setItem("comicverseCurrentUser", users[i].username);
        window.location.href = "index.php";
        return;
      }
    }
    error.textContent = "Incorrect email or password.";
  };
}
