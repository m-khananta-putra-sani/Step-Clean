USE step_clean;
INSERT INTO users(username,password,name) VALUES('admin','$2y$10$ZY6OYlC2IIyDL5lDO1o26e4NWnuGk9RRQcRQCO/kB5DD3F3Yfgcwy','Admin Step Clean');
INSERT INTO services(name,description,price,estimated_days,status) VALUES
('Fast Clean','Pembersihan luar sepatu, sol, dan tali.',35000,2,'aktif'),
('Deep Clean','Cuci menyeluruh luar-dalam, deodorize, dan sol.',60000,3,'aktif'),
('Whitening','Pemutihan midsole dan upper putih.',80000,4,'aktif'),
('Unyellowing','Mengembalikan sol yang menguning.',90000,5,'aktif'),
('Repaint','Pengecatan ulang area yang pudar.',150000,7,'aktif');
INSERT INTO customers(name,whatsapp,address) VALUES('Pelanggan Demo','081234567890','Jl. Ketintang, Surabaya');
INSERT INTO shoes(customer_id,type,notes) VALUES(1,'Sneakers Putih','Demo');
INSERT INTO orders(order_code,customer_id,service_id,shoe_count,order_date,estimated_completion,status,pickup_method,delivery_method,total_price,notes,updated_at) VALUES('SC-DEMO-0001',1,2,1,NOW(),DATE_ADD(NOW(),INTERVAL 3 DAY),'Sedang Dicuci','Antar Sendiri','Ambil Sendiri',60000,'Data demo',NOW());
INSERT INTO order_items(order_id,shoe_id,quantity,subtotal) VALUES(1,1,1,60000);
INSERT INTO pickup_delivery(order_id,type,cost,status) VALUES(1,'pickup',0,'Menunggu'),(1,'delivery',0,'Menunggu');
INSERT INTO payments(order_id,amount,method,status) VALUES(1,60000,'Bayar di Toko','Belum Bayar');
INSERT INTO notifications(order_id,message,status,created_at) VALUES(1,'Booking demo SC-DEMO-0001','baru',NOW());
