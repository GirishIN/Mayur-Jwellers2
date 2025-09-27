CREATE TABLE admin(
   id       BIT  NOT NULL PRIMARY KEY
  ,username VARCHAR(5) NOT NULL
  ,password DATE  NOT NULL
);
INSERT INTO admin(id,username,password) VALUES (1,'admin','admin@123');
