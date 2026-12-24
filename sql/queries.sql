USE sprint4_db;

SELECT d.nom AS category, c.titre, c.description, c.formateur, c.niveau, c.langue, c.hours, c.prix, c.note, c.status, c.date_publication
FROM courses AS c
LEFT JOIN categories AS d
ON c.category_id = d.id;

-- +------------------------------+---------------------------------------------+-----------------------------------------------------------------------------+---------------------+---------------+--------+-------+--------+------+-----------+---------------------+
-- | category                     | titre                                       | description                                                                 | formateur           | niveau        | langue | hours | prix   | note | status    | date_publication    |
-- +------------------------------+---------------------------------------------+-----------------------------------------------------------------------------+---------------------+---------------+--------+-------+--------+------+-----------+---------------------+
-- | Web Development              | HTML5 & CSS3 Fundamentals                   | Learn core web page structure and modern responsive layout techniques.      | Youssef El Mansouri | debutant      | fr     |    12 |   0.00 |  4.7 | brouillon | 2026-01-20 00:00:00 |
-- | Web Development              | Modern JavaScript ES6+                      | Master arrow functions, promises, async/await, and modular code.            | Youssef El Mansouri | intermediaire | en     |    20 | 140.00 |  4.8 | publie    | 2026-02-14 00:00:00 |
-- | Web Development              | React Architecture & Performance            | Advanced components, state management, rendering optimization, and testing. | Salma Benali        | avance        | en     |    28 |  89.00 |  4.9 | publie    | 2026-04-08 00:00:00 |
-- | Web Development              | REST APIs with Node.js & Express            | Design, build, and secure complete RESTful backend services.                | Youssef El Mansouri | intermediaire | fr     |    18 |  59.00 |  0.0 | brouillon | NULL                |
-- | Data Science & AI            | Introduction to Python for Data             | Core Python syntax and data handling basics for beginners.                  | Karim Tazi          | debutant      | ar     |    14 |   0.00 |  4.6 | publie    | 2026-02-25 00:00:00 |
-- | Data Science & AI            | Data Analysis with Pandas & Matplotlib      | Clean, transform, and visualize tabular datasets effectively.               | Karim Tazi          | intermediaire | en     |    22 |  69.00 |  4.7 | publie    | 2026-03-22 00:00:00 |
-- | Data Science & AI            | Applied Machine Learning                    | Regression, classification, cross-validation, and model evaluation.         | Nadia Chraibi       | avance        | fr     |    32 |  99.00 |  4.9 | publie    | 2026-05-11 00:00:00 |
-- | Data Science & AI            | Neural Networks & Deep Learning             | Understand multi-layer perceptrons and convolutional neural networks.       | Nadia Chraibi       | avance        | en     |    30 | 109.00 |  0.0 | brouillon | NULL                |
-- | UI/UX Design                 | UI/UX Design Essentials                     | Core visual hierarchy, typography, and usability principles.                | Lina Berrada        | debutant      | en     |    10 |   0.00 |  4.5 | publie    | 2026-03-09 00:00:00 |
-- | UI/UX Design                 | Figma & Advanced Design Systems             | Variables, modular components, auto-layout, and system documentation.       | Lina Berrada        | intermediaire | fr     |    19 |  55.00 |  4.8 | publie    | 2026-06-03 00:00:00 |
-- | UI/UX Design                 | User Research & Usability Testing           | User interview methods, test scenarios, and usability findings.             | Lina Berrada        | intermediaire | ar     |    15 | 180.00 |  4.6 | publie    | 2026-07-16 00:00:00 |
-- | Cybersecurity                | Web Application Security (OWASP)            | Identify and fix XSS, CSRF, injection flaws, and auth weaknesses.           | Omar Alaoui         | intermediaire | fr     |    24 |  79.00 |  4.8 | publie    | 2026-04-27 00:00:00 |
-- | Cybersecurity                | Network Security Fundamentals               | Protocols, firewalls, and securing home and office networks.                | Omar Alaoui         | debutant      | ar     |    11 |   0.00 |  4.4 | publie    | 2026-05-19 00:00:00 |
-- | Cybersecurity                | Ethical Hacking & Threat Modeling           | Reconnaissance, vulnerability assessment, and defense strategies.           | Mehdi Fassi         | avance        | en     |    26 |  95.00 |  4.9 | publie    | 2026-08-12 00:00:00 |
-- | Cybersecurity                | Incident Response & Recovery                | Detection workflows, containment steps, and post-incident recovery.         | Mehdi Fassi         | avance        | fr     |    20 |  85.00 |  0.0 | brouillon | NULL                |
-- | Digital Marketing            | Technical SEO & Content Strategy JavaScript | SEO audits, keyword research, and on-page search optimization.              | Hajar Ziani         | intermediaire | en     |    16 | 150.00 |  4.6 | publie    | 2026-06-21 00:00:00 |
-- | Digital Marketing            | Digital Analytics & CRO                     | Track funnels, measure campaign ROI, and improve conversion rates.          | Hajar Ziani         | intermediaire | en     |    14 |  59.00 |  4.7 | publie    | 2026-09-07 00:00:00 |
-- | Digital Marketing            | Social Media Marketing Basics               | Build effective content calendars and grow audience engagement.             | Hajar Ziani         | debutant      | ar     |     9 |   0.00 |  4.3 | publie    | 2026-07-29 00:00:00 |
-- | DevOps & Cloud               | Docker for Developers                       | Images, volumes, networks, and local orchestration with Compose.            | Mehdi Fassi         | debutant      | fr     |    15 |   0.00 |  4.8 | publie    | 2026-08-24 00:00:00 |
-- | DevOps & Cloud               | CI/CD Pipelines with GitHub Actions         | Automated testing, build artifacts, and zero-downtime deployments.          | Salma Benali        | intermediaire | en     |    17 |  65.00 |  4.7 | publie    | 2026-10-10 00:00:00 |
-- | DevOps & Cloud               | Kubernetes in Production JavaScript         | Pods, deployments, ingress, monitoring, and high availability.              | Mehdi Fassi         | avance        | fr     |    29 | 120.00 |  4.9 | publie    | 2026-11-05 00:00:00 |
-- | DevOps & Cloud               | Infrastructure as Code with Terraform       | Provision cloud resources declaratively and safely.                         | Salma Benali        | intermediaire | en     |    21 | 140.00 |  0.0 | brouillon | NULL                |
-- | Project & Product Management | Agile & Scrum in Practice                   | Roles, ceremonies, backlog refinement, and continuous improvement.          | Nadia Chraibi       | debutant      | fr     |    12 |   0.00 |  4.5 | publie    | 2026-09-18 00:00:00 |
-- | Project & Product Management | Product Strategy & Roadmap Planning         | Prioritization frameworks, OKRs, and stakeholder alignment.                 | Karim Tazi          | intermediaire | en     |    18 | 250.00 |  4.8 | publie    | 2026-10-26 00:00:00 |
-- | Project & Product Management | Leading Technical & Product Teams           | Team organization, priority setting, and performance tracking.              | Omar Alaoui         | avance        | ar     |    16 | 100.00 |  4.7 | publie    | 2026-11-22 00:00:00 |
-- +------------------------------+---------------------------------------------+-----------------------------------------------------------------------------+---------------------+---------------+--------+-------+--------+------+-----------+---------------------+

