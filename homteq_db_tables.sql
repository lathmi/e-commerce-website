INSERT INTO 
Product    (prodId, 
            prodName, 
            prodPicNameSmall, 
            prodPicNameLarge, 
            prodDescripShort, 
            prodDescripLong, 
            prodPrice, 
            prodQuantity)

VALUES 
(1,  'LED Bulb',          'bulb.jpg',      'bulb.jpg',      'Energy saving LED bulb',        'Long lasting 10W LED bulb, fits standard E27 socket, 806 lumen output',          1669.66,  150),
(2,  'Smart Thermostat',  'therm.jpg',     'therm.jpg',     'WiFi-enabled thermostat',       'Control your home temperature remotely via app, compatible with most boilers',    16699.66, 40),
(3,  'Motion Sensor',     'motion.jpg',    'motion.jpg',    'Wireless motion detector',      'PIR motion sensor with 120 degree detection range, battery powered',             4339.66,  80),
(4,  'Smart Plug',        'plug.jpg',      'plug.jpg',      'WiFi controlled plug socket',   'Schedule and remotely control any device, monitors energy usage via app',         3339.66,  200),
(5,  'Security Camera',   'cam.jpg',       'cam.jpg',       'Indoor HD security camera',     '1080p indoor camera with night vision, two-way audio and motion alerts',         11679.66, 25),
(6,  'Door Sensor',       'door.jpg',      'door.jpg',      'Wireless door/window sensor',   'Alerts your phone when doors or windows are opened, easy peel-and-stick install', 2669.66,  120);

INSERT INTO 
Users      (userType, 
            userFName, 
            userLName, 
            userAddress,
            userPostCode, 
            userTelNo, 
            userEmail, 
            userPassword)

VALUES
('C', 'John', 'Smith', '25 High Street, London',
 'SW1A 1AA', '07123456789', 'john.smith@gmail.com', 'john123'),

('C', 'Emma', 'Brown', '12 King Road, Manchester',
 'M1 2AB', '07234567890', 'emma.brown@gmail.com', 'emma456'),

('A', 'David', 'Wilson', '78 Park Avenue, Birmingham',
 'B1 3CD', '07345678901', 'david.wilson@gmail.com', 'admin789');