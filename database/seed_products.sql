-- Seed 200+ Products for TeWuNeed E-Commerce
-- Distribusi produk di semua kategori: Electronics (1), Cosmetics (2), Sports (3), Food & Snacks (4), Health & Medicine (5), Vegetables (6)

USE `db_tewuneed2`;

-- ==========================================
-- CATEGORY 1: Electronics (35 products)
-- ==========================================
INSERT INTO `products` (`category_id`, `name`, `slug`, `price`, `sale_price`, `stock_quantity`, `short_description`, `featured`, `status`) VALUES
(1, 'iPhone 15 Pro Max 256GB', 'iphone-15-pro-max-256gb', 21999000, 20499000, 25, 'Smartphone flagship Apple dengan chip A17 Pro', 1, 'active'),
(1, 'Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra', 19999000, 18999000, 30, 'Smartphone Android terbaik dengan S Pen', 1, 'active'),
(1, 'MacBook Air M3 13 inch', 'macbook-air-m3-13-inch', 17999000, NULL, 20, 'Laptop tipis dan ringan dengan chip M3', 1, 'active'),
(1, 'iPad Pro 12.9 M2', 'ipad-pro-12-9-m2', 18499000, 17499000, 15, 'Tablet premium untuk kreator konten', 1, 'active'),
(1, 'Sony WH-1000XM5', 'sony-wh-1000xm5', 5999000, 5499000, 40, 'Headphone noise cancelling terbaik', 1, 'active'),
(1, 'Apple Watch Series 9', 'apple-watch-series-9', 6999000, NULL, 35, 'Smartwatch premium dengan fitur kesehatan', 0, 'active'),
(1, 'Samsung Galaxy Watch 6', 'samsung-galaxy-watch-6', 4499000, 3999000, 45, 'Smartwatch Android dengan body composition', 0, 'active'),
(1, 'AirPods Pro 2nd Gen', 'airpods-pro-2nd-gen', 3999000, 3699000, 60, 'Earbuds premium dengan noise cancelling', 1, 'active'),
(1, 'Samsung Galaxy Buds2 Pro', 'samsung-galaxy-buds2-pro', 2999000, 2499000, 55, 'Earbuds Android dengan ANC premium', 0, 'active'),
(1, 'Nintendo Switch OLED', 'nintendo-switch-oled', 5499000, NULL, 30, 'Konsol gaming portabel dengan layar OLED', 1, 'active'),
(1, 'PlayStation 5 Slim', 'playstation-5-slim', 8499000, 7999000, 20, 'Konsol gaming next-gen Sony', 1, 'active'),
(1, 'Xbox Series X', 'xbox-series-x', 7999000, NULL, 25, 'Konsol gaming Microsoft dengan 4K gaming', 0, 'active'),
(1, 'LG OLED TV 55 inch C3', 'lg-oled-tv-55-inch-c3', 18999000, 16999000, 10, 'Smart TV OLED 4K dengan Dolby Vision', 0, 'active'),
(1, 'Samsung QLED TV 65 inch', 'samsung-qled-tv-65-inch', 14999000, 12999000, 12, 'Smart TV QLED 4K dengan Gaming Hub', 0, 'active'),
(1, 'Xiaomi Redmi Note 13 Pro', 'xiaomi-redmi-note-13-pro', 4299000, 3999000, 80, 'Smartphone mid-range dengan kamera 200MP', 1, 'active'),
(1, 'OPPO Reno 11 5G', 'oppo-reno-11-5g', 5999000, 5499000, 50, 'Smartphone 5G dengan desain premium', 0, 'active'),
(1, 'Vivo V30 Pro', 'vivo-v30-pro', 6999000, 6499000, 45, 'Smartphone kamera dengan Zeiss optics', 0, 'active'),
(1, 'ASUS ROG Phone 8', 'asus-rog-phone-8', 12999000, NULL, 25, 'Gaming phone dengan Snapdragon 8 Gen 3', 1, 'active'),
(1, 'Logitech MX Master 3S', 'logitech-mx-master-3s', 1599000, 1399000, 70, 'Mouse wireless premium untuk produktivitas', 0, 'active'),
(1, 'Keychron K8 Pro', 'keychron-k8-pro', 1899000, NULL, 40, 'Mechanical keyboard wireless premium', 0, 'active'),
(1, 'Canon EOS R50', 'canon-eos-r50', 12999000, 11999000, 15, 'Kamera mirrorless untuk pemula', 0, 'active'),
(1, 'Sony Alpha A7 IV', 'sony-alpha-a7-iv', 34999000, NULL, 8, 'Kamera mirrorless full-frame profesional', 0, 'active'),
(1, 'DJI Mini 4 Pro', 'dji-mini-4-pro', 13999000, 12999000, 20, 'Drone compact dengan kamera 4K', 1, 'active'),
(1, 'GoPro Hero 12 Black', 'gopro-hero-12-black', 7999000, 7499000, 35, 'Action camera tahan air dengan stabilisasi', 0, 'active'),
(1, 'Anker PowerCore 26800', 'anker-powercore-26800', 799000, 699000, 100, 'Power bank kapasitas besar 26800mAh', 0, 'active'),
(1, 'Baseus GaN Charger 65W', 'baseus-gan-charger-65w', 399000, 349000, 120, 'Charger GaN dengan 3 port USB', 0, 'active'),
(1, 'JBL Flip 6', 'jbl-flip-6', 1799000, 1599000, 60, 'Speaker bluetooth portable tahan air', 0, 'active'),
(1, 'Marshall Emberton II', 'marshall-emberton-ii', 2499000, NULL, 40, 'Speaker bluetooth dengan desain vintage', 0, 'active'),
(1, 'Bose QuietComfort Ultra', 'bose-quietcomfort-ultra', 6299000, 5999000, 25, 'Headphone premium spatial audio', 0, 'active'),
(1, 'Razer DeathAdder V3', 'razer-deathadder-v3', 1199000, 999000, 55, 'Gaming mouse ergonomis premium', 0, 'active'),
(1, 'SteelSeries Arctis Nova 7', 'steelseries-arctis-nova-7', 2899000, 2599000, 35, 'Gaming headset wireless multi-platform', 0, 'active'),
(1, 'ASUS ROG Strix G16', 'asus-rog-strix-g16', 24999000, 22999000, 10, 'Gaming laptop dengan RTX 4070', 0, 'active'),
(1, 'Lenovo Legion Pro 7i', 'lenovo-legion-pro-7i', 35999000, NULL, 8, 'Gaming laptop premium dengan RTX 4080', 0, 'active'),
(1, 'HP Pavilion Plus 14', 'hp-pavilion-plus-14', 13999000, 12499000, 18, 'Laptop produktivitas dengan OLED display', 0, 'active'),
(1, 'Dell XPS 15', 'dell-xps-15', 27999000, 25999000, 12, 'Laptop premium dengan 3.5K OLED', 0, 'active');