SELECT * FROM lessons ORDER BY position DESC;

-- +----+-----------+------------+----------+---------+
-- | id | course_id | titre      | position | minutes |
-- +----+-----------+------------+----------+---------+
-- | 18 |         6 | Lessons 18 |        3 |     120 |
-- |  3 |         1 | Lessons 3  |        3 |     120 |
-- | 15 |         5 | Lessons 15 |        3 |     120 |
-- |  6 |         2 | Lessons 6  |        3 |     120 |
-- | 12 |         4 | Lessons 12 |        3 |     120 |
-- |  9 |         3 | Lessons 9  |        3 |     120 |
-- |  2 |         1 | Lessons 2  |        2 |      90 |
-- | 17 |         6 | Lessons 17 |        2 |      90 |
-- | 14 |         5 | Lessons 14 |        2 |      90 |
-- | 11 |         4 | Lessons 11 |        2 |      90 |
-- |  8 |         3 | Lessons 8  |        2 |      90 |
-- |  5 |         2 | Lessons 5  |        2 |      90 |
-- | 10 |         4 | Lessons 10 |        1 |      60 |
-- | 13 |         5 | Lessons 13 |        1 |      60 |
-- |  7 |         3 | Lessons 7  |        1 |      60 |
-- | 16 |         6 | Lessons 16 |        1 |      60 |
-- |  4 |         2 | Lessons 4  |        1 |      60 |
-- |  1 |         1 | Lessons 1  |        1 |      60 |
-- +----+-----------+------------+----------+---------+

SELECT
    c.titre AS course_titre,
    e.progress AS progress
