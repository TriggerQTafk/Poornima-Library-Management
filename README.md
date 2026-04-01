# Poornima Digital Library
## Setup Instructions

### Step 1 — Install XAMPP
Download and install XAMPP from https://www.apachefriends.org/

### Step 2 — Copy Project Files
Copy the entire `poornima_library` folder to:
```
C:\xampp\htdocs\poornima_library\
```

### Step 3 — Setup Database
1. Start XAMPP (Apache + MySQL)
2. Open browser → http://localhost/phpmyadmin
3. Click "Import" tab
4. Choose file: `setup_database.sql`
5. Click "Go"

### Step 4 — Open the App
http://localhost/poornima_library/

### Demo Login Accounts
| Username | Password | Role    |
|----------|----------|---------|
| admin    | pu123    | Admin   |
| student1 | pu123    | Student |
| student2 | pu123    | Student |

### File Structure
```
poornima_library/
  index.php          ← Login page
  setup_database.sql ← Run this in phpMyAdmin first!
  includes/
    config.php       ← Database config
  api/
    login.php        ← Login API
    logout.php       ← Logout
    register.php     ← Register API
    books.php        ← Books API
    requests.php     ← Borrow requests API
  pages/
    catalog.php      ← Browse books
    my-books.php     ← My requests
    ai-rec.php       ← AI recommendations
    reading-timer.php← Pomodoro timer
    leaderboard.php  ← XP leaderboard
    seat-booking.php ← Book a seat
    admin-panel.php  ← Admin controls
    quiz.php         ← Book quiz
    notes.php        ← My notes
    noise.php        ← Focus music
    player.html      ← Lo-Fi player (opens in new tab)
    due-dates.php    ← Due date tracker
    scan.php         ← Scan & find
    wishlist.php     ← Wishlist
    study-groups.php ← Study groups
    review-wall.php  ← Book reviews
    buddy.php        ← Study buddy finder
    events.php       ← Library events
    summary.php      ← Book summarizer
    goals.php        ← Reading goals
    mood-journal.php ← Mood journal
    logout.php       ← Logout handler
```
