# EventHub

A web platform for college club events. Club heads publish and manage events; students sign up, browse events and register for them.

![EventHub home page](docs/home.jpg)

## Features

**Students**
- Sign up and log in (passwords hashed with bcrypt)
- Browse all events and register with one click (duplicate registrations are blocked)
- See the events they've registered for
- Profile page with photo upload
- Contact form

**Club heads**
- Invite-only sign-up
- Create events (name, description, venue, date, time)
- Delete their own club's events
- View their events, registrations and contact messages

## Tech stack

PHP 8.1 · MySQL 8 · HTML/CSS/JavaScript · Bootstrap · SweetAlert2 · Docker (Apache) · deployable to Railway / Render

## Run locally

Requires Docker.

```bash
cp .env.example .env      # then edit the passwords and invite code
docker compose up --build
```

Open http://localhost:8080. The database schema in `db/schema.sql` is loaded automatically on first start.

To deploy on Railway or Render, build the `Dockerfile` and set the variables from `.env.example` in the service's environment settings.

## Project structure

```
index.php, login.php, registration.php     public pages and student auth
index2.php, events.php, registered_events.php, profile.php   student area
login2.php, signup.php, index4.php, events2.php, view_contacts.php   club-head area
insert_event.php, process_delete_event.php, register_event.php, upload_photo.php, submit_contact.php   form handlers
database.php       shared DB connection (reads environment variables)
db/schema.sql      database schema
uploads/           user profile photos (scripts blocked by .htaccess)
```

## Security review

I reviewed the original version of this project and fixed these issues before publishing it. Each fix was verified with requests against a local Docker deployment.

| # | Issue | Risk | Fix |
|---|---|---|---|
| 1 | **Hardcoded database password** in source code | Anyone with the code could log in to the production database | All credentials moved to environment variables (`database.php`, `.env.example`); the public repo starts with a fresh history |
| 2 | **Unrestricted file upload:** file extension taken from the user's file name | Uploading `shell.php` gives remote code execution on the server | Allow-list of image types, content checked with `finfo` + `getimagesize`, 2 MB limit, random file name with a server-chosen extension, and `uploads/.htaccess` blocks script execution as a second layer |
| 3 | **Broken access control:** delete-event, create-event, contact-messages and registrations pages had no login check | Anyone could delete any event or read users' personal messages | Pages require a club-head session; delete only matches events where `club_name` is the logged-in club (prevents IDOR) |
| 4 | **Open club-head sign-up** | Any visitor could become a club head | Sign-up requires an invite code from `CLUB_HEAD_INVITE_CODE` (compared with `hash_equals`) |
| 5 | **SQL injection risk** in the contact form (string-built query) | Data theft or modification | Prepared statement with bound parameters |
| 6 | **Stored XSS:** user input printed without escaping | Attacker's script runs in a club head's browser | `htmlspecialchars` on all output, `json_encode` for values placed in JavaScript |
| 7 | **User enumeration** on login ("Email not found" vs "Password does not match") | Attackers can confirm which emails have accounts | One generic message: "Invalid email or password" |
| 8 | **Session fixation** and incomplete logout | Session hijacking | `session_regenerate_id(true)` on login; logout clears the session data and cookie |
| 9 | **Error messages leaked SQL and database details** | Helps attackers map the database | Generic messages for users; details go to the server log |
| 10 | **Personal data committed** (database dump with a user's email and password hash, an uploaded photo) | Privacy leak | Removed; replaced by a schema-only `db/schema.sql` |

Also: PHP version hidden from response headers (`expose_php = Off`) and Apache directory listing disabled for uploads.

**Not yet done (next steps):** CSRF tokens on forms, login rate limiting, and merging the two separate login systems into one with roles.

## License

MIT