FROM courses AS c
INNER JOIN enrollments AS e 
ON e.course_id = c.id AND e.user_id = 3;

-- +---------------------------+----------+
-- | course_titre              | progress |
-- +---------------------------+----------+
-- | HTML5 & CSS3 Fundamentals |       20 |
-- +---------------------------+----------+

SELECT c.titre AS course_titre, COUNT(e.id) AS total_members
FROM courses AS c
LEFT JOIN enrollments AS e
ON c.id = e.course_id
GROUP BY c.id;

-- +---------------------------------------------+---------------+
-- | course_titre                                | total_members |
-- +---------------------------------------------+---------------+
-- | HTML5 & CSS3 Fundamentals                   |             5 |
-- | Modern JavaScript ES6+                      |             4 |
-- | React Architecture & Performance            |             1 |
-- | REST APIs with Node.js & Express            |             1 |
-- | Introduction to Python for Data             |             1 |
-- | Data Analysis with Pandas & Matplotlib      |             0 |
-- | Applied Machine Learning                    |             0 |
-- | Neural Networks & Deep Learning             |             0 |
-- | UI/UX Design Essentials                     |             0 |
-- | Figma & Advanced Design Systems             |             0 |
-- | User Research & Usability Testing           |             0 |
-- | Web Application Security (OWASP)            |             0 |
-- | Network Security Fundamentals               |             0 |
-- | Ethical Hacking & Threat Modeling           |             0 |
-- | Incident Response & Recovery                |             0 |
-- | Technical SEO & Content Strategy JavaScript |             0 |
-- | Digital Analytics & CRO                     |             0 |
-- | Social Media Marketing Basics               |             0 |
-- | Docker for Developers                       |             0 |
-- | CI/CD Pipelines with GitHub Actions         |             0 |
-- | Kubernetes in Production JavaScript         |             0 |
-- | Infrastructure as Code with Terraform       |             0 |
-- | Agile & Scrum in Practice                   |             0 |
-- | Product Strategy & Roadmap Planning         |             0 |
-- | Leading Technical & Product Teams           |             0 |
-- +---------------------------------------------+---------------+

SELECT c.titre AS course_titre, COALESCE(SUM(l.minutes), 0) AS total_minutes
FROM courses AS c
LEFT JOIN lessons AS l
ON c.id = l.course_id
GROUP BY c.id;

-- +---------------------------------------------+---------------+
-- | course_titre                                | total_minutes |
-- +---------------------------------------------+---------------+
-- | HTML5 & CSS3 Fundamentals                   |           270 |
-- | Modern JavaScript ES6+                      |           270 |
-- | React Architecture & Performance            |           270 |
-- | REST APIs with Node.js & Express            |           270 |
-- | Introduction to Python for Data             |           270 |
-- | Data Analysis with Pandas & Matplotlib      |           270 |
-- | Applied Machine Learning                    |             0 |
-- | Neural Networks & Deep Learning             |             0 |
-- | UI/UX Design Essentials                     |             0 |
-- | Figma & Advanced Design Systems             |             0 |
-- | User Research & Usability Testing           |             0 |
-- | Web Application Security (OWASP)            |             0 |
-- | Network Security Fundamentals               |             0 |
-- | Ethical Hacking & Threat Modeling           |             0 |
-- | Incident Response & Recovery                |             0 |
-- | Technical SEO & Content Strategy JavaScript |             0 |
-- | Digital Analytics & CRO                     |             0 |
-- | Social Media Marketing Basics               |             0 |
-- | Docker for Developers                       |             0 |
-- | CI/CD Pipelines with GitHub Actions         |             0 |
-- | Kubernetes in Production JavaScript         |             0 |
-- | Infrastructure as Code with Terraform       |             0 |
-- | Agile & Scrum in Practice                   |             0 |
-- | Product Strategy & Roadmap Planning         |             0 |
-- | Leading Technical & Product Teams           |             0 |
-- +---------------------------------------------+---------------+

SELECT u.username, COUNT(c.id) AS total_courses
FROM enrollments AS e
LEFT JOIN courses AS c
    ON c.id = e.course_id
INNER JOIN users AS u
    ON u.id = e.user_id
GROUP BY u.id
HAVING COUNT(c.id) >= 2;

-- +----------+---------------+
-- | username | total_courses |
-- +----------+---------------+
-- | user_1   |             2 |
-- | user_3   |             3 |
-- | user_7   |             2 |
-- +----------+---------------+