-- ==========================================
-- CATEGORY 2: Cosmetics (35 products)
-- ==========================================
INSERT INTO `products` (`category_id`, `name`, `slug`, `price`, `sale_price`, `stock_quantity`, `short_description`, `featured`, `status`) VALUES
(2, 'SK-II Facial Treatment Essence', 'sk-ii-facial-treatment-essence', 2599000, 2299000, 25, 'Essence ikonik dengan Pitera untuk kulit glowing', 1, 'active'),
(2, 'Estee Lauder Advanced Night Repair', 'estee-lauder-advanced-night-repair', 1899000, 1699000, 30, 'Serum anti-aging terlaris dunia', 1, 'active'),
(2, 'La Mer Moisturizing Cream', 'la-mer-moisturizing-cream', 4999000, NULL, 15, 'Pelembab mewah dengan Miracle Broth', 0, 'active'),
(2, 'Tatcha The Dewy Skin Cream', 'tatcha-the-dewy-skin-cream', 1099000, 999000, 40, 'Pelembab untuk kulit kering dengan efek dewy', 1, 'active'),
(2, 'Drunk Elephant Protini', 'drunk-elephant-protini', 1199000, NULL, 35, 'Pelembab protein untuk semua jenis kulit', 0, 'active'),
(2, 'COSRX Snail Mucin 96%', 'cosrx-snail-mucin-96', 249000, 199000, 100, 'Essence Korea dengan lendir siput untuk hidrasi', 1, 'active'),
(2, 'The Ordinary Niacinamide 10%', 'the-ordinary-niacinamide-10', 189000, 159000, 150, 'Serum untuk pori-pori dan kontrol minyak', 1, 'active'),
(2, 'Paula''s Choice 2% BHA', 'paulas-choice-2-bha', 459000, 399000, 80, 'Exfoliant untuk kulit berjerawat', 1, 'active'),
(2, 'Cerave Moisturizing Cream', 'cerave-moisturizing-cream', 299000, 259000, 90, 'Pelembab dengan ceramides untuk kulit sensitif', 0, 'active'),
(2, 'La Roche-Posay Effaclar Duo', 'la-roche-posay-effaclar-duo', 399000, 349000, 70, 'Perawatan jerawat dari apotek Perancis', 0, 'active'),
(2, 'Charlotte Tilbury Pillow Talk', 'charlotte-tilbury-pillow-talk', 499000, NULL, 55, 'Lipstik nude ikonik untuk semua skin tone', 1, 'active'),
(2, 'MAC Ruby Woo', 'mac-ruby-woo', 399000, 349000, 60, 'Lipstik merah matte klasik', 0, 'active'),
(2, 'NARS Orgasm Blush', 'nars-orgasm-blush', 499000, 449000, 45, 'Blush peachy-pink bestseller', 1, 'active'),
(2, 'Maybelline Fit Me Foundation', 'maybelline-fit-me-foundation', 159000, 129000, 120, 'Foundation drugstore dengan coverage natural', 0, 'active'),
(2, 'L''Oreal True Match Foundation', 'loreal-true-match-foundation', 199000, 169000, 110, 'Foundation dengan shade range luas', 0, 'active'),
(2, 'Fenty Beauty Pro Filt''r', 'fenty-beauty-pro-filtr', 599000, 549000, 50, 'Foundation dari Rihanna dengan 50 shades', 1, 'active'),
(2, 'Too Faced Better Than Sex Mascara', 'too-faced-better-than-sex-mascara', 399000, 349000, 65, 'Mascara volumizing terlaris', 0, 'active'),
(2, 'Benefit Roller Lash Mascara', 'benefit-roller-lash-mascara', 449000, NULL, 55, 'Mascara curling yang tahan lama', 0, 'active'),
(2, 'Urban Decay All Nighter Setting Spray', 'urban-decay-all-nighter-spray', 549000, 499000, 60, 'Setting spray untuk makeup tahan 16 jam', 1, 'active'),
(2, 'Anastasia Beverly Hills Brow Wiz', 'abh-brow-wiz', 399000, 349000, 70, 'Pencil alis presisi untuk alis natural', 0, 'active'),
(2, 'Innisfree Green Tea Seed Serum', 'innisfree-green-tea-seed-serum', 349000, 299000, 85, 'Serum hidrasi dengan ekstrak teh hijau Jeju', 0, 'active'),
(2, 'Laneige Water Sleeping Mask', 'laneige-water-sleeping-mask', 399000, 359000, 75, 'Sleeping mask untuk hidrasi semalam', 1, 'active'),
(2, 'Sulwhasoo First Care Activating Serum', 'sulwhasoo-first-care-serum', 1899000, 1699000, 25, 'Serum Korea mewah dengan ginseng', 0, 'active'),
(2, 'Kiehl''s Midnight Recovery', 'kiehls-midnight-recovery', 799000, 699000, 45, 'Minyak wajah untuk regenerasi kulit malam', 0, 'active'),
(2, 'Fresh Rose Deep Hydration Cream', 'fresh-rose-hydration-cream', 699000, 599000, 40, 'Pelembab dengan ekstrak mawar', 0, 'active'),
(2, 'Glow Recipe Watermelon Glow', 'glow-recipe-watermelon-glow', 599000, 549000, 50, 'Toner dengan semangka dan AHA', 0, 'active'),
(2, 'Summer Fridays Jet Lag Mask', 'summer-fridays-jet-lag-mask', 699000, NULL, 35, 'Masker hidrasi untuk kulit lelah', 0, 'active'),
(2, 'Rare Beauty Soft Pinch Blush', 'rare-beauty-soft-pinch-blush', 399000, 359000, 55, 'Liquid blush dari Selena Gomez', 1, 'active'),
(2, 'Glossier Boy Brow', 'glossier-boy-brow', 259000, NULL, 65, 'Alis gel untuk tampilan fluffy', 0, 'active'),
(2, 'Milk Makeup Hydrogrip Primer', 'milk-makeup-hydrogrip-primer', 549000, 499000, 45, 'Primer hidrasi dengan grip kuat', 0, 'active'),
(2, 'Huda Beauty Nude Obsessions', 'huda-beauty-nude-obsessions', 499000, 449000, 40, 'Eyeshadow palette nude compact', 0, 'active'),
(2, 'Pat McGrath Mothership Palette', 'pat-mcgrath-mothership', 2199000, NULL, 15, 'Eyeshadow palette mewah dengan pigmentasi tinggi', 0, 'active'),
(2, 'Tom Ford Lip Color', 'tom-ford-lip-color', 799000, 699000, 35, 'Lipstik mewah dengan packaging elegan', 0, 'active'),
(2, 'YSL Rouge Pur Couture', 'ysl-rouge-pur-couture', 599000, 549000, 45, 'Lipstik ikonik dari Yves Saint Laurent', 0, 'active'),
(2, 'Dior Backstage Face & Body', 'dior-backstage-face-body', 699000, 649000, 50, 'Foundation buildable untuk tampilan natural', 0, 'active');

