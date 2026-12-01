ALTER TABLE orders ADD COLUMN preparation VARCHAR(200) NULL;
INSERT IGNORE INTO menu_items (name,category,description,base_price_kgs,available) VALUES
('Americano','Coffee','Espresso lengthened with water.',150,1),
('Flat White','Coffee','Double espresso with silky microfoam.',210,1),
('Espresso','Coffee','A short concentrated espresso.',120,1),
('Cortado','Coffee','Equal parts espresso and steamed milk.',180,1),
('Caramel Macchiato','Coffee','Layered milk and espresso with caramel.',250,1),
('Matcha Latte','Tea','Whisked matcha with milk.',240,1),
('Earl Grey','Tea','Black tea scented with bergamot.',110,1),
('Mint Tea','Tea','A refreshing mint infusion.',100,1),
('Ginger Lemon Tea','Tea','A warming ginger and lemon infusion.',130,1);
