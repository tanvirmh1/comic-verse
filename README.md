# ComicVerse

One PHP MVC project with one database: public reading site, publisher panel and admin panel.

## Run it (XAMPP, PHP 8.0 or newer)
1. Copy the `comicverse` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `database/comicverse.sql`. **This drops any existing `comicverse_db`**, so export it first if you need its data.
4. Open http://localhost/comicverse/

To keep an existing `comicverse_db`, skip step 3 and import `database/add_comments.sql` instead.

MySQL settings are at the top of `config/config.php`.

## Demo logins (password for all: comic123)
| Role | Username |
|---|---|
| Admin | admin |
| Publisher | umbrella |
| Reader | rafi420 |

## Structure
    index.php          front controller, every route is listed here
    config/            settings and database connection
    app/Controllers/   request handling
    app/Models/        all SQL
    app/Views/         site, auth, publisher, admin
    app/Core/          base model, auth, helpers, uploads
    database/          comicverse.sql
    public/            CSS, JS, images, uploads

## Flow
A reader registers and can apply to publish. The admin approves. The publisher creates a series,
which the admin approves, and uploads chapters. Logged-in readers comment under a chapter and the publisher replies. A series appears publicly once it is approved and
has a released chapter.

## Limits
- Publisher analytics is a sample screen.
- Comments can be posted and replied to, but not edited or deleted from the site.
- Admin reports are sample data; readers have no "report" button yet.
- Approval covers the series. Chapters added to an approved series go live without a review.
- Large uploads need higher `upload_max_filesize`, `post_max_size` and `max_file_uploads` in php.ini
  (PHP's default is 20 files per upload).
