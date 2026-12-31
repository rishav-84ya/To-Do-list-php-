![Animated illustration of Task list](docs/project-motion.svg)

# PHP task list

A single shared list for adding, reviewing and deleting tasks. The [page handler](add%20task.php) uses bound SQL parameters, escapes task text and redirects after each successful change.

## Run locally

1. Install PHP 8.2 or newer with PDO MySQL. Import [project_1.sql](project_1.sql) into a fresh database.
2. Set DB_DSN, DB_USER and DB_PASSWORD through your local environment. For example, use `mysql:host=127.0.0.1;dbname=tasks;charset=utf8mb4` for DB_DSN.
3. Start `php -S 127.0.0.1:8080` in the repository root and open [the task list](http://127.0.0.1:8080/add%20task.php).

## Quick check

Add a task containing an apostrophe and angle brackets. It should appear once as plain text, including when it is the only row. Refresh the page, then delete the task and confirm it stays deleted.

The list has no per-user accounts. Keep the development server on localhost.

---

<p align="center">
  <a href="https://github.com/rishav-84ya"><img src="https://raw.githubusercontent.com/rishav-84ya/rishav-84ya/main/art/rishav.png" width="54" height="54" alt="Rishav Chaurasiya pixel portrait"></a><br>
  <strong>Rishav Chaurasiya</strong><br>
  <a href="https://github.com/rishav-84ya">GitHub profile · @rishav-84ya</a> &nbsp; · &nbsp; <a href="https://github.com/rishav-84ya/To-Do-list-php-">Repository</a> &nbsp; · &nbsp; <a href="https://github.com/rishav-84ya?tab=repositories">All projects</a>
</p>
