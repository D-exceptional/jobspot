-- --------------------------------------------------------
--
-- Start transaction
--
START TRANSACTION;

--
-- Table structure for table users
--

CREATE TABLE IF NOT EXISTS users (
  user_id INT NOT NULL AUTO_INCREMENT,
  avatar VARCHAR(1000) NOT NULL,
  fullname VARCHAR(1000) NOT NULL,
  email VARCHAR(100) NOT NULL,
  contact VARCHAR(100) NOT NULL,
  country VARCHAR(1000) NOT NULL,
  bio VARCHAR(2000) NOT NULL,
  user_password VARCHAR(255) NOT NULL,
  user_role ENUM('Admin', 'User', 'Leader', 'Worker', 'Dermatologist', 'Doctor', 'Freelancer', 'Lawyer', 'Therapist', 'Vendor') DEFAULT 'User' NOT NULL,
  user_status ENUM('Active', 'Pending', 'Deactivated') DEFAULT 'Pending' NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table accounts
--

INSERT INTO users (user_id, avatar, fullname, email, contact, country, bio, user_password, user_role, user_status, created_at, updated_at) VALUES
(1, 'None', 'Platform Admin', 'admin1@gmail.com', '+2349111222222', 'Nigeria', 'Platform Admin.', '$2y$10$a8iiU/A4pk/AvaD9pC2z2OMX7G.65lUnYjI1QH1XvQkH8jyLNPbYC', 'Admin', 'Active', '2024-12-26 13:58:00', '2025-07-08 04:30:25'),

--
-- Table structure for table bank_details
--

CREATE TABLE IF NOT EXISTS bank_details (
  detail_id INT NOT NULL AUTO_INCREMENT,
  account_number VARCHAR(20) NOT NULL,
  bank_name VARCHAR(1000) NOT NULL,
  bank_code VARCHAR(100) NOT NULL ,
  recipient_code VARCHAR(100) DEFAULT 'None' NOT NULL,
  currency_code VARCHAR(200) DEFAULT 'NGN' NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (detail_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table bank_details
--

INSERT INTO bank_details (detail_id, account_number, bank_name, bank_code, recipient_code, currency_code, user_id) VALUES
(1, '9123456788', 'Bank', '999991', 'None', 'NGN', 1);

--
-- Table structure for table general_notifications
--
CREATE TABLE IF NOT EXISTS general_notifications (
  notification_id INT NOT NULL AUTO_INCREMENT,
  notification_details VARCHAR(1000) NOT NULL,
  notification_type VARCHAR(255) NOT NULL,
  notification_receiver INT NOT NULL,
  notification_status ENUM('Unread', 'Read') DEFAULT 'Unread' NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (notification_id),
  FOREIGN KEY (notification_receiver) REFERENCES users (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table leader_rank
--

CREATE TABLE IF NOT EXISTS leader_rank (
  rank_id INT NOT NULL AUTO_INCREMENT,
  rank_type ENUM('Top', 'Sub') DEFAULT 'Sub' NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (rank_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table mailbox
--

CREATE TABLE IF NOT EXISTS mailbox (
  mail_id INT NOT NULL AUTO_INCREMENT,
  mail_type VARCHAR(20) NOT NULL,
  mail_subject VARCHAR(100) NOT NULL,
  mail_sender VARCHAR(200) NOT NULL,
  mail_receiver VARCHAR(200) NOT NULL,
  mail_message VARCHAR(5000) NOT NULL,
  mail_filename VARCHAR(255) NOT NULL,
  mail_extension VARCHAR(20) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (mail_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table membership_payment
--

CREATE TABLE IF NOT EXISTS membership_payment (
  payment_id INT NOT NULL AUTO_INCREMENT,
  payment_amount DECIMAL(10,2) NOT NULL,
  payment_type ENUM('Regular', 'Contest') DEFAULT 'Regular' NOT NULL,
  payment_status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending' NOT NULL,
  payment_ref VARCHAR(255) NOT NULL,
  payment_channel ENUM('Admin', 'Leader') DEFAULT 'Admin' NOT NULL,
  facilitator_id INT(20) NOT NULL, -- the person/channel facilitating the payment
  user_id INT(20) NOT NULL, -- the user who made the payment
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (payment_id),
  FOREIGN KEY (facilitator_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table membership_payment_backup
--

CREATE TABLE IF NOT EXISTS membership_payment_backup (
  payment_id INT NOT NULL AUTO_INCREMENT,
  payment_amount DECIMAL(10,2) NOT NULL,
  payment_type ENUM('Regular', 'Contest') DEFAULT 'Regular' NOT NULL,
  payment_status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending' NOT NULL,
  payment_ref VARCHAR(255) NOT NULL,
  payment_channel ENUM('Admin', 'Leader') DEFAULT 'Admin' NOT NULL,
  facilitator_id INT(20) NOT NULL, -- the person/channel facilitating the payment
  user_id INT(20) NOT NULL, -- the user who made the payment
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (payment_id),
  FOREIGN KEY (facilitator_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table membership_payment_receipts
--

CREATE TABLE IF NOT EXISTS membership_payment_receipts (
  receipt_id INT NOT NULL AUTO_INCREMENT,
  receipt_name VARCHAR(1000) NOT NULL,
  receipt_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  receipt_ref VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (receipt_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table membership_referral_track
--

CREATE TABLE IF NOT EXISTS membership_referral_track (
  track_id INT NOT NULL AUTO_INCREMENT,
  facilitator_id INT NOT NULL, -- the person/channel that facilitated the referral
  user_id INT NOT NULL, -- -- the user who was referred/registered
  track_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  track_month VARCHAR(11) NOT NULL,
  track_year VARCHAR(4) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (track_id),
  FOREIGN KEY (facilitator_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table paid_tasks
--

CREATE TABLE IF NOT EXISTS paid_tasks (
  task_id INT NOT NULL AUTO_INCREMENT,
  task_name VARCHAR(1000) NOT NULL,
  task_description VARCHAR(4000) NOT NULL,
  task_reward DECIMAL(10,2) NOT NULL,
  begin_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  end_date DATETIME NOT NULL,
  task_status ENUM('Active', 'Expired') DEFAULT 'Active' NOT NULL,
  PRIMARY KEY (task_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table paid_task_participants
--

CREATE TABLE IF NOT EXISTS paid_task_participants (
  participant_id INT NOT NULL AUTO_INCREMENT,
  task_link VARCHAR(1000) NOT NULL,
  task_status ENUM('Pending', 'Approved') DEFAULT 'Pending' NOT NULL,
  task_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (participant_id),
  FOREIGN KEY (task_id) REFERENCES paid_tasks (task_id) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table social_media_links
--

CREATE TABLE IF NOT EXISTS social_media_links (
  link_id INT NOT NULL AUTO_INCREMENT,
  instagram VARCHAR(2000) NOT NULL,
  tiktok VARCHAR(2000) NOT NULL,
  twitter VARCHAR(2000) NOT NULL,
  facebook VARCHAR(2000) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (link_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table social_media_links
--

INSERT INTO social_media_links (link_id, instagram, tiktok, twitter, facebook, user_id) VALUES
(1, '@admin_ig', '@admin_tk', '@admin_x', '@admin_fb', 1);
--
-- Table structure for table wallet_admin
--

CREATE TABLE IF NOT EXISTS wallet_admin (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_admin
--

INSERT INTO wallet_admin (wallet_id, wallet_amount, user_id) VALUES
(1, 1000000.80, 2);

-- --------------------------------------------------------

--
-- Table structure for table wallet_savings
--

CREATE TABLE IF NOT EXISTS wallet_savings (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (wallet_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_savings
--

INSERT INTO wallet_savings (wallet_id, wallet_amount) VALUES (1, 0.00);

--
-- Table structure for table wallet_appreciation
--

CREATE TABLE IF NOT EXISTS wallet_appreciation (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (wallet_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_appreciation
--

INSERT INTO wallet_appreciation (wallet_id, wallet_amount) VALUES (1, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table wallet_bonus
--

CREATE TABLE IF NOT EXISTS wallet_bonus (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table wallet_bonus_backup
--

CREATE TABLE IF NOT EXISTS wallet_bonus_backup (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table wallet_referrals
--

CREATE TABLE IF NOT EXISTS wallet_referrals (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_referrals
--

INSERT INTO wallet_referrals (wallet_id, wallet_amount, user_id) VALUES
(1, 0.00, 1);

--
-- Table structure for table wallet_referrals_backup
--

CREATE TABLE IF NOT EXISTS wallet_referrals_backup (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_referrals_backup
--

INSERT INTO wallet_referrals_backup (wallet_id, wallet_amount, user_id) VALUES
(1, 0.00, 1);

--
-- Table structure for table wallet_task
--

CREATE TABLE IF NOT EXISTS wallet_task (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_task
--

INSERT INTO wallet_task (wallet_id, wallet_amount, user_id) VALUES
(1, 0.00, 1);

--
-- Table structure for table wallet_task_backup
--

CREATE TABLE IF NOT EXISTS wallet_task_backup (
  wallet_id INT NOT NULL AUTO_INCREMENT,
  wallet_amount DECIMAL(10,2) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (wallet_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table wallet_task_backup
--

INSERT INTO wallet_task_backup (wallet_id, wallet_amount, user_id) VALUES
(1, 0.00, 1);

--
-- Table structure for table withdrawals
--

CREATE TABLE IF NOT EXISTS withdrawals (
  withdrawal_id INT NOT NULL AUTO_INCREMENT,
  amount DECIMAL(15,2) NOT NULL,
  bank VARCHAR(1000) NOT NULL,
  account VARCHAR(1000) NOT NULL,
  reference VARCHAR(255) NOT NULL,
  narration VARCHAR(1000) NOT NULL,
  withdrawal_status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending' NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (withdrawal_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table push_tokens
--
CREATE TABLE IF NOT EXISTS push_tokens (
  token_id INT AUTO_INCREMENT,
  token TEXT NOT NULL,
  device_id VARCHAR(64) NOT NULL,
  user_id INT NOT NULL,
  user_type ENUM('Admin', 'User', 'Leader', 'Dermatologist', 'Doctor', 'Lawyer', 'Therapist', 'Vendor', 'Worker') DEFAULT 'User' NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  last_seen DATETIME,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (token_id),
  UNIQUE KEY uniq_device (user_id, device_id),
  UNIQUE KEY uniq_token (token(255)),
  FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Create the blogs table
--

CREATE TABLE IF NOT EXISTS blogs (
  blog_id INT NOT NULL AUTO_INCREMENT,
  banner VARCHAR(255) NOT NULL,
  title VARCHAR(1000) NOT NULL,
  category VARCHAR(100) NOT NULL,
  article VARCHAR(5000) NOT NULL,
  blog_status ENUM('Pending', 'Active') DEFAULT 'Pending' NOT NULL,
  read_count INT NOT NULL DEFAULT 0,
  like_count INT NOT NULL DEFAULT 0,
  share_count INT NOT NULL DEFAULT 0,
  user_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY  (blog_id),
  FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Create the blog_category table
--

CREATE TABLE IF NOT EXISTS blog_categories (
 category_id INT NOT NULL AUTO_INCREMENT,
 category_name VARCHAR(100) NOT NULL,
  PRIMARY KEY  (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for sound_notification table
--

INSERT INTO blog_categories (category_name) VALUES 

("Aviation"),
("Science"),
("Sports"),
("Entertainment"),
("Arts"),
("Business"),
("Crypto"),
("Economy"),
("Education"),
("Nature"),
("Lifestyle"),
("Travels"),
("Cooking"),
("Technology"),
("Engineering"),
("Programming"),
("Discoveries"),
("Fashion"),
("Politics"),
("Education"),
("Games");

-- --------------------------------------------------------

--
-- Table structure for table mail_list
--

CREATE TABLE IF NOT EXISTS mail_list (
  list_id INT NOT NULL AUTO_INCREMENT,
  email VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (list_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table jobs_log
--
CREATE TABLE jobs_log (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,

  queue VARCHAR(100) NOT NULL,

  job_class VARCHAR(255) NOT NULL,

  payload LONGTEXT NOT NULL,

  status ENUM(
    'pending',
    'processing',
    'completed',
    'failed'
  ) NOT NULL DEFAULT 'pending',

  attempts INT DEFAULT 0,

  max_attempts INT DEFAULT 3,

  error_message TEXT NULL,

  execution_time FLOAT NULL,

  available_at TIMESTAMP NULL,

  processed_at TIMESTAMP NULL,

  failed_at TIMESTAMP NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------

--
-- Committing changes to the database
--
COMMIT;