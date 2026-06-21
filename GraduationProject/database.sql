/* 
هذا جدول المستخدم
*/
CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password_hash` varchar(75) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;


/* 
هذا جدول التقدم
*/
CREATE TABLE `progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `last_level` varchar(50) NOT NULL,
  `last_lesson` varchar(100) DEFAULT NULL,
  `last_wpm` decimal(5,2) DEFAULT NULL,
  `last_accuracy` decimal(5,2) DEFAULT NULL,
  `last_time_sec` decimal(6,2) DEFAULT NULL,
  `last_typed_text` text,
  `last_practice_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `total_sessions` int(11) DEFAULT '0',
  `avg_wpm` decimal(5,2) DEFAULT NULL,
  `best_wpm` int(11) DEFAULT NULL
)


ALTER TABLE progress
ADD CONSTRAINT fk_progress_user
FOREIGN KEY (user_id)
REFERENCES user(id);
 
ALTER TABLE progress
MODIFY COLUMN id INT(11) NOT NULL AUTO_INCREMENT,
ADD PRIMARY KEY (id),
ADD UNIQUE KEY unique_user (user_id);


ALTER TABLE user
MODIFY COLUMN id INT(11) NOT NULL AUTO_INCREMENT,
ADD PRIMARY KEY (id),
