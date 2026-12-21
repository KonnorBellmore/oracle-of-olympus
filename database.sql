-- Create a dedicated database without changing existing course databases.
CREATE DATABASE IF NOT EXISTS oracle_of_olympus
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oracle_of_olympus;

-- Create the deity table and a unique key for quiz lookup.
CREATE TABLE IF NOT EXISTS deities (
    deity_id INT AUTO_INCREMENT PRIMARY KEY,
    deity_key VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(40) NOT NULL,
    domain VARCHAR(100) NOT NULL,
    symbol VARCHAR(20) NOT NULL,
    traits VARCHAR(150) NOT NULL,
    description VARCHAR(500) NOT NULL,
    match_description VARCHAR(500) NOT NULL
) DEFAULT CHARSET=utf8mb4;

-- Seed the six records. INSERT IGNORE prevents duplicates if imported again.
INSERT IGNORE INTO deities
(deity_key, name, domain, symbol, traits, description, match_description)
VALUES
('zeus', 'Zeus', 'God of the sky and thunder', '⚡', 'Leadership, confidence, ambition',
 'Zeus rules the gods and is associated with the sky, thunder and authority.',
 'You are drawn to leadership, big goals and taking responsibility. Like Zeus, your choices suggest confidence and a desire to make an impact.'),
('poseidon', 'Poseidon', 'God of the sea', '♆', 'Adventure, passion, adaptability',
 'Poseidon is associated with the sea, earthquakes and horses. The trident is his familiar symbol.',
 'You are drawn to adventure, freedom and new experiences. Like Poseidon, you may feel most at home when life offers room to explore.'),
('athena', 'Athena', 'Goddess of wisdom and strategy', '✦', 'Wisdom, strategy, curiosity',
 'Athena is associated with wisdom, skilled crafts and strategic warfare. The owl is one of her symbols.',
 'You value thoughtful decisions, knowledge and finding practical solutions. Like Athena, you prefer to meet challenges with wisdom and strategy.'),
('apollo', 'Apollo', 'God of music and prophecy', '☀', 'Creativity, optimism, expression',
 'Apollo is associated with music, poetry, healing, prophecy and light.',
 'Your answers suggest imagination, expression and a love of creative pursuits. Like Apollo, you seek opportunities to share your talents.'),
('artemis', 'Artemis', 'Goddess of the hunt and wilderness', '☾', 'Independence, freedom, courage',
 'Artemis is associated with the hunt, wild animals and wilderness. She is often depicted with a bow.',
 'You value independence, personal freedom and being true to yourself. Like Artemis, you are drawn to exploring your own path.'),
('hades', 'Hades', 'God of the underworld', '◆', 'Reflection, loyalty, determination',
 'Hades rules the underworld and is associated with the riches beneath the earth. He is a major Greek god, though not normally counted among the twelve Olympians.',
 'You value loyalty, reflection and quiet determination. Like Hades, you may prefer depth, stability and staying true to your principles.');
