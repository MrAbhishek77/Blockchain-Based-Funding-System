<?php
/**
 * Astitva Perfumes - Database Connection & Auto-Migrator
 * Supports SQLite (Zero-config out of the box) with full PDO support
 */

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;
    private static string $dbFile = __DIR__ . '/../database/astitva.sqlite';

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dbDir = dirname(self::$dbFile);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0755, true);
            }

            $isNewDatabase = !file_exists(self::$dbFile);

            try {
                self::$instance = new PDO('sqlite:' . self::$dbFile);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$instance->exec('PRAGMA foreign_keys = ON;');

                if ($isNewDatabase || self::isDatabaseEmpty()) {
                    self::initializeSchemaAndSeed();
                }
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    private static function isDatabaseEmpty(): bool {
        $stmt = self::$instance->query("SELECT name FROM sqlite_master WHERE type='table' AND name='products'");
        return $stmt->fetch() === false;
    }

    public static function initializeSchemaAndSeed(): void {
        $db = self::$instance;

        // Create Tables
        $db->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                role TEXT DEFAULT 'customer',
                phone TEXT,
                address TEXT,
                city TEXT,
                state TEXT,
                pincode TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT UNIQUE NOT NULL,
                description TEXT,
                image TEXT
            );

            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER,
                name TEXT NOT NULL,
                slug TEXT UNIQUE NOT NULL,
                subtitle TEXT,
                description TEXT,
                price REAL NOT NULL,
                compare_price REAL,
                stock INTEGER DEFAULT 50,
                concentration TEXT DEFAULT 'Eau de Parfum',
                scent_family TEXT,
                gender TEXT DEFAULT 'Unisex',
                longevity TEXT DEFAULT '10-12 Hours',
                sillage TEXT DEFAULT 'Intense / Room Filling',
                top_notes TEXT,
                heart_notes TEXT,
                base_notes TEXT,
                ingredients TEXT,
                image TEXT,
                is_featured INTEGER DEFAULT 0,
                is_bestseller INTEGER DEFAULT 0,
                rating REAL DEFAULT 4.9,
                reviews_count INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
            );

            CREATE TABLE IF NOT EXISTS product_sizes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER NOT NULL,
                size_label TEXT NOT NULL,
                price_modifier REAL DEFAULT 0,
                stock INTEGER DEFAULT 50,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            );

            CREATE TABLE IF NOT EXISTS coupons (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                code TEXT UNIQUE NOT NULL,
                discount_percent REAL DEFAULT 0,
                discount_amount REAL DEFAULT 0,
                min_spend REAL DEFAULT 0,
                expires_at DATE,
                is_active INTEGER DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_number TEXT UNIQUE NOT NULL,
                user_id INTEGER,
                customer_name TEXT NOT NULL,
                customer_email TEXT NOT NULL,
                customer_phone TEXT NOT NULL,
                shipping_address TEXT NOT NULL,
                city TEXT NOT NULL,
                state TEXT NOT NULL,
                pincode TEXT NOT NULL,
                country TEXT DEFAULT 'India',
                subtotal REAL NOT NULL,
                discount REAL DEFAULT 0,
                shipping_fee REAL DEFAULT 0,
                tax REAL DEFAULT 0,
                total REAL NOT NULL,
                payment_method TEXT NOT NULL,
                payment_status TEXT DEFAULT 'pending',
                payment_id TEXT,
                gateway_order_id TEXT,
                order_status TEXT DEFAULT 'placed',
                delivery_note TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            );

            CREATE TABLE IF NOT EXISTS order_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_id INTEGER NOT NULL,
                product_id INTEGER NOT NULL,
                product_name TEXT NOT NULL,
                size TEXT DEFAULT '100ml',
                price REAL NOT NULL,
                quantity INTEGER NOT NULL,
                total REAL NOT NULL,
                image TEXT,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id)
            );

            CREATE TABLE IF NOT EXISTS reviews (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER NOT NULL,
                user_name TEXT NOT NULL,
                user_email TEXT,
                rating INTEGER NOT NULL,
                title TEXT,
                comment TEXT,
                verified_buyer INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            );

            CREATE TABLE IF NOT EXISTS contact_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT,
                subject TEXT,
                message TEXT NOT NULL,
                status TEXT DEFAULT 'unread',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // Seed Admin User
        $adminPass = password_hash('Admin@12345', PASSWORD_DEFAULT);
        $userPass = password_hash('Customer@123', PASSWORD_DEFAULT);

        $db->exec("
            INSERT OR IGNORE INTO users (id, name, email, password, role, phone, address, city, state, pincode) VALUES
            (1, 'Astitva Concierge Admin', 'admin@astitvaperfumes.com', '{$adminPass}', 'admin', '+91 98200 12345', '42 Heritage Promenade, Colaba', 'Mumbai', 'Maharashtra', '400001'),
            (2, 'Rohit Sharma', 'customer@example.com', '{$userPass}', 'customer', '+91 98765 43210', 'Flat 402, Sea Green Apts, Worli', 'Mumbai', 'Maharashtra', '400018');
        ");

        // Seed Categories
        $db->exec("
            INSERT OR IGNORE INTO categories (id, name, slug, description, image) VALUES
            (1, 'Royal Ouds', 'royal-ouds', 'Rare distillation of wild agarwoods, aged ambers and majestic resins.', 'assets/images/perfume_oud.jpg'),
            (2, 'Floral Elixirs', 'floral-elixirs', 'Velvety Damask roses, night-blooming jasmine and dew-kissed petals.', 'assets/images/perfume_rose.jpg'),
            (3, 'Amber & Woods', 'amber-woods', 'Smoky birch, Mysore sandalwood, warm labdanum and sensual vanilla.', 'assets/images/perfume_santal.jpg'),
            (4, 'Haute Noir Collection', 'noir-collection', 'Mysterious, smoky, nocturnal fragrances forged in liquid dark gold.', 'assets/images/perfume_noir.jpg'),
            (5, 'Masterpiece Flacons', 'masterpiece-flacons', 'Limited edition collector perfumes crafted with 24K gold infusions.', 'assets/images/hero_perfume.jpg');
        ");

        // Seed Products
        $stmt = $db->prepare("
            INSERT OR IGNORE INTO products (
                id, category_id, name, slug, subtitle, description, price, compare_price, stock,
                concentration, scent_family, gender, longevity, sillage, top_notes, heart_notes,
                base_notes, ingredients, image, is_featured, is_bestseller, rating, reviews_count
            ) VALUES (
                :id, :cat, :name, :slug, :sub, :desc, :price, :compare, :stock,
                :conc, :fam, :gen, :long, :sil, :top, :heart, :base, :ingr, :img, :feat, :best, :rate, :rev
            )
        ");

        $products = [
            [
                'id' => 1,
                'cat' => 4,
                'name' => 'Astitva Noir Royale',
                'slug' => 'astitva-noir-royale',
                'sub' => 'Extrait de Parfum — 35% Oil Concentration',
                'desc' => 'Astitva Noir Royale is an enigmatic nocturnal symphony. It commands attention with electrifying Calabrian bergamot and cracked black pepper before sinking into a heart of sacred saffron and mystical frankincense. The dry-down is an intoxicating cloud of dark Russian birch, fossilized amber, and aged Bourbon vanilla.',
                'price' => 4499.00,
                'compare' => 5499.00,
                'stock' => 45,
                'conc' => 'Extrait de Parfum',
                'fam' => 'Woody Oriental / Dark Smoky',
                'gen' => 'Unisex',
                'long' => '14+ Hours (Beastmode)',
                'sil' => 'Heavy & Enveloping',
                'top' => 'Calabrian Bergamot, Black Pepper, Pink Berry',
                'heart' => 'Kashmiri Saffron, Somalian Frankincense, Black Violet',
                'base' => 'Dark Birch Tar, Golden Amber, Bourbon Vanilla, Smoked Patchouli',
                'ingr' => 'Alcohol Denat., Parfum (Fragrance), Aqua, Limonene, Linalool, Coumarin, Eugenol, Citral.',
                'img' => 'assets/images/perfume_noir.jpg',
                'feat' => 1,
                'best' => 1,
                'rate' => 4.95,
                'rev' => 38
            ],
            [
                'id' => 2,
                'cat' => 1,
                'name' => 'Astitva Oud Royale',
                'slug' => 'astitva-oud-royale',
                'sub' => 'Pure Agarwood Heritage Flacon',
                'desc' => 'Honoring ancient royal courts, Oud Royale captures the sacred spirit of 30-year-aged wild Cambodian agarwood. Wrapped in warm cardamom and smoky resins, this regal fragrance radiates warmth, authority, and everlasting elegance on the skin.',
                'price' => 5999.00,
                'compare' => 6999.00,
                'stock' => 30,
                'conc' => 'Extrait de Parfum',
                'fam' => 'Royal Oud & Spices',
                'gen' => 'Unisex',
                'long' => '16+ Hours',
                'sil' => 'Regal & Magnetic',
                'top' => 'Guatemalan Green Cardamom, Brazilian Rosewood, Bergamot',
                'heart' => 'Cambodian Wild Agarwood, Sichuan Pepper, Frankincense',
                'base' => 'Tonka Bean, Haitian Vetiver, Cistus Labdanum, Amber',
                'ingr' => 'Alcohol Denat., Agarwood Essential Oil, Parfum, Alpha-Isomethyl Ionone, Geraniol.',
                'img' => 'assets/images/perfume_oud.jpg',
                'feat' => 1,
                'best' => 1,
                'rate' => 4.98,
                'rev' => 52
            ],
            [
                'id' => 3,
                'cat' => 2,
                'name' => "Astitva Rose D'Or",
                'slug' => 'astitva-rose-dor',
                'sub' => 'Lustrous Damask Rose Elixir',
                'desc' => 'A romantic masterpiece celebrating hand-plucked dawn Damask roses blended with velvety peony and sparkling pink lychee. Cashmere woods and white musk ground the floral bouquet, giving it remarkable richness and lingering sillage.',
                'price' => 3899.00,
                'compare' => 4599.00,
                'stock' => 55,
                'conc' => 'Eau de Parfum',
                'fam' => 'Luminous Floral',
                'gen' => 'Pour Femme / Unisex',
                'long' => '10-12 Hours',
                'sil' => 'Graceful & Alluring',
                'top' => 'Pink Lychee, Dewy Peony, Italian Mandarin',
                'heart' => 'Damask Rose Absolu, May Rose, Turkish Rosewater',
                'base' => 'Cashmere Wood, Fluffy White Musk, Golden Cedar',
                'ingr' => 'Alcohol Denat., Rosa Damascena Flower Oil, Parfum, Citronellol, Geraniol, Farnesol.',
                'img' => 'assets/images/perfume_rose.jpg',
                'feat' => 1,
                'best' => 0,
                'rate' => 4.88,
                'rev' => 29
            ],
            [
                'id' => 4,
                'cat' => 3,
                'name' => 'Astitva Santal Noble',
                'slug' => 'astitva-santal-noble',
                'sub' => 'Emerald Green Mysore Woods',
                'desc' => 'Santal Noble is a tranquil meditative luxury. Creamy Mysore sandalwood harmonizes with crisp violet leaves and rich papyrus leather. It settles into an irresistible warm, cashmere skin-scent that feels like a bespoke tailored tuxedo.',
                'price' => 4899.00,
                'compare' => 5699.00,
                'stock' => 35,
                'conc' => 'Extrait de Parfum',
                'fam' => 'Woody Aromatic / Sandalwood',
                'gen' => 'Unisex',
                'long' => '12+ Hours',
                'sil' => 'Sophisticated & Intimate',
                'top' => 'Crisp Violet Leaves, Cardamom, Australian Eucalyptus',
                'heart' => 'Egyptian Papyrus, Florentine Orris, Soft Leather',
                'base' => 'Santalum Album (Mysore Sandalwood), Texas Cedar, Golden Amber',
                'ingr' => 'Alcohol Denat., Santalum Album Wood Oil, Parfum, Benzyl Benzoate, Evernia Prunastri.',
                'img' => 'assets/images/perfume_santal.jpg',
                'feat' => 1,
                'best' => 1,
                'rate' => 4.92,
                'rev' => 44
            ],
            [
                'id' => 5,
                'cat' => 5,
                'name' => 'Astitva L’Or Flacon (Signature)',
                'slug' => 'astitva-lor-flacon-signature',
                'sub' => 'Bespoke Golden Niche Edition',
                'desc' => 'The jewel in the crown of Astitva. Handcrafted in limited batches of 500 bottles worldwide, infused with pure natural essence and presented in our signature flacon with a solid gold-toned stopper. A fragrance of absolute distinction.',
                'price' => 6499.00,
                'compare' => 7999.00,
                'stock' => 20,
                'conc' => 'Pure Parfum / Attar Infusion',
                'fam' => 'Oriental Amber / Haute Luxury',
                'gen' => 'Unisex',
                'long' => '18+ Hours',
                'sil' => 'Monumental',
                'top' => 'Sunlit Calabrian Bergamot, Rare Saffron Stigmas, Bitter Almond',
                'heart' => 'Grasse Jasmine Sambac, White Truffle Accord, Heliotrope',
                'base' => 'Natural Grey Ambergris, Madagascar Vanilla Pods, Dark Precious Resins',
                'ingr' => 'Alcohol Denat., Fragrance (Natural Extractions), Coumarin, Ambergris Accord.',
                'img' => 'assets/images/hero_perfume.jpg',
                'feat' => 1,
                'best' => 1,
                'rate' => 5.0,
                'rev' => 61
            ]
        ];

        foreach ($products as $p) {
            $stmt->execute([
                ':id' => $p['id'],
                ':cat' => $p['cat'],
                ':name' => $p['name'],
                ':slug' => $p['slug'],
                ':sub' => $p['sub'],
                ':desc' => $p['desc'],
                ':price' => $p['price'],
                ':compare' => $p['compare'],
                ':stock' => $p['stock'],
                ':conc' => $p['conc'],
                ':fam' => $p['fam'],
                ':gen' => $p['gen'],
                ':long' => $p['long'],
                ':sil' => $p['sil'],
                ':top' => $p['top'],
                ':heart' => $p['heart'],
                ':base' => $p['base'],
                ':ingr' => $p['ingr'],
                ':img' => $p['img'],
                ':feat' => $p['feat'],
                ':best' => $p['best'],
                ':rate' => $p['rate'],
                ':rev' => $p['rev']
            ]);

            // Add standard sizes (50ml, 100ml)
            $db->exec("
                INSERT OR IGNORE INTO product_sizes (product_id, size_label, price_modifier, stock) VALUES
                ({$p['id']}, '50ml Flacon', -800, 30),
                ({$p['id']}, '100ml Flacon', 0, 50),
                ({$p['id']}, '10ml Discovery Atomizer', -2500, 100);
            ");
        }

        // Seed Coupons
        $db->exec("
            INSERT OR IGNORE INTO coupons (code, discount_percent, discount_amount, min_spend, expires_at, is_active) VALUES
            ('ASTITVA10', 10, 0, 1500, '2028-12-31', 1),
            ('ROYAL20', 20, 0, 4000, '2028-12-31', 1),
            ('WELCOME500', 0, 500, 3000, '2028-12-31', 1);
        ");

        // Seed Sample Reviews
        $db->exec("
            INSERT OR IGNORE INTO reviews (product_id, user_name, rating, title, comment, verified_buyer) VALUES
            (1, 'Vikramaditya S.', 5, 'Absolute beastmode longevity and dark elegance', 'I sprayed Noir Royale in the morning and at 11 PM people were still asking what niche perfume I was wearing. The drydown of birch and amber is unmatched.', 1),
            (1, 'Aanya Kapoor', 5, 'Rich, mysterious and captivating', 'One of the best unisex smoky vanillas I have ever smelled. Packaging and bottle quality feel like a 25,000 INR perfume.', 1),
            (2, 'Kabir Oberoi', 5, 'Authentic high-grade Cambodian Oud', 'No synthetic harshness here at all. Smooth, regal, deeply resinous. A masterpiece by Astitva.', 1),
            (3, 'Dr. Meera Iyer', 5, 'The most graceful rose fragrance', 'Dewy, fresh yet deep. It does not smell like grandma rose, it smells like royalty in a blooming botanical garden.', 1),
            (4, 'Siddharth Roy', 5, 'Sophisticated and calming', 'The sandalwood note here is pure Mysore quality. Very reminiscent of Santal 33 but smoother and more opulent.', 1);
        ");
    }
}
