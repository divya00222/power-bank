CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  mobile TEXT NOT NULL,
  password TEXT NOT NULL,
  referral_code TEXT UNIQUE,
  referred_by INTEGER,
  role TEXT DEFAULT 'user',
  status TEXT DEFAULT 'active',
  kyc_status TEXT DEFAULT 'pending',
  balance REAL DEFAULT 0.00,
  total_earnings REAL DEFAULT 0.00,
  total_withdrawn REAL DEFAULT 0.00,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plans (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  price REAL NOT NULL,
  daily_profit REAL NOT NULL,
  validity_days INTEGER NOT NULL,
  total_return REAL NOT NULL,
  image TEXT,
  is_active INTEGER DEFAULT 1
);

INSERT INTO plans (name, price, daily_profit, validity_days, total_return) 
SELECT 'Power Station Basic', 10.00, 0.50, 30, 15.00
WHERE NOT EXISTS (SELECT 1 FROM plans WHERE name = 'Power Station Basic');

INSERT INTO plans (name, price, daily_profit, validity_days, total_return) 
SELECT 'Power Station Plus', 20.00, 0.90, 30, 27.00
WHERE NOT EXISTS (SELECT 1 FROM plans WHERE name = 'Power Station Plus');

INSERT INTO plans (name, price, daily_profit, validity_days, total_return) 
SELECT 'Power Station Pro', 50.00, 2.50, 30, 75.00
WHERE NOT EXISTS (SELECT 1 FROM plans WHERE name = 'Power Station Pro');

CREATE TABLE IF NOT EXISTS investments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  plan_id INTEGER NOT NULL,
  amount REAL NOT NULL,
  daily_profit REAL NOT NULL,
  status TEXT DEFAULT 'active',
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  type TEXT NOT NULL,
  amount REAL NOT NULL,
  status TEXT DEFAULT 'completed',
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  subject TEXT NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS admin_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  admin_id INTEGER NOT NULL,
  action TEXT NOT NULL,
  details TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Performance Indexes
CREATE INDEX IF NOT EXISTS idx_investments_user ON investments(user_id);
CREATE INDEX IF NOT EXISTS idx_transactions_user ON transactions(user_id);
CREATE INDEX IF NOT EXISTS idx_transactions_type ON transactions(type);
CREATE INDEX IF NOT EXISTS idx_transactions_status ON transactions(status);
CREATE INDEX IF NOT EXISTS idx_notifications_user ON notifications(user_id);
CREATE INDEX IF NOT EXISTS idx_notifications_unread ON notifications(user_id, is_read);
CREATE INDEX IF NOT EXISTS idx_users_referred_by ON users(referred_by);
