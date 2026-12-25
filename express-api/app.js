const express = require('express');
const fs = require('fs');
const path = require('path');
const yaml = require('js-yaml');
const swaggerUi = require('swagger-ui-express');
const store = require('./src/store');

const app = express();
app.use(require('./src/observability'));
app.use(express.json());
const spec = yaml.load(fs.readFileSync(path.join(__dirname, 'docs/express-openapi.yaml'), 'utf8'));
app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(spec));

app.get('/api/health', (req, res) => res.json({ status: 'ok' }));
app.get('/api/products', async (req, res) => res.json(await store.all()));
app.get('/api/products/:id', async (req, res) => {
  const product = await store.find(Number(req.params.id));
  product ? res.json(product) : res.status(404).json({ message: 'Produit introuvable' });
});
app.post('/api/products', async (req, res) => {
  const { name, price } = req.body || {};
  if (typeof name !== 'string' || !name.trim() || typeof price !== 'number' || price < 0) {
    return res.status(400).json({ message: 'Requête invalide' });
  }
  res.status(201).json(await store.create(name, price));
});

module.exports = app;
