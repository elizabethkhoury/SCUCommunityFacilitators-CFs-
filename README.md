# SCU Community Facilitators

CSEN 161 Group 1: Amita Gowda, Elizabeth Khoury, Sarayu Unnam

A website for SCU residence hall students to meet their CFs, find who to call, see hall events, and report damage. Built with HTML, CSS, JavaScript, PHP, and MySQL. No frameworks used.

## How to run it (XAMPP)
1. Put this folder in `xampp/htdocs`.
2. Start Apache and MySQL in the XAMPP control panel.
3. In phpMyAdmin, import the files in `sql/` in number order (`1_halls.sql` makes the database).
4. Copy `config.example.php` and name the copy `config.php`.
5. Go to `localhost/SCUCommunityFacilitators-CFs-` and create an account.

## Who owns what
- **Amita (branch: amita):** log in, sign up, log out, All Halls, My Account, hall home pages, leadership, `includes/auth.php`, `includes/hcaptcha.php`
- **Elizabeth (branch: elizabeth):** database connection, shared header/footer, halls, Meet the CFs, Who Do I Call?, Resources + damage report, `style.css`
- **Sarayu (branch: sarayu):** events pages, CF event manager, JSON/XML feeds, event log

## Rules
- Only edit your own files. Ask before changing someone else's.
- Add new CSS only at the bottom of `style.css`, under a comment with your name.
- Never commit `config.php`.