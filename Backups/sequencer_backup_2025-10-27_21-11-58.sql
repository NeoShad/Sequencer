-- PostgreSQL Backup
-- Generated: 2025-10-27 21:11:58
-- Database: osinenko_sequencer


-- Table: comments
CREATE TABLE comments (
    id integer NOT NULL DEFAULT nextval('comments_id_seq'::regclass),
    author character varying NOT NULL,
    user_id integer,
    pattern_id integer,
    content character varying NOT NULL
);

-- Data for table: comments
INSERT INTO comments (id, author, user_id, pattern_id, content) VALUES ('3', 'admin', '1', '1', 'As a admin, I say thats good>>>');
INSERT INTO comments (id, author, user_id, pattern_id, content) VALUES ('4', 'YE', '2', '1', 'Thk u mannn <3');


-- Table: default_patterns
CREATE TABLE default_patterns (
    id integer NOT NULL DEFAULT nextval('default_patterns_id_seq'::regclass),
    name character varying NOT NULL,
    pattern_data jsonb NOT NULL,
    description character varying NOT NULL
);

-- No data in table default_patterns

-- Table: patterns
CREATE TABLE patterns (
    id integer NOT NULL DEFAULT nextval('patterns_id_seq'::regclass),
    name character varying NOT NULL,
    author character varying NOT NULL,
    user_id integer,
    pattern_data jsonb NOT NULL,
    description character varying NOT NULL,
    positive integer DEFAULT 0,
    negative integer DEFAULT 0
);

-- Data for table: patterns
INSERT INTO patterns (id, name, author, user_id, pattern_data, description, positive, negative) VALUES ('1', 'On sight', 'YE', '2', '{"bpm": 95, "name": "Sequencer Pattern", "pattern": {"A3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "B3": [false, false, true, true, true, false, false, false, false, true, true, true, false, false, true, false], "B4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "E3": [true, false, false, false, false, false, false, true, false, false, false, false, false, false, false, false], "E4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F3": [false, true, false, false, false, false, false, false, true, false, false, false, false, false, false, false], "F4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false]}}', 'Very simple pattern. E major, not too fast', '0', '0');
INSERT INTO patterns (id, name, author, user_id, pattern_data, description, positive, negative) VALUES ('2', 'E maj suite no.8', 'YE', '2', '{"bpm": 80, "name": "Sequencer Pattern", "pattern": {"A3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "B3": [false, false, false, false, false, false, false, false, false, false, false, false, false, true, false, false], "B4": [false, false, true, false, false, false, false, false, false, false, false, false, false, false, false, false], "C3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "E3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "E4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F4": [false, false, false, false, false, false, false, true, true, true, false, false, false, false, false, false], "G3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D#4": [false, false, false, false, true, false, false, false, false, false, false, false, false, false, false, false], "F#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, true, false], "G#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false]}}', 'A piece from E maj suite no.8, but slower', '0', '0');
INSERT INTO patterns (id, name, author, user_id, pattern_data, description, positive, negative) VALUES ('3', 'Ice', 'YE', '2', '{"bpm": 80, "name": "Sequencer Pattern", "pattern": {"A3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "B3": [false, false, false, false, false, false, false, false, false, false, false, false, false, true, false, false], "B4": [false, false, true, false, false, false, false, false, false, false, false, false, false, false, false, false], "C3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "E3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "E4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F4": [false, false, false, false, false, false, false, true, true, true, false, false, false, false, false, false], "G3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "A#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "C#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "D#4": [false, false, false, false, true, false, false, false, false, false, false, false, false, false, false, false], "F#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "F#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false], "G#3": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, true, false], "G#4": [false, false, false, false, false, false, false, false, false, false, false, false, false, false, false, false]}}', 'Simple fast pattern. F min', '0', '0');


-- Table: reactions
CREATE TABLE reactions (
    id integer NOT NULL DEFAULT nextval('reactions_id_seq'::regclass),
    user_id integer,
    pattern_id integer,
    reaction_type character varying
);

-- Data for table: reactions
INSERT INTO reactions (id, user_id, pattern_id, reaction_type) VALUES ('46', '1', '3', 'negative');
INSERT INTO reactions (id, user_id, pattern_id, reaction_type) VALUES ('47', '1', '2', 'negative');
INSERT INTO reactions (id, user_id, pattern_id, reaction_type) VALUES ('49', '1', '1', 'positive');


-- Table: users
CREATE TABLE users (
    id integer NOT NULL DEFAULT nextval('users_id_seq'::regclass),
    name character varying NOT NULL,
    password character varying NOT NULL,
    description character varying,
    tags character varying,
    avatar_path character varying,
    admin boolean DEFAULT false
);

-- Data for table: users
INSERT INTO users (id, name, password, description, tags, avatar_path, admin) VALUES ('1', 'admin', '$2y$10$9T55PCEweIRHloYT.ZsbJetrzDfhA3ItoXY0Df49xRHvzf.qbkm8y', NULL, NULL, NULL, '1');
INSERT INTO users (id, name, password, description, tags, avatar_path, admin) VALUES ('2', 'YE', '$2y$10$ETn8uLj6VDmUJzu3AFY.FuHAta0boA21hvrABnue6yZa0hCTU5n3C', NULL, NULL, '../Sequencer/Resources/68fe1cb01550b.png', NULL);

