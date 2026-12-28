  <footer class="site-footer">© 2026 ComicVerse · Your next adventure starts here.</footer>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script>
    window.ROUTE_URL = <?= json_encode(ROUTE_URL, JSON_HEX_TAG) ?>;
    window.COMICVERSE_PAGE = <?= json_encode($page) ?>;
    window.COMICVERSE_COMICS = <?= json_encode($catalog, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    window.COMICVERSE_CHAPTER = <?= json_encode($chapterData, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  </script>
  <script src="<?= BASE_URL ?>public/js/site.js"></script>
</body>
</html>
