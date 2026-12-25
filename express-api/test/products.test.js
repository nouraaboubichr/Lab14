const request = require('supertest');
const app = require('../app');

const store = require('../src/store');

describe('API produits', () => {
  before(() => store.init());
  after(() => store.close());

  it('crée puis liste un produit', async () => {
    await request(app).post('/api/products').send({ name: 'Clavier', price: 79.99 }).expect(201);
    await request(app).get('/api/products').expect('Content-Type', /json/).expect(200);
  });
  it('refuse une requête invalide', () => request(app).post('/api/products').send({}).expect(400));
  it('renvoie 404', () => request(app).get('/api/products/999').expect(404));
});