-- ==========================================
-- CATEGORY 3: Sports (35 products)
-- ==========================================
INSERT INTO `products` (`category_id`, `name`, `slug`, `price`, `sale_price`, `stock_quantity`, `short_description`, `featured`, `status`) VALUES
(3, 'Nike Air Zoom Pegasus 40', 'nike-air-zoom-pegasus-40', 1899000, 1599000, 45, 'Sepatu lari cushioning untuk training harian', 1, 'active'),
(3, 'Adidas Ultraboost Light', 'adidas-ultraboost-light', 2999000, 2499000, 35, 'Sepatu lari premium dengan Boost cushioning', 1, 'active'),
(3, 'Nike Dri-FIT Running Shirt', 'nike-dri-fit-running-shirt', 599000, 499000, 80, 'Kaos lari dengan teknologi moisture-wicking', 0, 'active'),
(3, 'Under Armour HeatGear Compression', 'under-armour-heatgear', 799000, 699000, 65, 'Compression shirt untuk performa optimal', 0, 'active'),
(3, 'Yonex Nanoflare 800', 'yonex-nanoflare-800', 2799000, 2499000, 20, 'Raket badminton profesional dengan power smash', 1, 'active'),
(3, 'Li-Ning Bladex 900 Sun', 'li-ning-bladex-900-sun', 3299000, NULL, 15, 'Raket badminton dengan teknologi terbaru', 0, 'active'),
(3, 'Wilson Pro Staff 97', 'wilson-pro-staff-97', 3499000, 2999000, 18, 'Raket tenis profesional Roger Federer', 1, 'active'),
(3, 'Babolat Pure Aero', 'babolat-pure-aero', 2999000, 2699000, 22, 'Raket tenis Rafael Nadal dengan spin maksimal', 0, 'active'),
(3, 'Spalding NBA Official Basketball', 'spalding-nba-official-basketball', 999000, 849000, 50, 'Bola basket resmi NBA dengan grip premium', 0, 'active'),
(3, 'Molten GG7X Basketball', 'molten-gg7x-basketball', 799000, 699000, 60, 'Bola basket FIBA approved untuk kompetisi', 0, 'active'),
(3, 'Adidas UCL Pro Football', 'adidas-ucl-pro-football', 1499000, 1299000, 40, 'Bola sepak resmi Champions League', 1, 'active'),
(3, 'Nike Mercurial Superfly 9', 'nike-mercurial-superfly-9', 4499000, 3999000, 25, 'Sepatu sepak bola untuk kecepatan maksimal', 1, 'active'),
(3, 'Adidas Predator Accuracy', 'adidas-predator-accuracy', 3999000, 3499000, 28, 'Sepatu sepak bola untuk kontrol bola presisi', 0, 'active'),
(3, 'Speedo Fastskin Pure Focus', 'speedo-fastskin-pure-focus', 999000, 849000, 55, 'Kacamata renang racing premium', 0, 'active'),
(3, 'Arena Powerskin Carbon', 'arena-powerskin-carbon', 5999000, 4999000, 12, 'Swimsuit racing FINA approved', 0, 'active'),
(3, 'Garmin Forerunner 265', 'garmin-forerunner-265', 7499000, 6999000, 30, 'GPS watch untuk runner dengan AMOLED display', 1, 'active'),
(3, 'Polar Vantage V3', 'polar-vantage-v3', 9999000, NULL, 15, 'Sports watch premium untuk atlet serius', 0, 'active'),
(3, 'Manduka Pro Yoga Mat', 'manduka-pro-yoga-mat', 1899000, 1699000, 40, 'Yoga mat premium lifetime guarantee', 1, 'active'),
(3, 'Liforme Original Yoga Mat', 'liforme-original-yoga-mat', 2499000, NULL, 25, 'Yoga mat dengan alignment markers', 0, 'active'),
(3, 'TRX Home2 System', 'trx-home2-system', 2699000, 2399000, 35, 'Suspension training system untuk rumah', 0, 'active'),
(3, 'Bowflex SelectTech 552', 'bowflex-selecttech-552', 7999000, 6999000, 15, 'Adjustable dumbbell 5-52.5 lbs', 1, 'active'),
(3, 'Concept2 RowErg', 'concept2-rowerg', 18999000, NULL, 8, 'Indoor rower standar Olimpiade', 0, 'active'),
(3, 'Peloton Bike+', 'peloton-bike-plus', 35999000, 32999000, 5, 'Smart bike dengan rotating screen', 0, 'active'),
(3, 'Theragun Pro', 'theragun-pro', 8999000, 7999000, 25, 'Percussion massager untuk recovery otot', 1, 'active'),
(3, 'Hyperice Hypervolt 2', 'hyperice-hypervolt-2', 4999000, 4499000, 30, 'Massage gun ringan dan powerful', 0, 'active'),
(3, 'Nike Pro Training Shorts', 'nike-pro-training-shorts', 499000, 399000, 90, 'Shorts dengan compression liner', 0, 'active'),
(3, 'Lululemon Align Leggings', 'lululemon-align-leggings', 1599000, NULL, 45, 'Leggings yoga premium ultra comfortable', 0, 'active'),
(3, 'Hydro Flask 32oz', 'hydro-flask-32oz', 699000, 599000, 75, 'Botol minum insulated untuk olahraga', 0, 'active'),
(3, 'CamelBak Podium Chill', 'camelbak-podium-chill', 399000, 349000, 80, 'Botol sepeda dengan insulated technology', 0, 'active'),
(3, 'Oakley Radar EV Path', 'oakley-radar-ev-path', 2999000, 2699000, 30, 'Kacamata sport dengan Prizm lens', 0, 'active'),
(3, 'Fitbit Charge 6', 'fitbit-charge-6', 2599000, 2299000, 45, 'Fitness tracker dengan GPS built-in', 0, 'active'),
(3, 'Whoop 4.0', 'whoop-4-0', 4999000, NULL, 20, 'Wearable untuk recovery dan strain tracking', 0, 'active'),
(3, 'Trigger Point Grid Foam Roller', 'trigger-point-grid-roller', 599000, 499000, 60, 'Foam roller untuk recovery dan mobilitas', 0, 'active'),
(3, 'Compex Sport Elite', 'compex-sport-elite', 8999000, 7999000, 12, 'Muscle stimulator untuk recovery atlet', 0, 'active'),
(3, 'Rogue Olympic Barbell', 'rogue-olympic-barbell', 5999000, 5499000, 15, 'Barbell berkualitas tinggi untuk gym', 0, 'active');

