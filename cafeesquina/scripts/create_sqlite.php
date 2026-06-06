<?php

$path = __DIR__ . '/../database.sqlite';
if (file_exists($path)) {
    unlink($path);
}
$pdo = new PDO('sqlite:' . $path);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE categories (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL UNIQUE, description TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
$pdo->exec('CREATE TABLE products (id INTEGER PRIMARY KEY AUTOINCREMENT, category_id INTEGER NOT NULL, name TEXT NOT NULL, description TEXT NOT NULL, price NUMERIC(10,2) NOT NULL, image TEXT, status TEXT NOT NULL DEFAULT "available", featured INTEGER NOT NULL DEFAULT 0, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(category_id) REFERENCES categories(id))');
$pdo->exec('CREATE TABLE promotions (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, description TEXT NOT NULL, image TEXT, start_date DATE NOT NULL, end_date DATE NOT NULL, active INTEGER NOT NULL DEFAULT 1, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT NOT NULL UNIQUE, email TEXT NOT NULL UNIQUE, password TEXT NOT NULL, full_name TEXT, phone TEXT, role TEXT NOT NULL DEFAULT "client", created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
$pdo->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER, product_id INTEGER NOT NULL, product_name TEXT NOT NULL, price NUMERIC(10,2) NOT NULL, channel TEXT NOT NULL DEFAULT "whatsapp", created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(product_id) REFERENCES products(id))');
$pdo->exec("INSERT INTO categories (name, description) VALUES ('Cafés calientes', 'Espresso, americano, capuchino y más')");
$pdo->exec("INSERT INTO products (category_id, name, description, price, image, status, featured) VALUES (1, 'Espresso Esquina', 'Shot intenso de café artesanal.', 2.50, 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600', 'available', 1)");
$today = date('Y-m-d');
$later = date('Y-m-d', strtotime('+30 days'));
$stmt = $pdo->prepare('INSERT INTO promotions (title, description, image, start_date, end_date, active) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute(['Combo Mañanero', 'Café mediano + pastel por $5.99', 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800', $today, $later, 1]);
$pdo->exec('INSERT INTO users (username, email, password, full_name, role) VALUES ("admin", "admin@cafeesquina.local", "admin", "Administrador", "admin")');
echo "SQLite database created at: {$path}\n";
