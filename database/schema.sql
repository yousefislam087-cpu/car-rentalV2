-- DriveNow Car Rental System - MySQL schema + demo data
CREATE DATABASE IF NOT EXISTS car_rental CHARACTER SET utf8mb4;
USE car_rental;
DROP TABLE IF EXISTS payment, reservation, car, customer, office;

CREATE TABLE office (
  office_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  city VARCHAR(60) NOT NULL
);
CREATE TABLE customer (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password CHAR(64) NOT NULL,              -- SHA2-256 hash
  phone VARCHAR(25) NOT NULL,
  license_no VARCHAR(30) NOT NULL,
  country VARCHAR(50) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer'
);
CREATE TABLE car (
  car_id INT AUTO_INCREMENT PRIMARY KEY,
  plate_id VARCHAR(20) NOT NULL UNIQUE,
  brand VARCHAR(40) NOT NULL,
  model VARCHAR(40) NOT NULL,
  year SMALLINT NOT NULL,
  category ENUM('Economy','Compact','SUV','Luxury','Van') NOT NULL,
  color VARCHAR(20) NOT NULL,
  seats TINYINT NOT NULL,
  transmission ENUM('Automatic','Manual') NOT NULL,
  fuel ENUM('Petrol','Diesel','Hybrid','Electric') NOT NULL,
  price_per_day DECIMAL(8,2) NOT NULL CHECK (price_per_day > 0),
  top_speed INT, horsepower INT, accel DECIMAL(3,1),
  engine VARCHAR(50), doors TINYINT, luggage INT, features VARCHAR(255),
  image_url VARCHAR(500) NULL,
  status ENUM('active','rented','out_of_service') NOT NULL DEFAULT 'active',
  office_id INT NOT NULL,
  FOREIGN KEY (office_id) REFERENCES office(office_id)
);
CREATE TABLE reservation (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  car_id INT NOT NULL,
  pickup_date DATE NOT NULL,
  return_date DATE NOT NULL,
  status ENUM('reserved','picked_up','returned','cancelled') NOT NULL DEFAULT 'reserved',
  total DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customer(customer_id),
  FOREIGN KEY (car_id) REFERENCES car(car_id),
  CHECK (return_date >= pickup_date)
);
CREATE TABLE payment (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  reservation_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL CHECK (amount > 0),
  payment_date DATE NOT NULL,
  method ENUM('Cash','Credit Card','Online') NOT NULL,
  FOREIGN KEY (reservation_id) REFERENCES reservation(reservation_id)
);

INSERT INTO office (name, city) VALUES
('Alexandria Branch','Alexandria, Egypt'),('Cairo Branch','Cairo, Egypt'),('Dubai Branch','Dubai, UAE');

INSERT INTO customer (name,email,password,phone,license_no,country,role) VALUES
('Admin','admin@drivenow.com',SHA2('admin123',256),'0100000000','ADM-001','Egypt','admin'),
('Sara Ahmed','sara@mail.com',SHA2('1234',256),'01011111111','LIC-1001','Egypt','customer'),
('Omar Khaled','omar@mail.com',SHA2('1234',256),'01022222222','LIC-1002','Egypt','customer'),
('John Smith','john@mail.com',SHA2('1234',256),'+971500000001','LIC-1003','UAE','customer'),
('Mona Ali','mona@mail.com',SHA2('1234',256),'01033333333','LIC-1004','Egypt','customer');

