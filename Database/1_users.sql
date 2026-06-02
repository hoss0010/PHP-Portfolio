CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firstname TEXT,
    lastname TEXT,
    username TEXT,
    email TEXT,
    password ,
    role TEXT
);
INSERT INTO users (firstname, lastname, username, email, password, role) VALUES ('Shahadat', 'Hossain', 'shahadat103518', 'hoss0010@gmail.com', 'abcd', 'admin' );