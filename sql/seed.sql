USE sprint4_db;

INSERT INTO categories (nom, description, date_creation) VALUES
('Web Development', 'Building modern web applications across frontend, backend, and full-stack.', '2026-01-10'),
('Data Science & AI', 'Data analysis, statistics, machine learning, and artificial intelligence.', '2026-01-15'),
('UI/UX Design', 'Usability principles, wireframing, prototyping, and design systems.', '2026-02-01'),
('Cybersecurity', 'System and network protection, vulnerability auditing, and security best practices.', '2026-02-12'),
('Digital Marketing', 'Technical SEO, paid campaigns, content marketing, and analytics.', '2026-03-01'),
('DevOps & Cloud', 'Automation, containerization, CI/CD pipelines, and cloud infrastructure.', '2026-03-18'),
('Project & Product Management', 'Agile methodologies, product discovery, roadmapping, and leadership.', '2026-04-05');

INSERT INTO courses (category_id, titre, description, formateur, niveau, langue, hours, prix, note, status, date_publication) VALUES 
(1, 'HTML5 & CSS3 Fundamentals', 'Learn core web page structure and modern responsive layout techniques.', 'Youssef El Mansouri', 'debutant', 'fr', 12, 0.00, 4.7, 'brouillon', '2026-01-20'),
(1, 'Modern JavaScript ES6+', 'Master arrow functions, promises, async/await, and modular code.', 'Youssef El Mansouri', 'intermediaire', 'en', 20, 140.00, 4.8, 'publie', '2026-02-14'),
(1, 'React Architecture & Performance', 'Advanced components, state management, rendering optimization, and testing.', 'Salma Benali', 'avance', 'en', 28, 89.00, 4.9, 'publie', '2026-04-08'),
(1, 'REST APIs with Node.js & Express', 'Design, build, and secure complete RESTful backend services.', 'Youssef El Mansouri', 'intermediaire', 'fr', 18, 59.00, 0.0, 'brouillon', NULL),
(2, 'Introduction to Python for Data', 'Core Python syntax and data handling basics for beginners.', 'Karim Tazi', 'debutant', 'ar', 14, 0.00, 4.6, 'publie', '2026-02-25'),
(2, 'Data Analysis with Pandas & Matplotlib', 'Clean, transform, and visualize tabular datasets effectively.', 'Karim Tazi', 'intermediaire', 'en', 22, 69.00, 4.7, 'publie', '2026-03-22'),
(2, 'Applied Machine Learning', 'Regression, classification, cross-validation, and model evaluation.', 'Nadia Chraibi', 'avance', 'fr', 32, 99.00, 4.9, 'publie', '2026-05-11'),
(2, 'Neural Networks & Deep Learning', 'Understand multi-layer perceptrons and convolutional neural networks.', 'Nadia Chraibi', 'avance', 'en', 30, 109.00, 0.0, 'brouillon', NULL),
(3, 'UI/UX Design Essentials', 'Core visual hierarchy, typography, and usability principles.', 'Lina Berrada', 'debutant', 'en', 10, 0.00, 4.5, 'publie', '2026-03-09'),
(3, 'Figma & Advanced Design Systems', 'Variables, modular components, auto-layout, and system documentation.', 'Lina Berrada', 'intermediaire', 'fr', 19, 55.00, 4.8, 'publie', '2026-06-03'),
(3, 'User Research & Usability Testing', 'User interview methods, test scenarios, and usability findings.', 'Lina Berrada', 'intermediaire', 'ar', 15, 180.00, 4.6, 'publie', '2026-07-16'),
(4, 'Web Application Security (OWASP)', 'Identify and fix XSS, CSRF, injection flaws, and auth weaknesses.', 'Omar Alaoui', 'intermediaire', 'fr', 24, 79.00, 4.8, 'publie', '2026-04-27'),
(4, 'Network Security Fundamentals', 'Protocols, firewalls, and securing home and office networks.', 'Omar Alaoui', 'debutant', 'ar', 11, 0.00, 4.4, 'publie', '2026-05-19'),
(4, 'Ethical Hacking & Threat Modeling', 'Reconnaissance, vulnerability assessment, and defense strategies.', 'Mehdi Fassi', 'avance', 'en', 26, 95.00, 4.9, 'publie', '2026-08-12'),
(4, 'Incident Response & Recovery', 'Detection workflows, containment steps, and post-incident recovery.', 'Mehdi Fassi', 'avance', 'fr', 20, 85.00, 0.0, 'brouillon', NULL),
(5, 'Technical SEO & Content Strategy JavaScript', 'SEO audits, keyword research, and on-page search optimization.', 'Hajar Ziani', 'intermediaire', 'en', 16, 150.00, 4.6, 'publie', '2026-06-21'),
(5, 'Digital Analytics & CRO', 'Track funnels, measure campaign ROI, and improve conversion rates.', 'Hajar Ziani', 'intermediaire', 'en', 14, 59.00, 4.7, 'publie', '2026-09-07'),
(5, 'Social Media Marketing Basics', 'Build effective content calendars and grow audience engagement.', 'Hajar Ziani', 'debutant', 'ar', 9, 0.00, 4.3, 'publie', '2026-07-29'),
(6, 'Docker for Developers', 'Images, volumes, networks, and local orchestration with Compose.', 'Mehdi Fassi', 'debutant', 'fr', 15, 0.00, 4.8, 'publie', '2026-08-24'),
(6, 'CI/CD Pipelines with GitHub Actions', 'Automated testing, build artifacts, and zero-downtime deployments.', 'Salma Benali', 'intermediaire', 'en', 17, 65.00, 4.7, 'publie', '2026-10-10'),
(6, 'Kubernetes in Production JavaScript', 'Pods, deployments, ingress, monitoring, and high availability.', 'Mehdi Fassi', 'avance', 'fr', 29, 120.00, 4.9, 'publie', '2026-11-05'),
(6, 'Infrastructure as Code with Terraform', 'Provision cloud resources declaratively and safely.', 'Salma Benali', 'intermediaire', 'en', 21, 140.00, 0.0, 'brouillon', NULL),
(7, 'Agile & Scrum in Practice', 'Roles, ceremonies, backlog refinement, and continuous improvement.', 'Nadia Chraibi', 'debutant', 'fr', 12, 0.00, 4.5, 'publie', '2026-09-18'),
(7, 'Product Strategy & Roadmap Planning', 'Prioritization frameworks, OKRs, and stakeholder alignment.', 'Karim Tazi', 'intermediaire', 'en', 18, 250.00, 4.8, 'publie', '2026-10-26'),
(7, 'Leading Technical & Product Teams', 'Team organization, priority setting, and performance tracking.', 'Omar Alaoui', 'avance', 'ar', 16, 100.00, 4.7, 'publie', '2026-11-22');

INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K', "admin");

INSERT INTO users (username, email, password) VALUES ('user_1', 'user_1@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_2', 'user_2@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_3', 'user_3@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_4', 'user_4@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_5', 'user_5@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_6', 'user_6@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_7', 'user_7@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');
INSERT INTO users (username, email, password) VALUES ('user_8', 'user_8@email.com', '$2y$10$QklyWqOW/sqIm7EFbLPNqONo64RINTjuYUcxq5HsvNVSFPfz94Y2K');

INSERT INTO lessons (course_id, titre, position, minutes) VALUES (1, 'Lessons 1', 1, 60);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (1, 'Lessons 2', 2, 90);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (1, 'Lessons 3', 3, 120);

INSERT INTO lessons (course_id, titre, position, minutes) VALUES (2, 'Lessons 4', 1, 60);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (2, 'Lessons 5', 2, 90);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (2, 'Lessons 6', 3, 120);

INSERT INTO lessons (course_id, titre, position, minutes) VALUES (3, 'Lessons 7', 1, 60);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (3, 'Lessons 8', 2, 90);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (3, 'Lessons 9', 3, 120);

INSERT INTO lessons (course_id, titre, position, minutes) VALUES (4, 'Lessons 10', 1, 60);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (4, 'Lessons 11', 2, 90);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (4, 'Lessons 12', 3, 120);

INSERT INTO lessons (course_id, titre, position, minutes) VALUES (5, 'Lessons 13', 1, 60);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (5, 'Lessons 14', 2, 90);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (5, 'Lessons 15', 3, 120);

INSERT INTO lessons (course_id, titre, position, minutes) VALUES (6, 'Lessons 16', 1, 60);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (6, 'Lessons 17', 2, 90);
INSERT INTO lessons (course_id, titre, position, minutes) VALUES (6, 'Lessons 18', 3, 120);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (2, 1, 100);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (2, 2, 40);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (3, 1, 20);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (4, 1, 100);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (4, 2, 100);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (4, 3, 85);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (5, 1, 30);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (6, 2, 45);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (7, 1, 35);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (8, 4, 100);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (8, 2, 5);

INSERT INTO enrollments (user_id, course_id, progress) VALUES (9, 5, 65);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (9, 2, 10);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (3, 2, 50);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (3, 3, 75);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (5, 2, 60);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (5, 3, 15);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (6, 3, 80);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (6, 5, 40);
INSERT INTO enrollments (user_id, course_id, progress) VALUES (7, 4, 90);