<?php
try {
    $db = new PDO("pgsql:host=kapitann3mo.ru; port=5432; dbname=osinenko_sequencer; user=osinenko_valeriy; password=e2cBnpau4t0VctU6v9l5eE");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            password VARCHAR(100) NOT NULL,
            description VARCHAR(100),
            tags VARCHAR(100),
            avatar_path VARCHAR(255),
            admin BOOLEAN DEFAULT FALSE
        )
    ");
        
    $db->exec("
        CREATE TABLE IF NOT EXISTS patterns (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,            
            author VARCHAR(100) NOT NULL,
            user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
            pattern_data JSONB NOT NULL,
            description VARCHAR(100) NOT NULL,
            positive INTEGER DEFAULT 0,
            negative INTEGER DEFAULT 0
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS default_patterns (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            pattern_data JSONB NOT NULL,
            description VARCHAR(100) NOT NULL
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id SERIAL PRIMARY KEY,
            author VARCHAR(100) NOT NULL,
            user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
            pattern_id INTEGER REFERENCES patterns(id) ON DELETE CASCADE,
            content VARCHAR(100) NOT NULL
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS reactions (
            id SERIAL PRIMARY KEY,
            user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
            pattern_id INTEGER REFERENCES patterns(id) ON DELETE CASCADE,
            reaction_type VARCHAR(10) CHECK (reaction_type IN ('positive', 'negative')),
            UNIQUE(user_id, pattern_id)
        )
    ");
} catch (PDOException $e) {
    echo "Attention, error - " . $e->getMessage();
}
?>