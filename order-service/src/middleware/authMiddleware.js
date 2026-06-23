const axios = require('axios');
require('dotenv').config();

const authMiddleware = async (req, res, next) => {
  const authHeader = req.headers['authorization'];
  
  if (!authHeader) {
    return res.status(401).json({ message: 'Akses ditolak, token tidak disertakan' });
  }

  try {
    // Panggil Auth Service via HTTP untuk verifikasi token JWT
    // Ini mengimplementasikan komunikasi antar-service
    const response = await axios.get(`${process.env.AUTH_SERVICE_URL}/api/auth/verify`, {
      headers: {
        'Authorization': authHeader
      }
    });

    if (response.data && response.data.valid) {
      req.user = response.data.user; // Menyimpan data user ke request
      next();
    } else {
      return res.status(401).json({ message: 'Token tidak valid' });
    }
  } catch (error) {
    console.error('Error saat menghubungi Auth Service:', error.message);
    if (error.response) {
      return res.status(error.response.status).json(error.response.data);
    }
    return res.status(500).json({ message: 'Gagal menghubungi Auth Service' });
  }
};

module.exports = authMiddleware;
