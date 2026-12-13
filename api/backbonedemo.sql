-- The demo's starting data (SQLite). The original was a MySQL dump.

DROP TABLE IF EXISTS item;
CREATE TABLE item (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name VARCHAR(15) NOT NULL,
  description VARCHAR(55) NOT NULL,
  quantity INTEGER NOT NULL
);

INSERT INTO item (id, name, description, quantity) VALUES
(1, 'Paper', 'It''s Paper Yo!', 13),
(2, 'Pens', 'Pens to write with', 25),
(3, 'Pencils', 'Pencils to write with', 6),
(4, 'Markers', 'Markers for dry erase board', 11),
(5, 'Paper Clips', 'Office Max Paper Clips', 56),
(6, 'Staples', 'Stanley Staples', 78),
(7, 'Post-it', 'Post-it notes colored', 9);

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username VARCHAR(20) NOT NULL UNIQUE COLLATE NOCASE,
  password VARCHAR(255) NOT NULL
);

DROP TABLE IF EXISTS login_attempt;
CREATE TABLE login_attempt (
  attempt_key VARCHAR(100) NOT NULL,
  attempted_at INTEGER NOT NULL
);