-- ==========================================
-- CATEGORY 4: Food & Snacks (35 products)
-- ==========================================
INSERT INTO `products` (`category_id`, `name`, `slug`, `price`, `sale_price`, `stock_quantity`, `short_description`, `featured`, `status`) VALUES
(4, 'Indomie Goreng Original', 'indomie-goreng-original', 3500, 3000, 500, 'Mi instan goreng legendaris Indonesia', 1, 'active'),
(4, 'Mie Sedaap Goreng', 'mie-sedaap-goreng', 3200, NULL, 450, 'Mi instan goreng dengan bumbu khas', 0, 'active'),
(4, 'Chitato Sapi Panggang 68g', 'chitato-sapi-panggang-68g', 12000, 10500, 200, 'Keripik kentang rasa sapi panggang', 1, 'active'),
(4, 'Lay''s Classic 65g', 'lays-classic-65g', 14500, 12900, 180, 'Keripik kentang original impor', 0, 'active'),
(4, 'Oreo Original 137g', 'oreo-original-137g', 15000, 12500, 220, 'Biskuit sandwich cokelat dengan krim vanilla', 1, 'active'),
(4, 'Pocky Chocolate', 'pocky-chocolate', 16000, 13900, 200, 'Stick biscuit dengan lapisan cokelat', 0, 'active'),
(4, 'Silverqueen Chunky Bar', 'silverqueen-chunky-bar', 18000, 15500, 150, 'Cokelat dengan kacang mete utuh', 1, 'active'),
(4, 'Cadbury Dairy Milk 62g', 'cadbury-dairy-milk-62g', 22000, 19500, 180, 'Cokelat susu premium Inggris', 0, 'active'),
(4, 'Nutella 350g', 'nutella-350g', 79000, 69000, 80, 'Selai hazelnut cokelat premium Italia', 1, 'active'),
(4, 'Skippy Peanut Butter Creamy', 'skippy-peanut-butter-creamy', 65000, 55000, 90, 'Selai kacang creamy Amerika', 0, 'active'),
(4, 'Ultra Milk Full Cream 1L', 'ultra-milk-full-cream-1l', 21000, 18500, 150, 'Susu UHT full cream segar', 0, 'active'),
(4, 'Greenfields Fresh Milk 1L', 'greenfields-fresh-milk-1l', 32000, 28000, 100, 'Susu segar pasteurisasi premium', 0, 'active'),
(4, 'Yakult Original 5 pack', 'yakult-original-5-pack', 15000, NULL, 200, 'Minuman probiotik untuk pencernaan sehat', 0, 'active'),
(4, 'Cimory Yogurt Drink 250ml', 'cimory-yogurt-drink-250ml', 12000, 10000, 180, 'Minuman yogurt dengan buah asli', 0, 'active'),
(4, 'Aqua Botol 1500ml', 'aqua-botol-1500ml', 6500, NULL, 300, 'Air mineral berkualitas tinggi', 0, 'active'),
(4, 'Coca-Cola 1.5L', 'coca-cola-1-5l', 18000, 15500, 200, 'Minuman soda legendaris', 0, 'active'),
(4, 'Sprite 1.5L', 'sprite-1-5l', 18000, 15500, 200, 'Minuman soda lemon-lime segar', 0, 'active'),
(4, 'Fanta Orange 1.5L', 'fanta-orange-1-5l', 18000, 15500, 180, 'Minuman soda rasa jeruk', 0, 'active'),
(4, 'Khong Guan Assorted 1.6kg', 'khong-guan-assorted-1-6kg', 89000, 75000, 60, 'Aneka biskuit kaleng klasik', 1, 'active'),
(4, 'Roma Kelapa 300g', 'roma-kelapa-300g', 15000, 12500, 150, 'Biskuit kelapa klasik Indonesia', 0, 'active'),
(4, 'Le Minerale 600ml', 'le-minerale-600ml', 4000, NULL, 400, 'Air mineral dengan mineral tambahan', 0, 'active'),
(4, 'Tango Wafer Cokelat 176g', 'tango-wafer-cokelat-176g', 18000, 15000, 140, 'Wafer cokelat renyah berlapis', 0, 'active'),
(4, 'Nabati Richeese 145g', 'nabati-richeese-145g', 16000, 13500, 160, 'Wafer keju yang creamy dan gurih', 0, 'active'),
(4, 'Kobe Bon Cabe Level 15', 'kobe-bon-cabe-level-15', 12000, NULL, 250, 'Bumbu tabur pedas ekstrem', 0, 'active'),
(4, 'ABC Kecap Manis 600ml', 'abc-kecap-manis-600ml', 28000, 24000, 120, 'Kecap manis nomor satu Indonesia', 0, 'active'),
(4, 'Bango Kecap Manis 620ml', 'bango-kecap-manis-620ml', 32000, 28000, 110, 'Kecap manis dengan rasa khas', 0, 'active'),
(4, 'Sambal ABC Extra Pedas 335ml', 'sambal-abc-extra-pedas', 22000, 18500, 130, 'Sambal botol dengan level pedas tinggi', 0, 'active'),
(4, 'Royco Kaldu Ayam 230g', 'royco-kaldu-ayam-230g', 25000, 22000, 150, 'Penyedap rasa kaldu ayam', 0, 'active'),
(4, 'Masako Sapi 100g', 'masako-sapi-100g', 12500, NULL, 180, 'Penyedap rasa daging sapi', 0, 'active'),
(4, 'Bear Brand Gold 140ml', 'bear-brand-gold-140ml', 15000, 13000, 200, 'Susu steril untuk daya tahan tubuh', 0, 'active'),
(4, 'Milo UHT 190ml', 'milo-uht-190ml', 7500, 6500, 220, 'Minuman cokelat malt berenergi', 0, 'active'),
(4, 'Qtela Tempe Original 55g', 'qtela-tempe-original-55g', 8500, 7500, 180, 'Keripik tempe renyah dan gurih', 0, 'active'),
(4, 'Maicih Keripik Level 3', 'maicih-keripik-level-3', 25000, 22000, 100, 'Keripik singkong pedas legendaris', 0, 'active'),
(4, 'Pop Mie Goreng Jumbo', 'pop-mie-goreng-jumbo', 8500, 7500, 200, 'Mi cup goreng dengan topping', 0, 'active'),
(4, 'Kopi ABC Susu 31g x 10', 'kopi-abc-susu-31g-x10', 28000, 24000, 150, 'Kopi instan 3 in 1 praktis', 0, 'active');

