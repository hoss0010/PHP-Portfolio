CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firstname TEXT,
    lastname TEXT,
    username TEXT,
    email TEXT,
    password ,
    role TEXT
);
INSERT INTO users (firstname, lastname, username, email, password, role) VALUES ('Shahadat', 'Hossain', 'hoss0010', 'hoss0010@hz.nl', '$2y$10$wpGbHZ/HuilnMR9JIJOefugWfUa2DCOgICtNQFIlW/NUJzj3lPzQq', 'admin' );