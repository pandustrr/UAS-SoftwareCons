const express = require('express');
const cors = require('cors');
const sequelize = require('./config/db');
const authController = require('./controllers/authController');
const authMiddleware = require('./middleware/authMiddleware');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 3001;

// Middleware
app.use(cors());
app.use(express.json());

// Routes
app.post('/api/auth/register', authController.register);
app.post('/api/auth/login', authController.login);
app.get('/api/auth/verify', authMiddleware, authController.verifyToken);

// Simple Health Check
app.get('/', (req, res) => {
  res.json({ message: 'Auth Service berjalan dengan baik!' });
});

// Jalankan database sync & jalankan server
sequelize.sync({ alter: true }) 
  .then(async () => {
    console.log('Database MySQL Auth-Service berhasil disinkronisasi.');
    
    // Seed admin user
    try {
      const User = require('./models/User');
      const bcrypt = require('bcryptjs');
      const existingAdmin = await User.findOne({ where: { email: 'admin' } });
      if (!existingAdmin) {
        const salt = await bcrypt.genSalt(10);
        const hashedPassword = await bcrypt.hash('admin123', salt);
        await User.create({
          name: 'Admin Toko',
          email: 'admin',
          password: hashedPassword,
          role: 'admin'
        });
        console.log('Admin user seeded successfully (admin / admin123).');
      }
    } catch (seedErr) {
      console.error('Error seeding admin user:', seedErr);
    }

    app.listen(PORT, () => {
      console.log(`Auth Service berjalan di http://localhost:${PORT}`);
    });
  })
  .catch((err) => {
    console.error('Gagal melakukan sinkronisasi database:', err);
  });
