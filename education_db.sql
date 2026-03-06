-- ============================================================
--  education_db.sql
--  Database structure and seed data for the Education Website
--  Run this file to set up the full database from scratch.
-- ============================================================

-- Create and select the database
CREATE DATABASE IF NOT EXISTS education_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE education_db;

-- ─────────────────────────────────────────────
--  TABLE: courses
--  Stores all available courses on the platform
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS courses (
  id          INT          NOT NULL AUTO_INCREMENT,
  course_name VARCHAR(150) NOT NULL,
  description TEXT         NOT NULL,
  icon        VARCHAR(10)  NOT NULL DEFAULT '📚',  -- emoji icon for the course card
  level       VARCHAR(20)  NOT NULL DEFAULT 'Beginner',
  duration    VARCHAR(40)  NOT NULL DEFAULT '4 Weeks',
  created_at  TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  TABLE: messages
--  Stores contact-form submissions from visitors
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS messages (
  id         INT          NOT NULL AUTO_INCREMENT,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  message    TEXT         NOT NULL,
  sent_at    TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ─────────────────────────────────────────────
--  SEED DATA: courses
--  Sample courses shown on the Courses page
-- ─────────────────────────────────────────────
INSERT INTO courses (course_name, description, icon, level, duration) VALUES
(
  'Web Development Fundamentals',
  'Master the building blocks of the modern web. You will learn HTML5 semantics, CSS layouts including Flexbox and Grid, and core JavaScript concepts — enough to build and deploy your first responsive website.',
  '💻', 'Beginner', '8 Weeks'
),
(
  'Python for Data Science',
  'Dive into Python programming with a focus on data analysis. Cover pandas, NumPy, Matplotlib, and an introduction to machine-learning workflows using scikit-learn with real-world datasets.',
  '🐍', 'Intermediate', '10 Weeks'
),
(
  'UI / UX Design Principles',
  'Learn how to design products people love. Topics include user research, wireframing, high-fidelity prototyping in Figma, accessibility standards, and usability testing methodologies.',
  '🎨', 'Beginner', '6 Weeks'
),
(
  'Digital Marketing Essentials',
  'Build a complete digital-marketing skill set: SEO, Google Ads, social-media strategy, email campaigns, analytics dashboards, and conversion-rate optimisation — all grounded in real campaign case studies.',
  '📈', 'Beginner', '5 Weeks'
),
(
  'Cloud Computing with AWS',
  'Gain hands-on experience with Amazon Web Services. Deploy applications on EC2, manage storage with S3, configure networking via VPC, and explore serverless architectures using Lambda and API Gateway.',
  '☁️', 'Advanced', '12 Weeks'
),
(
  'Cybersecurity Fundamentals',
  'Understand the threat landscape and how to defend against it. Study network security, ethical hacking basics, cryptography, incident response, and best practices for secure software development.',
  '🔐', 'Intermediate', '9 Weeks'
);