INSERT INTO car (plate_id,brand,model,year,category,color,seats,transmission,fuel,price_per_day,top_speed,horsepower,accel,engine,doors,luggage,features,status,office_id) VALUES
('ALX-1001','Toyota','Yaris',2022,'Economy','Red',5,'Automatic','Petrol',30,175,106,11.0,'1.5L 4-cylinder',5,286,'Bluetooth, A/C, Backup camera, USB','active',1),
('ALX-1002','Hyundai','Elantra',2023,'Compact','White',5,'Automatic','Petrol',40,200,147,9.5,'2.0L 4-cylinder',4,400,'Apple CarPlay, Cruise control, Backup camera','active',1),
('ALX-1003','Kia','Sportage',2023,'SUV','Black',5,'Automatic','Diesel',65,195,185,9.7,'2.0L Turbo Diesel',5,543,'AWD, Panoramic roof, Apple CarPlay, Parking sensors','active',1),
('CAI-2001','Nissan','Sunny',2021,'Economy','Silver',5,'Manual','Petrol',25,170,99,12.5,'1.5L 4-cylinder',4,510,'A/C, Bluetooth, USB','active',2),
('CAI-2002','Mercedes','E200',2024,'Luxury','Black',5,'Automatic','Petrol',130,240,204,7.7,'2.0L Turbo 4-cylinder',4,540,'Leather seats, Navigation, Adaptive cruise, Ambient lighting','active',2),
('CAI-2003','Toyota','Hiace',2022,'Van','White',12,'Manual','Diesel',80,160,177,14.0,'2.8L Diesel',4,1200,'Rear A/C, Huge cargo space, Sliding doors','rented',2),
('DXB-3001','BMW','X5',2024,'Luxury','Blue',5,'Automatic','Hybrid',160,250,394,5.4,'3.0L 6-cylinder Hybrid',5,650,'Panoramic roof, Heated seats, Navigation, Head-up display','active',3),
('DXB-3002','Tesla','Model 3',2023,'Compact','White',5,'Automatic','Electric',95,225,283,6.1,'Electric motor (RWD)',4,425,'Autopilot, Glass roof, 15-inch touchscreen, Fast charging','rented',3),
('DXB-3003','Nissan','Patrol',2022,'SUV','Gold',7,'Automatic','Petrol',110,210,400,6.7,'5.6L V8',5,550,'4WD, Leather seats, 7 seats, 360 camera','active',3),
('ALX-1004','Renault','Logan',2020,'Economy','Grey',5,'Manual','Petrol',22,165,90,12.5,'1.6L 4-cylinder',4,510,'A/C, Bluetooth, Large trunk','out_of_service',1),
('CAI-2004','Honda','Civic',2021,'Compact','Red',5,'Automatic','Petrol',45,200,158,8.5,'2.0L 4-cylinder',4,420,'Apple CarPlay, Lane assist, Cruise control','active',2),
('DXB-3004','Chevrolet','Spark',2020,'Economy','Yellow',4,'Manual','Petrol',28,160,98,12.0,'1.4L 4-cylinder',5,170,'A/C, Bluetooth, Easy to park','active',3);

-- demo reservations are relative to today so reports always have data
INSERT INTO reservation (customer_id,car_id,pickup_date,return_date,status,total) VALUES
(2,1,CURDATE()-INTERVAL 25 DAY,CURDATE()-INTERVAL 20 DAY,'returned',150),
(3,4,CURDATE()-INTERVAL 18 DAY,CURDATE()-INTERVAL 15 DAY,'returned',75),
(4,2,CURDATE()-INTERVAL 10 DAY,CURDATE()-INTERVAL 6 DAY,'returned',160),
(2,6,CURDATE()-INTERVAL 3 DAY,CURDATE()+INTERVAL 2 DAY,'picked_up',400),
(5,3,CURDATE()+INTERVAL 5 DAY,CURDATE()+INTERVAL 9 DAY,'reserved',260),
(3,8,CURDATE()-INTERVAL 1 DAY,CURDATE()+INTERVAL 3 DAY,'picked_up',380),
(4,5,CURDATE()+INTERVAL 12 DAY,CURDATE()+INTERVAL 15 DAY,'reserved',390),
(5,1,CURDATE()-INTERVAL 7 DAY,CURDATE()-INTERVAL 5 DAY,'cancelled',60);

INSERT INTO payment (reservation_id,amount,payment_date,method) VALUES
(1,150,CURDATE()-INTERVAL 25 DAY,'Cash'),(2,75,CURDATE()-INTERVAL 18 DAY,'Credit Card'),
(3,160,CURDATE()-INTERVAL 10 DAY,'Online'),(4,200,CURDATE()-INTERVAL 3 DAY,'Cash'),
(6,380,CURDATE()-INTERVAL 1 DAY,'Credit Card');
