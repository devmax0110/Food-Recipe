-- Run this in phpMyAdmin (SQL tab) on your EXISTING database.
-- It only adds the comments table, your categories and posts are not touched.
USE recipes_db;

DROP TABLE IF EXISTS comments;

CREATE TABLE comments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  post_id    INT NOT NULL,
  author     VARCHAR(100) NOT NULL,
  content    TEXT NOT NULL,
  status     ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comments_post
    FOREIGN KEY (post_id) REFERENCES posts(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample comments (post 1 = Ful Medames, 2 = Shakshuka, 3 = Koshari)
INSERT INTO comments (post_id, author, content, status) VALUES
(1, 'Ahmed', 'Tried it this morning, it was delicious!', 'approved'),
(3, 'Sara',  'Great recipe, my family loved it.', 'approved'),
(1, 'Omar',  'Can I use canned beans instead?', 'pending'),
(2, 'Spammer', 'Buy cheap stuff at my website!!!', 'rejected');
