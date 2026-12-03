DROP TABLE IF EXISTS entries;
--> statement-breakpoint
CREATE TABLE criteria (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  weight REAL NOT NULL DEFAULT 0,
  attribute TEXT NOT NULL DEFAULT 'benefit',
  description TEXT NOT NULL DEFAULT '',
  created_at INTEGER NOT NULL
);
--> statement-breakpoint
CREATE TABLE alternatives (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  description TEXT NOT NULL DEFAULT '',
  created_at INTEGER NOT NULL
);
--> statement-breakpoint
CREATE TABLE scores (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  alternative_id INTEGER NOT NULL REFERENCES alternatives(id),
  criterion_id INTEGER NOT NULL REFERENCES criteria(id),
  value REAL NOT NULL DEFAULT 0
);
--> statement-breakpoint
CREATE UNIQUE INDEX scores_alt_crit_unique ON scores (alternative_id, criterion_id);
