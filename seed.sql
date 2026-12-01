USE e_learning;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@learnspace.local', '$2y$10$09ai8Pb.6wTyIOvLJA8q0OSkBev18ydcKwqUnYlvsWRHCP0azSwa2', 'admin'),
('maya.instructor', 'maya@learnspace.local', '$2y$10$09ai8Pb.6wTyIOvLJA8q0OSkBev18ydcKwqUnYlvsWRHCP0azSwa2', 'instructor'),
('sam.student', 'sam@learnspace.local', '$2y$10$09ai8Pb.6wTyIOvLJA8q0OSkBev18ydcKwqUnYlvsWRHCP0azSwa2', 'student');

INSERT INTO courses (instructor_id, title, description, price) VALUES
(2, 'Web Design Foundations', 'Build a strong foundation in layout, visual hierarchy, accessible colour, and responsive page design.', 0.00),
(2, 'JavaScript for Everyday Interfaces', 'Learn the browser fundamentals behind useful forms, interactive components, and clear feedback.', 19.00),
(2, 'Getting Started with PHP and MySQL', 'Connect forms to reliable server-side logic and build your first data-driven application.', 24.50);

INSERT INTO lessons (course_id, title, content, order_no) VALUES
(1, 'Designing a clear page', 'Start with the learner’s goal. Organise content into a readable hierarchy and give each section room to breathe.', 1),
(1, 'Responsive layouts', 'Use flexible CSS Grid and Flexbox layouts, then test the page at narrow and wide viewport sizes.', 2),
(2, 'Events and the DOM', 'Select page elements and respond to user actions with addEventListener and safe DOM updates.', 1),
(2, 'Forms and feedback', 'Validate user input and make loading, success, and error states easy to understand.', 2),
(3, 'PHP request handling', 'Read form values on the server and validate them before using submitted data.', 1),
(3, 'Prepared database queries', 'Use PDO prepared statements so submitted values stay data instead of becoming SQL syntax.', 2);

INSERT INTO enrolments (course_id, student_id, progress_pct) VALUES
(1, 3, 35),
(2, 3, 10);
