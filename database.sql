-- =====================================================
-- Food & Recipes Website  |  Grade 3 Programming Project
-- Import this file from phpMyAdmin (Import tab)
-- =====================================================
CREATE DATABASE IF NOT EXISTS recipes_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recipes_db;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;

-- Table 1: categories
CREATE TABLE categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table 2: posts (related to categories by category_id)
CREATE TABLE posts (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  content     TEXT NOT NULL,
  image_path  VARCHAR(255) NULL,
  category_id INT NOT NULL,
  status      ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_posts_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data: 3 categories
INSERT INTO categories (name) VALUES
  ('Breakfast'),
  ('Main Dishes'),
  ('Desserts');

-- Sample data: 6 posts (5 published + 1 draft)
INSERT INTO posts (title, content, category_id, status) VALUES
('Ful Medames',
'The classic Egyptian breakfast.

Ingredients:
- 2 cups cooked fava beans
- 2 tbsp olive oil
- 1 lemon (juiced)
- 2 garlic cloves, crushed
- Salt and cumin to taste

Steps:
1. Warm the cooked fava beans in a pot.
2. Mash them lightly with a fork.
3. Add garlic, lemon juice, cumin and salt.
4. Serve hot with olive oil and fresh bread.', 1, 'published'),

('Shakshuka',
'Eggs poached in a spicy tomato sauce.

Ingredients:
- 4 eggs
- 4 ripe tomatoes, chopped
- 1 onion and 1 green pepper, chopped
- 2 tbsp oil
- Salt, pepper and paprika

Steps:
1. Fry the onion and pepper until soft.
2. Add the tomatoes and spices, cook for 10 minutes.
3. Make small holes in the sauce and crack the eggs into them.
4. Cover and cook until the eggs are set.', 1, 'published'),

('Koshari',
'Egypt''s favorite street food.

Ingredients:
- 1 cup rice, 1 cup macaroni, 1 cup lentils
- 1 cup chickpeas
- Tomato sauce and fried onions
- Garlic vinegar (daqqa)

Steps:
1. Boil the rice, lentils and macaroni separately.
2. Layer them on a plate with the chickpeas.
3. Pour hot tomato sauce on top.
4. Finish with fried onions and daqqa.', 2, 'published'),

('Molokhia with Chicken',
'A traditional green soup served with rice.

Ingredients:
- 500 g chopped molokhia leaves
- 1 whole chicken, boiled (keep the broth)
- 6 garlic cloves
- 1 tbsp coriander, salt

Steps:
1. Heat the chicken broth and add the molokhia.
2. Fry crushed garlic with coriander until golden.
3. Add it to the soup (this is the famous taqliya).
4. Serve with white rice and the chicken.', 2, 'published'),

('Basbousa',
'Sweet semolina cake soaked in syrup.

Ingredients:
- 2 cups semolina
- 1 cup sugar and 1 cup yogurt
- 1/2 cup melted butter
- 1 tsp baking powder
- Sugar syrup and almonds

Steps:
1. Mix all dry ingredients, then add yogurt and butter.
2. Spread in a tray and place an almond on each piece.
3. Bake at 180 C for 30 minutes until golden.
4. Pour cold syrup over the hot cake.', 3, 'published'),

('Om Ali (Draft)',
'Warm milk pudding with puff pastry and nuts. This recipe is still a draft and will be published soon.', 3, 'draft');

-- Table 3: comments (visitors comment on posts, admin approves / rejects / deletes)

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
