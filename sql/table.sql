CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `token` varchar(50) DEFAULT NULL,
  `device` varchar(500) DEFAULT NULL,
  `time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` (`id`, `name`, `mail`, `password`, `token`, `device`, `time`) VALUES
(3, 'user', 'test@example.com', '$2y$10$bsKEiMwPUIDSVwsLHsxHEuoH5iXf8VeWsDm0zbibZ3Z9OavvTWTQO', '1e2a7fabab5222de0e78e207cf0acc8879d7880da46a185c01', '130e3cb51bb3a045a986dfdf63e9b11cc228434a9f52dc439ec08ab17c6cb269', '2025-12-18 13:50:42');
