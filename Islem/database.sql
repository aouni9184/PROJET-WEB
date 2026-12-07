-- DIGIUP - Your Gateway to the Digital Economy (12-Table Normalized Schema)
-- Import : mysql -u root -p < database.sql
-- Comptes de démonstration (mot de passe : Digiup@2026)
--   admin@digiup.tn | sami@digiup.tn (freelancer) | technova@digiup.tn (client) | yassine@digiup.tn (creator)

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS digiup CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE digiup;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS learning_progress, learning_item, challenge_completion, enrollment, challenge, course, skill, career, collaboration, campaign, chat_message, chat_session, message, project, service, user;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Utilisateurs
CREATE TABLE IF NOT EXISTS user (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','freelancer','client','creator') NOT NULL DEFAULT 'client',
  status ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Services (Freelance Zone)
CREATE TABLE IF NOT EXISTS service (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  category VARCHAR(60) NOT NULL DEFAULT 'Autre',
  freelancer_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_service_user FOREIGN KEY (freelancer_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_service_price CHECK (price >= 0)
) ENGINE=InnoDB;

-- 3. Projets (Freelance Zone)
CREATE TABLE IF NOT EXISTS project (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  budget_min DECIMAL(10,2) NOT NULL,
  budget_max DECIMAL(10,2) NOT NULL,
  status ENUM('open','in_progress','completed','cancelled') NOT NULL DEFAULT 'open',
  client_id INT UNSIGNED NOT NULL,
  freelancer_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_project_client FOREIGN KEY (client_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_project_freelancer FOREIGN KEY (freelancer_id) REFERENCES user(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT chk_project_budget CHECK (budget_min >= 0 AND budget_max >= budget_min)
) ENGINE=InnoDB;

-- 4. Messagerie et propositions sur projets
CREATE TABLE IF NOT EXISTS message (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sender_id INT UNSIGNED NOT NULL,
  receiver_id INT UNSIGNED NOT NULL,
  project_id INT UNSIGNED NULL,
  type ENUM('message','proposal') NOT NULL DEFAULT 'message',
  content TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_message_sender FOREIGN KEY (sender_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_message_receiver FOREIGN KEY (receiver_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_message_project FOREIGN KEY (project_id) REFERENCES project(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Sessions de chat (AI Career Assistant)
CREATE TABLE IF NOT EXISTS chat_session (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(120) NOT NULL DEFAULT 'Nouvelle conversation',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_chatsession_user FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Messages de chat IA
CREATE TABLE IF NOT EXISTS chat_message (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  session_id INT UNSIGNED NOT NULL,
  sender ENUM('user','bot') NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_chatmessage_session FOREIGN KEY (session_id) REFERENCES chat_session(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Campagnes (Creator Economy)
CREATE TABLE IF NOT EXISTS campaign (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  budget DECIMAL(10,2) NOT NULL,
  status ENUM('open','closed') NOT NULL DEFAULT 'open',
  brand_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_campaign_brand FOREIGN KEY (brand_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_campaign_budget CHECK (budget >= 0)
) ENGINE=InnoDB;

-- 8. Collaborations (Creator Economy)
CREATE TABLE IF NOT EXISTS collaboration (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  campaign_id INT UNSIGNED NOT NULL,
  creator_id INT UNSIGNED NOT NULL,
  proposal TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pending','accepted','rejected','completed') NOT NULL DEFAULT 'pending',
  payment_status ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_collab (campaign_id, creator_id),
  CONSTRAINT fk_collab_campaign FOREIGN KEY (campaign_id) REFERENCES campaign(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_collab_creator FOREIGN KEY (creator_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_collab_price CHECK (price >= 0)
) ENGINE=InnoDB;

-- 9. Métiers du numérique (Future Jobs Explorer)
CREATE TABLE IF NOT EXISTS career (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  demand_level ENUM('low','medium','high','very_high') NOT NULL DEFAULT 'medium'
) ENGINE=InnoDB;

-- 10. Compétences liées aux métiers
CREATE TABLE IF NOT EXISTS skill (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL DEFAULT '',
  career_id INT UNSIGNED NULL,
  CONSTRAINT fk_skill_career FOREIGN KEY (career_id) REFERENCES career(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 11. Ressources d'apprentissage : regroupe les cours et les challenges (Learn & Grow)
CREATE TABLE IF NOT EXISTS learning_item (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_type ENUM('course','challenge') NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  level ENUM('beginner','intermediate','advanced','easy','medium','hard') NOT NULL DEFAULT 'beginner',
  duration_hours INT UNSIGNED NOT NULL DEFAULT 0,
  xp_points INT UNSIGNED NOT NULL DEFAULT 0,
  skill_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_learning_skill FOREIGN KEY (skill_id) REFERENCES skill(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_learning_metrics CHECK (duration_hours >= 0 AND xp_points >= 0)
) ENGINE=InnoDB;

-- 12. Progression d'apprentissage : regroupe les inscriptions aux cours et les challenges relevés
CREATE TABLE IF NOT EXISTS learning_progress (
  user_id INT UNSIGNED NOT NULL,
  learning_item_id INT UNSIGNED NOT NULL,
  status ENUM('enrolled','completed') NOT NULL DEFAULT 'enrolled',
  recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, learning_item_id),
  CONSTRAINT fk_lp_user FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_lp_item FOREIGN KEY (learning_item_id) REFERENCES learning_item(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ===================== DONNÉES DE DÉMONSTRATION =====================
INSERT INTO user (id,name,email,password_hash,role,status) VALUES
 (1,'Admin DIGIUP','admin@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','admin','active'),
 (2,'Sami Ben Ali','sami@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','freelancer','active'),
 (3,'Ines Trabelsi','ines@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','freelancer','active'),
 (4,'TechNova','technova@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','client','active'),
 (5,'Maison Dar','dar@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','client','active'),
 (6,'Yassine Vlogs','yassine@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','creator','active'),
 (7,'Lina Creates','lina@digiup.tn','$2y$10$0mS/Ude/65bsMiM512pFLOzRkQY/Uo1sHJF90PgxU.XF.tHUiqxI.','creator','active');

INSERT INTO service (title,description,price,category,freelancer_id) VALUES
 ('Site vitrine responsive','Création d’un site vitrine moderne en HTML/CSS/PHP, adapté mobile, livré en 7 jours.',900,'Développement web',2),
 ('Application web sur mesure','Application PHP/MySQL en architecture MVC avec authentification et tableau de bord.',2500,'Développement web',2),
 ('Identité visuelle complète','Logo, palette, typographies et mini charte graphique pour votre marque.',700,'Design',3),
 ('Maquettes UI/UX Figma','Parcours utilisateur et maquettes haute fidélité pour application web ou mobile.',1200,'Design',3),
 ('Rédaction de contenus SEO','10 articles optimisés pour le référencement, en français.',450,'Rédaction',3),
 ('Audit de sécurité web','Analyse des failles courantes (XSS, injections SQL) et rapport de recommandations.',1500,'Cybersécurité',2);

INSERT INTO project (title,description,budget_min,budget_max,status,client_id,freelancer_id) VALUES
 ('Refonte du site e-commerce','Refonte d’une boutique en ligne : catalogue, panier, paiement en ligne et espace client.',3000,5000,'open',4,NULL),
 ('Tableau de bord de suivi des ventes','Dashboard interactif pour suivre les ventes par région et par produit.',1500,2500,'open',4,NULL),
 ('Logo et charte pour une marque artisanale','Création de l’identité visuelle d’une marque de décoration artisanale.',500,900,'in_progress',5,3),
 ('Application mobile de réservation','Prototype d’une application de réservation pour un restaurant.',2000,3500,'open',5,NULL);

INSERT INTO message (sender_id,receiver_id,project_id,type,content) VALUES
 (2,4,1,'proposal','Budget proposé : 4200 TND\n\nJe peux livrer la refonte en 6 semaines avec un design responsive et un paiement sécurisé.'),
 (4,2,NULL,'message','Bonjour Sami, votre portfolio est très intéressant. Êtes-vous disponible en janvier ?');

INSERT INTO campaign (title,description,budget,status,brand_id) VALUES
 ('Lancement collection d’été','Vidéos courtes (Reels/TikTok) présentant notre nouvelle collection de décoration.',2000,'open',5),
 ('Découverte de l’application TechNova','Tests et avis en vidéo de notre nouvelle application de gestion pour PME.',1500,'open',4),
 ('Ramadan en famille','Série de 3 publications sur l’art de la table pendant le Ramadan.',1200,'open',5);

INSERT INTO collaboration (campaign_id,creator_id,proposal,price,status,payment_status) VALUES
 (1,6,'Je propose 3 vidéos Reels avec mise en scène d’intérieur et un partage en story.',900,'accepted','unpaid'),
 (1,7,'Une série photo + 2 Reels, avec mon audience de 18k abonnés en décoration.',1100,'pending','unpaid'),
 (2,6,'Un test détaillé de 8 minutes sur YouTube et 2 shorts.',800,'completed','paid');

INSERT INTO career (id,title,description,demand_level) VALUES
 (1,'Développeur Full Stack','Conçoit et développe des applications web complètes, du frontend à la base de données.','very_high'),
 (2,'Data Analyst','Collecte, nettoie et analyse des données pour aider les entreprises à décider.','high'),
 (3,'UX/UI Designer','Conçoit des interfaces claires et agréables, centrées sur les besoins des utilisateurs.','high'),
 (4,'Spécialiste Cybersécurité','Protège les systèmes et les données contre les attaques et les failles.','very_high'),
 (5,'Créateur de contenu / Community Manager','Produit du contenu et anime des communautés pour les marques et les médias.','medium'),
 (6,'Ingénieur Cloud & DevOps','Déploie et automatise des infrastructures cloud fiables et évolutives.','very_high');

INSERT INTO skill (id,name,description,career_id) VALUES
 (1,'PHP & MySQL','Développement backend et bases de données relationnelles.',1),
 (2,'HTML, CSS & JavaScript','Les fondamentaux du frontend web.',1),
 (3,'SQL & Analyse de données','Interroger et analyser des jeux de données.',2),
 (4,'Visualisation de données','Créer des tableaux de bord clairs.',2),
 (5,'Design d’interface (Figma)','Maquettes, prototypes et design systems.',3),
 (6,'Sécurité web','Protection contre XSS, injections SQL, CSRF.',4),
 (7,'Création de contenu vidéo','Scénarisation, tournage et montage.',5),
 (8,'Docker & CI/CD','Conteneurs et déploiement automatisé.',6);

-- Cours (id 1..7) et Challenges (id 8..14) unifiés dans learning_item
INSERT INTO learning_item (id,item_type,title,description,level,duration_hours,xp_points,skill_id) VALUES
 (1,'course','PHP & MySQL pour débutants','Apprenez PHP, PDO et MySQL en construisant une petite application.','beginner',20,0,1),
 (2,'course','Architecture MVC en PHP','Structurer un projet PHP avec Models, Views et Controllers.','intermediate',12,0,1),
 (3,'course','Frontend moderne : HTML, CSS, JS','Construire des pages responsives et interactives.','beginner',18,0,2),
 (4,'course','SQL pour l’analyse de données','Requêtes, jointures et agrégations appliquées à des cas réels.','beginner',10,0,3),
 (5,'course','Figma : de la maquette au prototype','Concevoir et prototyper une application complète.','beginner',8,0,5),
 (6,'course','Sécuriser une application web','XSS, CSRF, injections SQL et bonnes pratiques de mots de passe.','advanced',9,0,6),
 (7,'course','Docker pour les développeurs','Conteneuriser une application et la déployer.','intermediate',7,0,8),
 (8,'challenge','Formulaire de contact sécurisé','Créez un formulaire PHP avec validation et protection contre le XSS.','easy',0,50,1),
 (9,'challenge','Mini-CRUD avec PDO','Réalisez un CRUD complet avec requêtes préparées.','medium',0,120,1),
 (10,'challenge','Page responsive en 2 heures','Intégrez une maquette sur mobile et desktop.','easy',0,60,2),
 (11,'challenge','Requête de classement','Écrivez une requête SQL retournant le top 5 des ventes par région.','medium',0,100,3),
 (12,'challenge','Refonte d’un écran','Améliorez l’ergonomie d’un écran existant et expliquez vos choix.','medium',0,90,5),
 (13,'challenge','Chasse aux failles','Identifiez 5 vulnérabilités dans une application volontairement vulnérable.','hard',0,250,6),
 (14,'challenge','Pipeline CI en 30 minutes','Mettez en place un pipeline de tests automatisés.','hard',0,220,8);

-- Inscriptions aux cours + challenges relevés unifiés dans learning_progress
INSERT INTO learning_progress (user_id,learning_item_id,status) VALUES
 (2,2,'enrolled'),
 (6,3,'enrolled'),
 (2,8,'completed'),
 (2,9,'completed'),
 (6,10,'completed');

INSERT INTO chat_session (id,user_id,title) VALUES (1,2,'Devenir freelance en PHP');
INSERT INTO chat_message (session_id,sender,content) VALUES
 (1,'user','Comment commencer en freelancing ?'),
 (1,'bot','[Démo] Commencez par définir une offre claire, préparez 2 ou 3 projets de portfolio et fixez un tarif de départ réaliste.');