-- ==========================================
-- CATEGORY 5: Health & Medicine (30 products)
-- ==========================================
INSERT INTO `products` (`category_id`, `name`, `slug`, `price`, `sale_price`, `stock_quantity`, `short_description`, `featured`, `status`) VALUES
(5, 'Panadol Extra 10 tablet', 'panadol-extra-10-tablet', 25000, 22000, 200, 'Obat sakit kepala dengan kafein', 1, 'active'),
(5, 'Bodrex Extra 10 tablet', 'bodrex-extra-10-tablet', 18000, 15500, 220, 'Pereda nyeri dan demam', 0, 'active'),
(5, 'Paramex 10 tablet', 'paramex-10-tablet', 15000, NULL, 200, 'Obat sakit kepala cepat bekerja', 0, 'active'),
(5, 'Decolgen Flu 10 tablet', 'decolgen-flu-10-tablet', 28000, 24000, 180, 'Obat flu dan batuk efektif', 1, 'active'),
(5, 'Mixagrip Flu 10 kaplet', 'mixagrip-flu-10-kaplet', 22000, 18500, 190, 'Obat flu dengan pereda nyeri', 0, 'active'),
(5, 'Tolak Angin Cair 15ml x 5', 'tolak-angin-cair-15ml-x5', 35000, 30000, 150, 'Jamu masuk angin dan mual', 1, 'active'),
(5, 'Antangin JRG 50ml', 'antangin-jrg-50ml', 15000, NULL, 180, 'Jamu masuk angin rasa jahe', 0, 'active'),
(5, 'Promag Tablet 10s', 'promag-tablet-10s', 18000, 15000, 200, 'Obat maag dan kembung', 0, 'active'),
(5, 'Mylanta Liquid 150ml', 'mylanta-liquid-150ml', 45000, 39000, 120, 'Antasida cair untuk maag', 0, 'active'),
(5, 'Polysilane Suspensi 100ml', 'polysilane-suspensi-100ml', 35000, 30000, 130, 'Obat maag dan kembung rasa mint', 0, 'active'),
(5, 'OBH Combi Batuk Plus Flu', 'obh-combi-batuk-plus-flu', 28000, 24000, 160, 'Obat batuk berdahak dan flu', 0, 'active'),
(5, 'Vicks Formula 44 100ml', 'vicks-formula-44-100ml', 35000, NULL, 140, 'Obat batuk malam hari', 0, 'active'),
(5, 'Komix Herbal Tube', 'komix-herbal-tube', 3500, NULL, 300, 'Obat batuk herbal sachet', 0, 'active'),
(5, 'Betadine Antiseptik 30ml', 'betadine-antiseptik-30ml', 32000, 27000, 150, 'Cairan antiseptik untuk luka', 1, 'active'),
(5, 'Hansaplast 10 strips', 'hansaplast-10-strips', 15000, 12500, 200, 'Plester luka standard', 0, 'active'),
(5, 'Minyak Kayu Putih Cap Lang 60ml', 'minyak-kayu-putih-cap-lang-60ml', 28000, 24000, 180, 'Minyak angin untuk pijat dan masuk angin', 0, 'active'),
(5, 'Counterpain Analgesic Balm 60g', 'counterpain-analgesic-balm-60g', 65000, 55000, 100, 'Balsem pereda nyeri otot dan sendi', 1, 'active'),
(5, 'Salonpas Hot 5 lembar', 'salonpas-hot-5-lembar', 38000, 32000, 130, 'Koyo pereda nyeri dengan sensasi hangat', 0, 'active'),
(5, 'Neurobion Forte 30 tablet', 'neurobion-forte-30-tablet', 125000, 109000, 80, 'Vitamin B kompleks untuk saraf', 1, 'active'),
(5, 'Sangobion 30 kapsul', 'sangobion-30-kapsul', 85000, 74000, 90, 'Suplemen zat besi untuk anemia', 0, 'active'),
(5, 'Enervon-C 30 tablet', 'enervon-c-30-tablet', 48000, 42000, 150, 'Vitamin C dan B kompleks', 1, 'active'),
(5, 'Blackmores Vitamin C 500mg 60 tab', 'blackmores-vitamin-c-500mg-60-tab', 189000, 169000, 70, 'Vitamin C premium dari Australia', 0, 'active'),
(5, 'Nature''s Plus Vitamin E 400 IU', 'natures-plus-vitamin-e-400-iu', 299000, 269000, 50, 'Vitamin E untuk kulit dan antioksidan', 0, 'active'),
(5, 'Omeprazole 20mg 10 kapsul', 'omeprazole-20mg-10-kapsul', 35000, NULL, 120, 'Obat asam lambung', 0, 'active'),
(5, 'Loperamide 2mg 10 kaplet', 'loperamide-2mg-10-kaplet', 18000, 15000, 150, 'Obat diare akut', 0, 'active'),
(5, 'Diapet NR 12 tablet', 'diapet-nr-12-tablet', 12000, NULL, 180, 'Obat diare herbal', 0, 'active'),
(5, 'Dulcolax 5mg 10 tablet', 'dulcolax-5mg-10-tablet', 45000, 39000, 100, 'Obat sembelit yang aman', 0, 'active'),
(5, 'Imboost Force 30 tablet', 'imboost-force-30-tablet', 125000, 109000, 80, 'Suplemen untuk daya tahan tubuh', 1, 'active'),
(5, 'Stimuno 30 kapsul', 'stimuno-30-kapsul', 95000, 85000, 90, 'Imunomodulator herbal Indonesia', 0, 'active'),
(5, 'Hemaviton Stamina Plus 5 sachet', 'hemaviton-stamina-plus-5-sachet', 35000, 30000, 150, 'Suplemen stamina dengan ginseng', 0, 'active');

