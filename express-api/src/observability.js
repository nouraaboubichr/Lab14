const express = require('express');
const client = require('prom-client');

client.collectDefaultMetrics();
const labelNames = ['method', 'route', 'status'];
const total = new client.Counter({ name: 'nodejs_http_requests_total', help: 'Requêtes HTTP', labelNames });
const duration = new client.Histogram({ name: 'http_request_duration_seconds', help: 'Durée HTTP', labelNames });

const router = express.Router();
router.get('/metrics', async (req, res) => {
  res.set('Content-Type', client.register.contentType);
  res.end(await client.register.metrics());
});
router.use((req, res, next) => {
  const stop = duration.startTimer();
  res.on('finish', () => {
    // Motif de route (/api/products/:id) et non l'URL réelle : évite l'explosion des séries.
    const labels = { method: req.method, route: req.route?.path || 'inconnue', status: res.statusCode };
    total.inc(labels);
    stop(labels);
    if (process.env.NODE_ENV === 'production') console.log(JSON.stringify({ ...labels, path: req.path }));
  });
  next();
});

module.exports = router;
