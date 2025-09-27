CREATE TABLE subcateegories(
   id               INTEGER  NOT NULL PRIMARY KEY 
  ,category_id      INTEGER  NOT NULL
  ,subcategory_name VARCHAR(15) NOT NULL
);
INSERT INTO subcateegories(id,category_id,subcategory_name) VALUES (1,8,'chandi paiinjan');
INSERT INTO subcateegories(id,category_id,subcategory_name) VALUES (2,8,'chandi chain');
INSERT INTO subcateegories(id,category_id,subcategory_name) VALUES (3,8,'chandi ring');
INSERT INTO subcateegories(id,category_id,subcategory_name) VALUES (4,8,'jodvi');
