CREATE TABLE blog (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    description TEXT,
    image TEXT,
    category TEXT,
    publish_date DATE
);
INSERT INTO blog (title, description, image, category, publish_date) VALUES ('Why is Continuous Learning Important for Software Developers?', ' Continuous learning is one of the most critical aspects of being a successful software developer. Technology evolves at a rapid pace — new programming languages', 'continious_learing.jpg','Technology','16 July 2025'),
                                                                            ('How Important Is Writing Clean and Maintainable Code?', '  Writing clean and maintainable code is essential for software developers because it ensures that code is readable, scalable, and easy to debug. In professional environments, software is rarely written by a single person — other developers may need to read and extend your code in the future', 'clean_and_maintainable_code.jpg','Technology','18 July 2025'),
                                                                            ('Why Should Developers Focus on Problem-Solving Instead of Just Coding?', ' Software development is fundamentally about solving problems, not just writing code. A developer who understands the problem thoroughly can design better solutions that are efficient', 'problem_solving.jpg','Technology','18 July 2025'),
                                                                            ('How Does Communication Effect Software Development Work?', ' Communication is one of the most critical skills for software developers. Developers must explain complex technical concepts to clients', 'communication_effect.jpg','Technology','20 July 2025'),
                                                                            ('Why Is Time Management Critical in Software Projects?', ' Time management is vital in software projects because developers often face tight deadlines, complex tasks, and multiple priorities. Proper time management allows developers to estimate tasks accurately', 'time_management.jpg','Technology','23 July 2025'),
                                                                            ('What Role Does Teamwork Play in a Developer’s Career?', ' Teamwork is essential in software development because most projects involve collaboration among multiple developers, designers, testers, and stakeholders. Being able to work effectively in a team ensures', 'teamwork.jpg','Technology','27 July 2025')