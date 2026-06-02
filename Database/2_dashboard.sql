CREATE TABLE dashboard (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    semester INTEGER,
    course TEXT,
    exam TEXT,
    grade TEXT,
    EC REAL
);
INSERT INTO dashboard (semester, course, exam, grade, EC) VALUES
                                                               (1, 'Program & Career Orientation', 'Presentation', 'Passed', 2.5),
                                                               (1,'Computer Science Basics','Written','Passed',5),
                                                               (1,'Programing Basics','Written','Failed',5)