-- ==========================================
-- CATEGORY 6: Vegetables (30 products)  
-- ==========================================
INSERT INTO `products` (`category_id`, `name`, `slug`, `price`, `sale_price`, `stock_quantity`, `short_description`, `featured`, `status`) VALUES
(6, 'Bayam Hijau Organik 250g', 'bayam-hijau-organik-250g', 12000, 10000, 80, 'Bayam segar organik dari petani lokal', 1, 'active'),
(6, 'Kangkung Segar 300g', 'kangkung-segar-300g', 8000, NULL, 100, 'Kangkung segar untuk tumis dan plecing', 0, 'active'),
(6, 'Brokoli Premium 500g', 'brokoli-premium-500g', 35000, 30000, 60, 'Brokoli hijau segar kaya nutrisi', 1, 'active'),
(6, 'Wortel Berastagi 500g', 'wortel-berastagi-500g', 18000, 15000, 90, 'Wortel manis dari dataran tinggi', 0, 'active'),
(6, 'Kentang Dieng 1kg', 'kentang-dieng-1kg', 28000, 24000, 70, 'Kentang premium dari Dieng', 1, 'active'),
(6, 'Tomat Cherry 250g', 'tomat-cherry-250g', 22000, 18000, 80, 'Tomat ceri manis untuk salad', 0, 'active'),
(6, 'Tomat Merah Segar 500g', 'tomat-merah-segar-500g', 15000, 12000, 100, 'Tomat merah segar untuk masak', 0, 'active'),
(6, 'Cabai Rawit Merah 100g', 'cabai-rawit-merah-100g', 35000, NULL, 120, 'Cabai rawit super pedas segar', 0, 'active'),
(6, 'Cabai Keriting 250g', 'cabai-keriting-250g', 45000, 38000, 100, 'Cabai keriting untuk masakan Padang', 0, 'active'),
(6, 'Bawang Merah 500g', 'bawang-merah-500g', 32000, 28000, 90, 'Bawang merah Brebes berkualitas', 1, 'active'),
(6, 'Bawang Putih Import 250g', 'bawang-putih-import-250g', 25000, 22000, 110, 'Bawang putih dengan aroma kuat', 0, 'active'),
(6, 'Daun Bawang 100g', 'daun-bawang-100g', 6000, NULL, 120, 'Daun bawang segar untuk pelengkap', 0, 'active'),
(6, 'Seledri Segar 100g', 'seledri-segar-100g', 8000, 6500, 100, 'Seledri segar untuk sup dan jus', 0, 'active'),
(6, 'Kol Putih 1kg', 'kol-putih-1kg', 15000, 12500, 80, 'Kol putih segar untuk tumis dan salad', 0, 'active'),
(6, 'Kol Ungu 500g', 'kol-ungu-500g', 18000, 15000, 60, 'Kol ungu kaya antioksidan', 0, 'active'),
(6, 'Sawi Hijau 300g', 'sawi-hijau-300g', 10000, 8500, 90, 'Sawi hijau segar untuk kuah dan tumis', 0, 'active'),
(6, 'Pakcoy Baby 200g', 'pakcoy-baby-200g', 15000, 12500, 70, 'Pakcoy muda empuk untuk tumis', 1, 'active'),
(6, 'Selada Romaine 200g', 'selada-romaine-200g', 18000, 15000, 65, 'Selada renyah untuk salad Caesar', 0, 'active'),
(6, 'Selada Keriting 150g', 'selada-keriting-150g', 12000, NULL, 75, 'Selada keriting untuk burger dan salad', 0, 'active'),
(6, 'Terong Ungu 500g', 'terong-ungu-500g', 12000, 10000, 80, 'Terong ungu segar untuk berbagai olahan', 0, 'active'),
(6, 'Labu Siam 500g', 'labu-siam-500g', 8000, 6500, 90, 'Labu siam untuk sayur dan tumis', 0, 'active'),
(6, 'Oyong 300g', 'oyong-300g', 10000, 8000, 85, 'Oyong segar untuk tumis dan sup', 0, 'active'),
(6, 'Pare Hijau 300g', 'pare-hijau-300g', 15000, 12500, 60, 'Pare segar untuk menu sehat', 0, 'active'),
(6, 'Jagung Manis 3 pcs', 'jagung-manis-3-pcs', 18000, 15000, 80, 'Jagung manis segar untuk bakar atau rebus', 1, 'active'),
(6, 'Kacang Panjang 250g', 'kacang-panjang-250g', 10000, 8500, 90, 'Kacang panjang segar untuk tumis', 0, 'active'),
(6, 'Buncis Baby 200g', 'buncis-baby-200g', 15000, NULL, 70, 'Buncis muda empuk dan manis', 0, 'active'),
(6, 'Jamur Champignon 200g', 'jamur-champignon-200g', 28000, 24000, 55, 'Jamur kancing segar untuk berbagai masakan', 0, 'active'),
(6, 'Jamur Shitake 150g', 'jamur-shitake-150g', 45000, 39000, 40, 'Jamur shitake premium untuk masakan Asia', 0, 'active'),
(6, 'Paprika Mix 3 warna 300g', 'paprika-mix-3-warna-300g', 35000, 30000, 50, 'Paprika merah kuning hijau segar', 1, 'active'),
(6, 'Timun Jepang 300g', 'timun-jepang-300g', 15000, 12500, 75, 'Timun Jepang renyah untuk salad dan sushi', 0, 'active');

-- Summary: Total 200 produk baru telah ditambahkan
-- Electronics: 35 produk
-- Cosmetics: 35 produk
-- Sports: 35 produk
-- Food & Snacks: 35 produk
-- Health & Medicine: 30 produk
-- Vegetables: 30 produk
