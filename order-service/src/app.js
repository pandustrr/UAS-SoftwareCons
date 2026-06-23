const express = require('express');
const cors = require('cors');
const sequelize = require('./config/db');
const orderController = require('./controllers/orderController');
const authMiddleware = require('./middleware/authMiddleware');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 3003;

// Middleware
app.use(cors());
app.use(express.json());

// Routes
app.post('/api/orders', authMiddleware, orderController.createOrder);
app.get('/api/orders', authMiddleware, orderController.getOrders);
app.get('/api/orders/:id', authMiddleware, orderController.getOrderDetail);

// Health Check
app.get('/', (req, res) => {
  res.json({ message: 'Order Service berjalan dengan baik!' });
});

// Database Sync & Server Startup
sequelize.sync({ force: false })
  .then(() => {
    console.log('Database SQLite Order-Service berhasil disinkronisasi.');
    app.listen(PORT, () => {
      console.log(`Order Service berjalan di http://localhost:${PORT}`);
    });
  })
  .catch((err) => {
    console.error('Gagal melakukan sinkronisasi database:', err);
  });
