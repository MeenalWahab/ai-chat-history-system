-- MySQL dump 10.13  Distrib 8.0.28, for Win64 (x86_64)
--
-- Host: localhost    Database: ai_chat_db
-- ------------------------------------------------------
-- Server version	8.0.28

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `aianalysis`
--

DROP TABLE IF EXISTS `aianalysis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aianalysis` (
  `analysis_id` int NOT NULL AUTO_INCREMENT,
  `message_id` int DEFAULT NULL,
  `sentiment` varchar(20) DEFAULT NULL,
  `intent` varchar(100) DEFAULT NULL,
  `topic_id` int DEFAULT NULL,
  `summary` text,
  PRIMARY KEY (`analysis_id`),
  KEY `message_id` (`message_id`),
  KEY `topic_id` (`topic_id`),
  CONSTRAINT `aianalysis_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`message_id`),
  CONSTRAINT `aianalysis_ibfk_2` FOREIGN KEY (`topic_id`) REFERENCES `topics` (`topic_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aianalysis`
--

LOCK TABLES `aianalysis` WRITE;
/*!40000 ALTER TABLE `aianalysis` DISABLE KEYS */;
INSERT INTO `aianalysis` VALUES (1,13,'Neutral','Question',1,'Message analyzed: sentiment=Neutral, intent=Question, topic=Technology'),(2,15,'Neutral','Question',1,'sentiment=Neutral, intent=Question, topic=Technology'),(3,17,'Neutral','Question',1,'sentiment=Neutral, intent=Question, topic=Technology'),(4,19,'Neutral','Greeting',2,'sentiment=Neutral, intent=Greeting, topic=General'),(5,21,'Neutral','Question',1,'sentiment=Neutral, intent=Question, topic=Technology'),(6,23,'Neutral','Question',1,'sentiment=Neutral, intent=Question, topic=Technology'),(7,25,'Neutral','Question',1,'sentiment=Neutral, intent=Question, topic=Technology'),(8,27,'Neutral','Gratitude',2,'sentiment=Neutral, intent=Gratitude, topic=General'),(9,29,'Neutral','Question',3,'sentiment=Neutral, intent=Question, topic=Weather'),(10,31,'Neutral','Question',2,'sentiment=Neutral, intent=Question, topic=General'),(11,33,'Positive','Greeting',3,'sentiment=Positive, intent=Greeting, topic=Weather'),(12,35,'Neutral','Question',1,'sentiment=Neutral, intent=Question, topic=Technology'),(13,37,'Positive','Greeting',3,'sentiment=Positive, intent=Greeting, topic=Weather'),(14,39,'Positive','Greeting',3,'sentiment=Positive, intent=Greeting, topic=Weather'),(15,41,'Neutral','Question',4,'sentiment=Neutral, intent=Question, topic=Education'),(16,43,'Neutral','Question',4,'sentiment=Neutral, intent=Question, topic=Education'),(17,45,'Neutral','Question',4,'sentiment=Neutral, intent=Question, topic=Education'),(18,47,'Positive','Greeting',3,'sentiment=Positive, intent=Greeting, topic=Weather'),(19,49,'Positive','Greeting',3,'sentiment=Positive, intent=Greeting, topic=Weather'),(20,51,'Neutral','Question',2,'sentiment=Neutral, intent=Question, topic=General'),(21,53,'Neutral','Question',2,'sentiment=Neutral, intent=Question, topic=General'),(22,55,'Positive','Question',2,'sentiment=Positive, intent=Question, topic=General');
/*!40000 ALTER TABLE `aianalysis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `books` (
  `book_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `content` longtext,
  `uploaded_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`book_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES (1,1,'The Forty Rules Of Love','Elif Shafak','Book content: The Forty Rules Of Love by Elif Shafak. This is an uploaded book that users can ask questions about.','2026-07-08 20:43:02'),(2,1,'forty rules of love ','Elif Shafak','Book content: forty rules of love  by Elif Shafak. This is an uploaded book that users can ask questions about.','2026-07-09 08:18:45'),(3,1,'THE FORTY RULES OF LOVE','Elif Shafak','Book content: THE FORTY RULES OF LOVE by Elif Shafak. This is an uploaded book that users can ask questions about.','2026-07-09 12:26:08');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chatsessions`
--

DROP TABLE IF EXISTS `chatsessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chatsessions` (
  `session_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `started_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `ended_at` datetime DEFAULT NULL,
  PRIMARY KEY (`session_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `chatsessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chatsessions`
--

LOCK TABLES `chatsessions` WRITE;
/*!40000 ALTER TABLE `chatsessions` DISABLE KEYS */;
INSERT INTO `chatsessions` VALUES (1,1,'my frist chat','2026-06-06 21:12:54',NULL),(2,1,'my first chat','2026-06-06 21:13:09',NULL),(3,1,'my first chat','2026-06-06 21:14:43','2026-06-08 09:26:41'),(4,1,'Book: The Forty Rules Of Love','2026-07-08 20:44:03','2026-07-08 20:48:48'),(5,1,'Book: forty rules of love ','2026-07-09 08:19:04',NULL);
/*!40000 ALTER TABLE `chatsessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faq` (
  `faq_id` int NOT NULL AUTO_INCREMENT,
  `question` text,
  `answer` text,
  `source_session_id` int DEFAULT NULL,
  PRIMARY KEY (`faq_id`),
  KEY `source_session_id` (`source_session_id`),
  CONSTRAINT `faq_ibfk_1` FOREIGN KEY (`source_session_id`) REFERENCES `chatsessions` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keywords`
--

DROP TABLE IF EXISTS `keywords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keywords` (
  `keyword_id` int NOT NULL AUTO_INCREMENT,
  `message_id` int DEFAULT NULL,
  `keyword` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`keyword_id`),
  KEY `message_id` (`message_id`),
  CONSTRAINT `keywords_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`message_id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keywords`
--

LOCK TABLES `keywords` WRITE;
/*!40000 ALTER TABLE `keywords` DISABLE KEYS */;
INSERT INTO `keywords` VALUES (1,13,'learn'),(2,13,'python'),(3,13,'programming'),(4,15,'learn'),(5,15,'python'),(6,15,'programming'),(7,15,'language'),(8,17,'database'),(9,21,'python'),(10,23,'learn'),(11,23,'programming'),(12,25,'database'),(13,27,'thank'),(14,29,'weather'),(15,29,'today'),(16,33,'which'),(17,33,'one'),(18,33,'best'),(19,33,'monday'),(20,33,'sunday'),(21,35,'database'),(22,37,'which'),(23,37,'one'),(24,37,'best'),(25,37,'monday'),(26,37,'sunday'),(27,39,'which'),(28,39,'one'),(29,39,'best'),(30,39,'monday'),(31,39,'sunday'),(32,41,'machine'),(33,41,'learning'),(34,43,'machine'),(35,43,'learning'),(36,45,'machine'),(37,45,'learning'),(38,47,'which'),(39,47,'one'),(40,47,'best'),(41,47,'monday'),(42,47,'sunday'),(43,49,'which'),(44,49,'one'),(45,49,'best'),(46,49,'monday'),(47,49,'sunday'),(48,55,'meaning'),(49,55,'happy');
/*!40000 ALTER TABLE `keywords` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `message_id` int NOT NULL AUTO_INCREMENT,
  `session_id` int DEFAULT NULL,
  `sender` enum('user','ai') DEFAULT NULL,
  `message_text` text,
  `sent_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`),
  KEY `session_id` (`session_id`),
  CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `chatsessions` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,3,'user','hi','2026-06-06 22:58:44'),(2,3,'ai','Great point! Let me analyze that for you.','2026-06-06 22:58:44'),(3,3,'user','hi how are you','2026-06-07 00:45:43'),(4,3,'ai','Great point! Let me analyze that for you.','2026-06-07 00:45:43'),(5,3,'user','hi how are you','2026-06-07 00:47:10'),(6,3,'ai','That\'s a great question! Let me help you with that.','2026-06-07 00:47:10'),(7,3,'user','how is the weather today','2026-06-07 00:56:24'),(8,3,'ai','Sure! Here is a detailed response to your question.','2026-06-07 00:56:24'),(9,3,'user','hi how are you','2026-06-07 00:59:09'),(10,3,'ai','Sure! Here is a detailed response to your question.','2026-06-07 00:59:09'),(11,3,'user','hi','2026-06-07 01:06:35'),(12,3,'ai','I understand. Let me break that down for you.','2026-06-07 01:06:35'),(13,3,'user','how do I learn python programming?','2026-06-07 01:11:17'),(14,3,'ai','That\'s a great question! Let me help you with that.','2026-06-07 01:11:17'),(15,3,'user','how do i learn python programming language','2026-06-07 11:33:28'),(16,3,'ai','Great choice! ? To learn Python, start with the basics: variables, loops, and functions. Use free resources like python.org, W3Schools, or YouTube tutorials. Practice daily with small projects like a calculator or to-do list!','2026-06-07 11:33:28'),(17,3,'user','what is a database','2026-06-07 11:33:49'),(18,3,'ai','Databases store and organize data! MySQL is a popular relational database. Key SQL commands: SELECT (get data), INSERT (add data), UPDATE (modify data), DELETE (remove data). Your project uses all of these! ?️','2026-06-07 11:33:49'),(19,3,'user','hello','2026-06-07 11:34:52'),(20,3,'ai','Hello! ? I\'m your AI assistant. How can I help you today?','2026-06-07 11:34:52'),(21,3,'user','what is python?','2026-06-07 11:35:03'),(22,3,'ai','Python is a beginner-friendly programming language known for its simple syntax. It\'s widely used in web development, data science, AI, and automation. Would you like to know more about any specific Python topic?','2026-06-07 11:35:03'),(23,3,'user','how do I learn programming?','2026-06-07 11:35:13'),(24,3,'ai','Here\'s how to approach this step by step: 1️⃣ Understand the problem clearly. 2️⃣ Break it into smaller tasks. 3️⃣ Research each part. 4️⃣ Practice and test your solution. Would you like more specific guidance?','2026-06-07 11:35:13'),(25,3,'user','what is a database?','2026-06-07 11:35:27'),(26,3,'ai','Databases store and organize data! MySQL is a popular relational database. Key SQL commands: SELECT (get data), INSERT (add data), UPDATE (modify data), DELETE (remove data). Your project uses all of these! ?️','2026-06-07 11:35:27'),(27,3,'user','thank you','2026-06-07 11:35:37'),(28,3,'ai','You\'re welcome! ? I\'m always here to help. Feel free to ask me anything anytime!','2026-06-07 11:35:37'),(29,3,'user','how is the weather today','2026-06-07 11:49:34'),(30,3,'ai','I don\'t have access to live weather data, but you can check weather.com or Google Weather for real-time updates. Generally, always carry an umbrella just in case! ☂️','2026-06-07 11:49:34'),(31,3,'user','hi how are you','2026-06-07 12:13:18'),(32,3,'ai','Hello! ? I\'m your AI assistant. How can I help you today?','2026-06-07 12:13:18'),(33,3,'user','which one is best monday or sunday','2026-06-07 18:38:49'),(34,3,'ai','Hello! ? I\'m your AI assistant. How can I help you today?','2026-06-07 18:38:50'),(35,3,'user','what is database','2026-06-07 18:39:06'),(36,3,'ai','Databases store and organize data! MySQL is a popular relational database. Key SQL commands: SELECT (get data), INSERT (add data), UPDATE (modify data), DELETE (remove data). Your project uses all of these! ?️','2026-06-07 18:39:06'),(37,3,'user','which one is best monday or sunday','2026-06-07 18:44:22'),(38,3,'ai','I understand your message. Let me help you with that!','2026-06-07 18:44:22'),(39,3,'user','which one is best monday or sunday','2026-06-07 18:53:04'),(40,3,'ai','I understand your message. Let me help you with that!','2026-06-07 18:53:05'),(41,3,'user','what is machine learning','2026-06-07 18:53:32'),(42,3,'ai','I understand your message. Let me help you with that!','2026-06-07 18:53:33'),(43,3,'user','whAT Is machine learning','2026-06-07 19:07:02'),(44,3,'ai','I understand your message. Let me help you with that!','2026-06-07 19:07:03'),(45,3,'user','what is machine learning','2026-06-07 19:15:54'),(46,3,'ai','Machine learning is a branch of artificial intelligence where algorithms learn patterns from data and improve their performance on a task without being explicitly programmed for every scenario. It enables computers to make predictions, classify information, or discover insights by adjusting internal parameters based on examples.','2026-06-07 19:15:59'),(47,3,'user','which one is best monday or sunday','2026-06-07 19:16:12'),(48,3,'ai','I understand your message. Let me help you with that!','2026-06-07 19:16:27'),(49,3,'user','which one is best monday or sunday','2026-06-07 19:18:13'),(50,3,'ai','It depends on your preferences: Sunday is often preferred for relaxation and weekend leisure, while Monday marks the start of the workweek and can feel productive for some. There\'s no objective \"best\"—choose based on whether you value rest or a fresh start more.','2026-06-07 19:18:18'),(51,3,'user','how are you','2026-06-08 09:05:32'),(52,3,'ai','I understand your message. Let me help you with that!','2026-06-08 09:05:44'),(53,3,'user','how are you','2026-06-08 09:08:11'),(54,3,'ai','I\'m doing great, thanks! Ready to help with whatever you need. How can I assist you today?','2026-06-08 09:08:22'),(55,3,'user','what is the meaning of happy','2026-06-08 09:26:36'),(56,3,'ai','“Happy” describes a feeling of pleasure, contentment, or joy—when you’re satisfied, pleased, or enjoying something. It can refer to a momentary mood or a more lasting sense of well‑being.','2026-06-08 09:26:41'),(57,4,'user','what are the forty rules of love','2026-07-08 20:44:16'),(58,4,'ai','The Forty Rules of Love by Elif Shafak presents 40 mystical rules about love, inspired by the relationship between Rumi and Shams of Tabriz. These rules explore divine love, spiritual growth, and human connection.','2026-07-08 20:44:36'),(59,4,'user','who is the author of the book','2026-07-08 20:45:01'),(60,4,'ai','The author of *The Forty Rules of Love* is Elif Shafak, as explicitly stated in the provided book content: \"The Forty Rules Of Love by Elif Shafak.\"','2026-07-08 20:45:05'),(61,4,'user','what is the main objective of this book','2026-07-08 20:45:26'),(62,4,'ai','The main objective of *The Forty Rules of Love* is to show that love—whether romantic, platonic, or divine—is the transformative force that leads individuals toward spiritual awakening and a deeper connection with the self, others, and the Divine. Through the intertwined stories of Rumi, his mentor Shams of Tabriz, and a contemporary woman named Ella, the book presents forty guiding “rules” that illustrate how love can dissolve ego, foster compassion, and reveal the unity of all existence. In essence, Shafak seeks to inspire readers to live more lovingly, openly, and consciously by embracing these timeless Sufi teachings.','2026-07-08 20:45:31'),(63,4,'user','where is shams tabriz from','2026-07-08 20:47:04'),(64,4,'ai','In *The Forty Rules of Love* by Elif Shafak, Shams Tabriz is explicitly from **Tabriz**, a city in northwestern Iran. The novel consistently identifies him as \"Shams of Tabriz,\" reflecting his historical origins as the wandering dervish who became the spiritual mentor of Jalaluddin Rumi. This detail is established early in the narrative as part of his identity and background.','2026-07-08 20:47:20'),(65,4,'user','where is mulana rumi from','2026-07-08 20:47:52'),(66,4,'ai','Rumi is one of the greatest mystic poets in Islamic history. In this book, his transformation through his friendship with Shams of Tabriz is depicted beautifully.','2026-07-08 20:48:12'),(67,4,'user','i m asking where is mulana Rumi from','2026-07-08 20:48:41'),(68,4,'ai','Based on *The Forty Rules of Love* by Elif Shafak, Rumi (Jalāl ad-Dīn Muhammad Rūmī) is from **Balkh**, which was part of the historical region of Khorasus (located in present-day Afghanistan). The novel explicitly references his birthplace and early life in Balkh before his family migrated westward due to the Mongol invasions, eventually settling in Konya ( Anatolia, modern-day Turkey), where he spent most of his life and became a renowned spiritual figure.  \n\n*(Note: While Konya is central to his later life and legacy in the book, the text consistently identifies Balkh as his origin/hometown.)*','2026-07-08 20:48:48');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `topics`
--

DROP TABLE IF EXISTS `topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `topics` (
  `topic_id` int NOT NULL AUTO_INCREMENT,
  `topic_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`topic_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `topics`
--

LOCK TABLES `topics` WRITE;
/*!40000 ALTER TABLE `topics` DISABLE KEYS */;
INSERT INTO `topics` VALUES (1,'Technology'),(2,'General'),(3,'Weather'),(4,'Education');
/*!40000 ALTER TABLE `topics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'menna','test@test.com','$2y$10$tx/SVcR.quZPmqc44.pC4.8UdxPVArE7ykxfORnZ.nJHjzSNPtRbi','2026-06-06 21:04:02');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-14 11:57:18
