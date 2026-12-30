SET NAMES utf8mb4;
USE skillnest;


-- test1 : duplicate enrollment
INSERT INTO enrollments (user_id, course_id, progress)
VALUES (2, 1, 100);

-- test2 : progress > 100
UPDATE enrollments SET progress = 120 WHERE id = 1;

-- test3 : delete course with existing enrollments
DELETE FROM courses WHERE id = 1;