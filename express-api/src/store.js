// MySQL si DB_HOST est défini, sinon stockage en mémoire (tests, essais locaux).
const { DB_HOST, DB_USER, DB_PASSWORD, DB_NAME } = process.env;

if (DB_HOST) {
  const pool = require('mysql2/promise').createPool({
    host: DB_HOST, user: DB_USER, password: DB_PASSWORD, database: DB_NAME, decimalNumbers: true,
  });
  module.exports = {
    init: () => pool.query('CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, price DECIMAL(10,2) NOT NULL)'),
    close: () => pool.end(),
    all: async () => (await pool.query('SELECT * FROM products'))[0],
    find: async (id) => (await pool.execute('SELECT * FROM products WHERE id = ?', [id || 0]))[0][0],
    create: async (name, price) => {
      const [r] = await pool.execute('INSERT INTO products (name, price) VALUES (?, ?)', [name, price]);
      return { id: r.insertId, name, price };
    },
  };
} else {
  const rows = [];
  module.exports = {
    init: async () => {},
    close: async () => {},
    all: async () => rows,
    find: async (id) => rows.find((p) => p.id === id),
    create: async (name, price) => {
      const p = { id: rows.length + 1, name, price };
      rows.push(p);
      return p;
    },
  };
}
