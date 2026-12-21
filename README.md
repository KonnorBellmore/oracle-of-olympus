# The Oracle of Olympus
CSC356 — Final Project

A Greek mythology personality quiz. Answer eight questions, get a deity match,
and explore the six Greek deities in a database-driven directory.

## Run locally (Windows / XAMPP)
1. Extract the ZIP. Copy the entire oracle_of_olympus folder to
   C:\xampp\htdocs\ (the resulting path is C:\xampp\htdocs\oracle_of_olympus\home.php).
2. Open XAMPP Control Panel. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin/ in the browser.
4. Click Import at the server level, choose database.sql from the project folder,
   and click Import (or Go). The script creates oracle_of_olympus and seeds six deities.
5. Open http://localhost/oracle_of_olympus/home.php .
   If Apache uses a different port, include that port in the URL.
6. Open the folder in VS Code using File > Open Folder.
   The provided database connection assumes local XAMPP defaults: 127.0.0.1,
   port 3306, root, blank password. If yours differ, change includes/dbcon.php
   locally. Never publish a real database password to GitHub.

The included jQuery 3.6.1 distribution works without an internet connection.
Its license notice is retained. The application does not need React, npm,
a paid hosting service, or an external API. GitHub stores the source only;
GitHub Pages cannot execute PHP.

## File map
- home.php: home page and menu
- quiz.php: reads JSON questions and builds an HTML POST form
- results.php: scores answers and retrieves the matching MySQL record
- pantheon.php: queries MySQL and displays all six records
- includes/menu.php and footer.php: shared navigation and footer
- includes/questions.php: loads JSON quiz questions
- includes/score.php: PHP scoring and server-side answer validation
- includes/dbcon.php: PDO connection
- data/questions.json: eight quiz questions and their scoring keys
- js/quiz.js: live answer count and progress indicator
- js/pantheon.js: commented jQuery expand/collapse feature
- js/jquery.min.js: third-party jQuery library
- css/style.css: shared responsive appearance
- database.sql: database setup with six seed records

## How the quiz works
Each answer awards one point to its associated deity. The highest score wins.
If multiple deities tie, the first answer associated with any tied deity wins.
The quiz is entertainment, not a validated personality assessment.

## Testing strategy (perform these tests and record actual results)
| Type | Action | Expected result |
| --- | --- | --- |
| Reliability | Refresh the Pantheon several times | Six cards appear, with no duplicate records |
| Reliability | Click Reveal details, then Hide details | The selected card expands and collapses; other cards do not change |
| Reliability | Open results.php directly | Browser redirects to quiz.php |
| Accuracy | Use the Zeus path below | Result is Zeus |
| Accuracy | Use the Hades path below | Result is Hades |
| Accuracy | Compare the Zeus card to the deities table in phpMyAdmin | Name, domain, and qualities match |
| UI | Try to submit without answering all questions | Browser requires unanswered questions |
| UI | Select a response for every question | Progress increases to 8 of 8 |
| UI | Use Home, Consult the Oracle, and The Pantheon menu links | Each destination opens |
| UI | Resize browser to phone width | Cards stack and navigation stays readable |
| UI | Ask a friend/family member to try the quiz | They can complete it without instructions; record actual feedback |

Zeus path (Q1 through Q8):
Leadership; In the mountains; Make a careful plan; Making a meaningful impact;
A compass for exploring; The person who takes charge; A powerful thunderstorm;
Standing up for what is right.

Hades path (Q1 through Q8):
Wisdom; In a library; Stay calm and think privately; Finding inner peace;
An ancient book of secrets; The quiet observer; The silence of the night;
Remaining loyal to my values.

Optional command-line scoring test, if PHP is available on PATH:
    php tests/score_test.php
Or on Windows:
    C:\xampp\php\php.exe tests\score_test.php

## Submission
1. Run the tests above. Capture screenshots or include live testing in the video.
2. Upload the entire source folder contents to your Oracle of Olympus GitHub repository,
   including subfolders and database.sql. Do not upload real passwords.
3. Record a video of 5 minutes or less:
   - 0:00–0:30: Home and purpose of app.
   - 0:30–1:45: Quiz progress, incomplete form check, choose Zeus path and show result.
   - 1:45–2:30: Pantheon, reveal/hide details, refresh.
   - 2:30–3:15: Show phpMyAdmin table and compare a record to the page.
   - 3:15–4:10: Show JSON, PHP scoring, and commented jQuery in VS Code.
   - 4:10–4:45: Show narrow layout and/or another documented test.
4. Submit your own video and actual GitHub repository URL in Canvas.
5. Check whether the instructor accepts the Olympus version of the jQuery feature
   if Assignment 5.1 was submitted with a different project theme.
