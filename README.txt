Tasty Egypt - Food & Recipes Website
Grade 3 Programming Project (PHP + MySQL + Bootstrap)
Student: Mostafa Elhadad
=====================================================

HOW TO RUN (XAMPP)
1. Copy this folder to:  C:\xampp\htdocs\G3_Project_Mostafa
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin -> Import -> choose database.sql -> Go.
   (This creates the database "recipes_db" with 3 tables and sample data.)
   If the database was imported before image support was added, import image_migration.sql once.
4. Open the website:  http://localhost/G3_Project_Mostafa/
5. Open the admin section: http://localhost/G3_Project_Mostafa/admin/

NOTE: Bootstrap and Bootstrap Icons are loaded from a CDN, so the browser needs internet.
NOTE: The admin section has no login. Use it locally only - do not publish it online.
NOTE: comments.sql is only needed if you already imported an older database.sql
      without the comments table (it adds that table without touching your data).

FEATURES
- Public: homepage, category filter, post details, comments (visible after approval)
- Admin (sidebar layout): categories (add / edit / delete), posts (add / edit / delete),
         comments (approve / reject / delete)

FILES
index.php               Homepage (published posts + category filter)
post.php                Post details page + comments form
config.php              PDO database connection + helper functions
includes/               header.php (site navbar + admin sidebar) and footer.php
assets/style.css        Colors, admin sidebar layout and custom styling
images/                 Recipe photos; admin uploads are saved in images/uploads/
admin/index.php         Admin dashboard
admin/categories.php    Add + view categories (Edit / Delete buttons)
admin/edit_category.php Edit a category
admin/delete_category.php Delete a category (POST only, blocked if it has posts)
admin/add_post.php      Form to add a post
admin/edit_post.php     Edit a post
admin/posts.php         View all posts (Edit / Delete buttons)
admin/delete_post.php   Delete a post (POST only, after confirmation)
admin/comments.php      View comments, filter by status
admin/comment_action.php Approve / reject / delete a comment (POST only)
database.sql            Full database: structure + sample data
comments.sql            Adds only the comments table (for an existing database)
Project_Report.pdf      Short project report
Evidence/               Screenshots
