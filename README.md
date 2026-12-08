# EventHub

A web platform for college club events. Club heads publish and manage events; students sign up, browse events and register for them.

**Live:** https://eventhub-v1ra.onrender.com (free Render instance, so the first visit after a quiet spell takes about a minute to wake up)

![EventHub home page](docs/home.jpg)

## Features

**Students**
- Sign up and log in (passwords hashed with bcrypt)
- Browse upcoming events, search them and register with one click (duplicate registrations are blocked)
- See which clubs are posting and how many events each has coming up
- See the events they've registered for
- Profile page with photo upload
- Contact form

**Club heads**
- Invite-only sign-up
- Create events (name, description, venue, date, time)
- Delete their own club's events
- See their events with sign-up counts, who registered for their own club's events, and contact messages

## Tech stack

PHP 8.1, MySQL 8, plain HTML and CSS (one shared layout in `inc/layout.php` and one stylesheet in `assets/site.css`), Docker (Apache). Hosted on Render with a TiDB Cloud (MySQL-compatible) database.

## Run locally

Requires Docker.

```bash
cp .env.example .env      # then edit the passwords and invite code
docker compose up --build
```

Open http://localhost:8080. On every start, the container runs `docker/init-db.php`, which creates any missing tables from `db/schema.sql`. It's safe to repeat.

## Deploy (free)

The repo includes a Render Blueprint (`render.yaml`):

1. Create a free **TiDB Cloud Starter** cluster (MySQL-compatible) and copy its host, user and password.
2. On Render, go to **New → Blueprint**, pick this repo, and paste those three values. The port (4000), database name, TLS setting and a random club-head invite code are filled in for you.

Cloud MySQL hosts require encrypted connections. `MYSQL_SSL=true` turns on TLS, with the server certificate checked against the system's trusted certificate authorities.

Note: on Render's free plan the disk is reset on every deploy and restart, so uploaded profile photos don't last. Permanent photos would need object storage such as S3 or Cloudinary.

## Project structure

```
index.php, login.php, registration.php     public pages and student auth
index2.php, events.php, registered_events.php, profile.php   student area
login2.php, signup.php, index4.php, events2.php, view_contacts.php   club-head area
insert_event.php, process_delete_event.php, register_event.php, upload_photo.php, submit_contact.php   form handlers
database.php       shared DB connection (reads environment variables, optional TLS)
db/schema.sql      database schema
docker/            container start-up: creates tables, then starts Apache on $PORT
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
