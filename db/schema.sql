-- EventHub database schema (MySQL 8)

CREATE TABLE IF NOT EXISTS users (
  id                  INT AUTO_INCREMENT PRIMARY KEY,
  name                VARCHAR(100) NOT NULL,
  email               VARCHAR(100) NOT NULL UNIQUE,
  registration_number VARCHAR(50)  NOT NULL,
  phone_number        VARCHAR(15)  NOT NULL,
  username            VARCHAR(50)  NOT NULL UNIQUE,
  password            VARCHAR(255) NOT NULL,        -- bcrypt hash
  profile_photo       VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS club_heads (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,                 -- bcrypt hash
  email      VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS event_registrations (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  event_name        VARCHAR(255) NOT NULL,
  event_description TEXT NOT NULL,
  venue             VARCHAR(255) NOT NULL,
  event_date        DATE NOT NULL,
  event_time        TIME NOT NULL,
  club_name         VARCHAR(255) NOT NULL,
  INDEX idx_club (club_name)
);

CREATE TABLE IF NOT EXISTS registered_events (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  user_email        VARCHAR(255) NOT NULL,
  event_id          INT NOT NULL,
  registration_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  event_name        VARCHAR(255) NULL,
  UNIQUE KEY uniq_user_event (user_email, event_id),
  CONSTRAINT fk_event_id FOREIGN KEY (event_id)
    REFERENCES event_registrations (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_email   VARCHAR(100) NOT NULL DEFAULT '',
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) NOT NULL,
  message      TEXT NOT NULL,
  submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
