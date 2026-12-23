
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  author VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL
);

INSERT INTO books (name, author, category) VALUES
('A Brief History of Time', 'Stephen Hawking', 'Science'),
('The Story of Art', 'E. H. Gombrich', 'Arts'),
('Open', 'Andre Agassi', 'Sports');
