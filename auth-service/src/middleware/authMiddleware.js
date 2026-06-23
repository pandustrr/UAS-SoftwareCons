const jwt = require('jsonwebtoken');
require('dotenv').config();

const authMiddleware = (req, res, next) => {
  const authHeader = req.headers['authorization'];
  
  if (!authHeader) {
    return res.status(401).json({ message: 'Akses ditolak, token tidak disertakan' });
  }

  const token = authHeader.split(' ')[1];

  if (!token) {
    return res.status(401).json({ message: 'Format token salah' });
  }

  try {
    const decoded = jwt.verify(token, process.env.JWT_SECRET || 'mahasiswa_rahasia_jwt_key_98765');
    req.user = decoded; 
    next();
  } catch (error) {
    return res.status(401).json({ message: 'Token tidak valid atau kedaluwarsa' });
  }
};

module.exports = authMiddleware;
