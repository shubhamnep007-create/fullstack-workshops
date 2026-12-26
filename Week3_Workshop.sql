-- Task 3 : Create
CREATE TABLE CourseLevel (
    LevelID   INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(30) NOT NULL
);

CREATE TABLE Course (
    CourseID    INT AUTO_INCREMENT PRIMARY KEY,
    Title       VARCHAR(100) NOT NULL,
    Description VARCHAR(255) NOT NULL,
    ImagePath   VARCHAR(150) NOT NULL,
    ImageAlt    VARCHAR(150) NOT NULL,
    LengthWeeks INT NOT NULL,
    LevelID     INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES CourseLevel(LevelID)
);

CREATE TABLE Resource (
    ResourceID   INT AUTO_INCREMENT PRIMARY KEY,
    Title        VARCHAR(120) NOT NULL,
    ResourceType VARCHAR(30) NOT NULL,
    CourseID     INT NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID)
);


-- Task 4 : Insert Sample Data
INSERT INTO CourseLevel (LevelName) VALUES
('Beginner'),
('Intermediate'),
('Advanced');

INSERT INTO Course (Title, Description, ImagePath, ImageAlt, LengthWeeks, LevelID) VALUES
('HTML Foundations', 'Learn how to structure a page with semantic elements.', 'images/course-html.svg', 'HTML course icon showing code brackets', 4, 1),
('CSS Layouts', 'Flexbox, Grid and media queries with small examples.', 'images/course-css.svg', 'CSS course icon showing curly braces', 5, 1),
('PHP Basics', 'Run code on the server and build your first dynamic page.', 'images/course-php.svg', 'PHP course icon showing the PHP opening tag', 6, 2),
('MySQL Databases', 'Create tables and store, read and update real data.', 'images/course-mysql.svg', 'MySQL course icon showing the letters SQL', 5, 2);

INSERT INTO Resource (Title, ResourceType, CourseID) VALUES
('HTML semantic elements cheat sheet', 'PDF', 1),
('HTML forms practice sheet', 'PDF', 1),
('How a website works', 'Video', 1),
('Flexbox properties at a glance', 'PDF', 2),
('CSS Grid cheat sheet', 'PDF', 2),
('PHP arrays quick guide', 'PDF', 3);


-- Task 5: Join queries 

-- INNER JOIN: only resources that have a course
SELECT r.Title AS ResourceTitle, r.ResourceType, c.Title AS CourseTitle
FROM Resource r
INNER JOIN Course c ON r.CourseID = c.CourseID;

-- LEFT JOIN: every course, even if it has no resources
SELECT c.Title AS CourseTitle, r.Title AS ResourceTitle
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID;

-- INNER JOIN: courses with their level names
SELECT c.Title AS CourseTitle, l.LevelName, c.LengthWeeks
FROM Course c
INNER JOIN CourseLevel l ON c.LevelID = l.LevelID;



-- Task 6: Create a view 

CREATE VIEW course_resources AS
SELECT c.Title AS CourseTitle,
       l.LevelName,
       r.Title AS ResourceTitle,
       r.ResourceType
FROM Course c
INNER JOIN CourseLevel l ON c.LevelID = l.LevelID
INNER JOIN Resource r    ON c.CourseID = r.CourseID;

-- Query the view to confirm it works
SELECT * FROM course_resources;

SELECT * FROM course_resources
WHERE LevelName = 'Beginner';



-- Task 7: Aggregation and GroupBy
-- How many resources does each course have?

SELECT c.Title AS CourseTitle, COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title;


-- Task 8: Common Table Expression(CTE)

-- Which courses have more than one resource?
WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS ResourceCount
    FROM Resource
    GROUP BY CourseID
)
SELECT c.Title AS CourseTitle, rc.ResourceCount
FROM ResourceCounts rc
INNER JOIN Course c ON rc.CourseID = c.CourseID
WHERE rc.ResourceCount > 1;


