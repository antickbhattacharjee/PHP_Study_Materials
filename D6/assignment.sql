CREATE TABLE StudentMarks (
    StudentID INT PRIMARY KEY,
    StudentName VARCHAR(50),
    Math INT,
    Science INT,
    English INT
);

INSERT INTO StudentMarks (StudentID, StudentName, Math, Science, English)
VALUES 
(1, 'Alice', 85, 90, 88),
(2, 'Bob', 72, 65, 70),
(3, 'Charlie', 95, 89, 92);

SELECT StudentName, (Math + Science + English) AS TotalMarks
FROM StudentMarks
ORDER BY TotalMarks DESC
LIMIT 1;

SELECT StudentName, (Math + Science + English) AS TotalMarks
FROM StudentMarks
ORDER BY TotalMarks ASC
LIMIT 1;