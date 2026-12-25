const app = require('../app');
const store = require('./store');

store.init().then(() => app.listen(3000, () => console.log('http://localhost:3000/api-docs')));
