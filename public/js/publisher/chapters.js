var dragged = null;

document.querySelectorAll(".page-item").forEach(function (item) {
  item.addEventListener("dragstart", function () { dragged = item; });
  item.addEventListener("dragover", function (event) {
    event.preventDefault();
    if (!dragged || dragged === item || dragged.parentNode !== item.parentNode) return;
    var all = Array.from(item.parentNode.children);
    if (all.indexOf(dragged) < all.indexOf(item)) item.after(dragged);
    else item.before(dragged);
  });
});

document.querySelectorAll(".page-order").forEach(function (input) {
  input.form.addEventListener("submit", function () {
    var items = input.closest(".card").querySelectorAll(".page-item");
    input.value = Array.from(items, function (i) { return i.dataset.id; }).join(",");
  });
});
