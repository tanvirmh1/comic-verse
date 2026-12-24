ComicVerse - AJAX and JSON Search Feature

What was added:
- search.php: a PHP endpoint that receives the search term through the q parameter and returns matching series as JSON.
- app.js: setupSearch() now uses the JavaScript fetch() API (AJAX) to call search.php without refreshing the page. It reads the JSON response with response.json() and displays the results.
- styles.css: styles the search results dropdown.

How to test:
1. Run the project through a PHP server (for example, XAMPP Apache). Do not open the PHP files directly with file://.
2. Open the ComicVerse website.
3. Type a title or genre in the Search series box and press Enter.
4. Matching results appear below the search box. Click a result to open its series page.

Example endpoint:
search.php?q=eleceed

The endpoint returns JSON containing success, query, count, and results fields.
