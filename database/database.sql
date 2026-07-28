CREATE DATABASE IF NOT EXISTS nawaal_digital_media;
USE nawaal_digital_media;

CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS permissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  permission VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(30) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role_id INT NOT NULL DEFAULT 7,
  profile_image VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  description TEXT,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  author_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  summary TEXT,
  content LONGTEXT,
  featured_image VARCHAR(255) DEFAULT NULL,
  status ENUM('Draft','Pending Review','Published','Scheduled','Archived') DEFAULT 'Draft',
  is_featured TINYINT(1) DEFAULT 0,
  is_breaking TINYINT(1) DEFAULT 0,
  views INT DEFAULT 0,
  seo_title VARCHAR(255) DEFAULT NULL,
  seo_description TEXT,
  published_at TIMESTAMP NULL DEFAULT NULL,
  scheduled_at TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (author_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS article_tags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  article_id INT NOT NULL,
  tag VARCHAR(100) NOT NULL,
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  article_id INT NOT NULL,
  user_id INT DEFAULT NULL,
  name VARCHAR(150) DEFAULT NULL,
  email VARCHAR(255) DEFAULT NULL,
  comment TEXT NOT NULL,
  status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS media (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  type VARCHAR(50) DEFAULT 'image',
  category VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS videos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  thumbnail VARCHAR(255) DEFAULT NULL,
  url VARCHAR(500) DEFAULT NULL,
  category VARCHAR(100) DEFAULT NULL,
  author VARCHAR(150) DEFAULT NULL,
  status ENUM('Draft','Published') DEFAULT 'Published',
  views INT DEFAULT 0,
  published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS podcasts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  thumbnail VARCHAR(255) DEFAULT NULL,
  audio_url VARCHAR(500) DEFAULT NULL,
  host VARCHAR(150) DEFAULT NULL,
  duration VARCHAR(50) DEFAULT NULL,
  published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery_albums (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  category VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS gallery_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  album_id INT NOT NULL,
  caption VARCHAR(255) DEFAULT NULL,
  image_path VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (album_id) REFERENCES gallery_albums(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS advertisements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  advertiser_name VARCHAR(150) NOT NULL,
  title VARCHAR(255) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  url VARCHAR(500) DEFAULT NULL,
  position VARCHAR(100) DEFAULT NULL,
  start_date DATE DEFAULT NULL,
  end_date DATE DEFAULT NULL,
  impressions INT DEFAULT 0,
  clicks INT DEFAULT 0,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  name VARCHAR(150) DEFAULT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  message TEXT NOT NULL,
  type VARCHAR(100) DEFAULT 'info',
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  action VARCHAR(255) NOT NULL,
  detail TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS analytics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  metric VARCHAR(100) NOT NULL,
  value INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  key_name VARCHAR(100) NOT NULL UNIQUE,
  key_value TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO roles (id, name) VALUES
(1, 'Super Admin'),
(2, 'Admin'),
(3, 'Editor'),
(4, 'Journalist'),
(5, 'Reporter'),
(6, 'Media Manager'),
(7, 'Subscriber')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO permissions (role_id, permission) VALUES
(1, 'all'),
(2, 'manage_news'),
(2, 'manage_users'),
(2, 'manage_categories'),
(2, 'manage_media'),
(2, 'manage_ads'),
(2, 'view_reports'),
(3, 'manage_articles'),
(3, 'manage_categories'),
(3, 'manage_comments'),
(3, 'publish_articles'),
(4, 'manage_own_articles'),
(4, 'upload_media'),
(5, 'create_news'),
(5, 'create_drafts'),
(6, 'manage_videos'),
(6, 'manage_podcasts'),
(6, 'manage_gallery'),
(7, 'read_articles'),
(7, 'comment'),
(7, 'subscribe')
ON DUPLICATE KEY UPDATE permission=VALUES(permission);

INSERT INTO users (name, email, phone, password, role_id, status) VALUES
('Abdullahi Farah', 'admin@nawaalmedia.so', '252611000001', '$2y$10$M0W8YJ9fO6c0j6N6QYeQx.Rj4Z9fU8OTCznDYs5qQ4A2v3WeBQl2i', 1, 'active'),
('Hibo Ali', 'editor@nawaalmedia.so', '252611000002', '$2y$10$M0W8YJ9fO6c0j6N6QYeQx.Rj4Z9fU8OTCznDYs5qQ4A2v3WeBQl2i', 3, 'active'),
('Mohamed Yusuf', 'journalist@nawaalmedia.so', '252611000003', '$2y$10$M0W8YJ9fO6c0j6N6QYeQx.Rj4Z9fU8OTCznDYs5qQ4A2v3WeBQl2i', 4, 'active')
ON DUPLICATE KEY UPDATE email=VALUES(email);

INSERT INTO categories (name, slug, description, is_active) VALUES
('Wararka Garowe', 'wararka-garowe', 'Wararka degmada Garowe iyo deegaanka Nugaal', 1),
('Puntland', 'puntland', 'Wararka Puntland', 1),
('Somalia', 'somalia', 'Wararka dalka Soomaaliya', 1),
('Siyaasadda', 'siyaasadda', 'Wararka siyaasadda', 1),
('Ganacsiga', 'ganacsiga', 'Wararka ganacsiga', 1),
('Teknoolojiyadda', 'teknoolojiyadda', 'Wararka teknolojiyadda', 1),
('Waxbarashada', 'waxbarashada', 'Wararka waxbarashada', 1),
('Caafimaadka', 'caafimaadka', 'Wararka caafimaadka', 1),
('Ciyaaraha', 'ciyaaraha', 'Wararka ciyaaraha', 1),
('Dhaqanka', 'dhaqanka', 'Wararka dhaqanka', 1),
('Caalamka', 'caalamka', 'Wararka caalamka', 1),
('Opinion', 'opinion', 'Fikradaha iyo aragtiyo', 1),
('Breaking News', 'breaking-news', 'Wararka degdegga ah', 1)
ON DUPLICATE KEY UPDATE slug=VALUES(slug);

INSERT INTO articles (category_id, author_id, title, slug, summary, content, featured_image, status, is_featured, is_breaking, views, seo_title, seo_description, published_at) VALUES
(1, 3, 'Garowe soo bandhigtay mashruucyo cusub oo lagu xoojiyo warbaahinta', 'garowe-soo-bandhigtay-mashruucyo-cusub', 'Warbixin kooban oo ku saabsan horumarada warbaahinta ee Garowe.', '<p>Warbixinta maanta waxay muujineysaa howlo cusub oo lagu hormarinayo warbaahinta...</p>', 'https://images.unsplash.com/photo-1495020689067-958852a7765e', 'Published', 1, 1, 1200, 'Garowe soo bandhigtay mashruucyo cusub', 'Wararka Garowe iyo horumarada warbaahinta', '2026-07-20 10:00:00'),
(4, 2, 'Doorashada gobolka ayaa keeneysa isbeddel siyaasadeed', 'doorashada-gobolka-ayaa-keeneysa-isbeddel', 'Khudbadii siyaasadeed ee maanta waxay saameyn ku yeelan doontaa mustaqbalka Puntland.', '<p>Siyaasiyiinta Puntland ayaa ka hadlay...</p>', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab', 'Published', 0, 0, 980, 'Doorashada Puntland', 'Wararka siyaasadda ee Puntland', '2026-07-22 08:30:00')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO comments (article_id, user_id, name, email, comment, status) VALUES
(1, 3, 'Sahra', 'sahra@example.com', 'Wargadan aad baad u wanaagsan tahay, mahadsanid.', 'Approved'),
(2, NULL, 'Abdi', 'abdi@example.com', 'Waxaan sugayaa faahfaahinta dheeraad ah.', 'Pending')
ON DUPLICATE KEY UPDATE comment=VALUES(comment);

INSERT INTO videos (title, description, thumbnail, url, category, author, status, views) VALUES
('Warbixin TV: Garowe maanta', 'Ciyaar muuqaal ah oo ku saabsan dhacdooyinka Garowe', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'Local', 'Nawaal Media', 'Published', 530) 
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO podcasts (title, description, thumbnail, audio_url, host, duration) VALUES
('Podcast: Mustaqbalka warbaahinta Puntland', 'Wadahadal ku saabsan mustaqbalka warbaahinta ee Puntland', 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', 'Hibo Ali', '18:40')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO advertisements (advertiser_name, title, image, url, position, start_date, end_date, impressions, clicks, status) VALUES
('Somali Telecom', 'Soomaali Telecom', 'https://images.unsplash.com/photo-1516321497487-e288fb19713f', 'https://example.com', 'Homepage Top', '2026-07-01', '2026-07-31', 2500, 120, 'active')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO subscribers (email, name, status) VALUES
('reader@example.com', 'Reader One', 'active')
ON DUPLICATE KEY UPDATE email=VALUES(email);

INSERT INTO settings (key_name, key_value) VALUES
('site_name', 'Nawaal Digital Media'),
('site_tagline', 'Your Trusted Digital Media Platform'),
('site_email', 'info@nawaalmedia.so'),
('site_phone', '+252 61 100 0000'),
('site_address', 'Garowe, Puntland, Somalia'),
('language', 'en'),
('dark_mode', '1')
ON DUPLICATE KEY UPDATE key_value=VALUES(key_value);
