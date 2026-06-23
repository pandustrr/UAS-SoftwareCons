const User = require('../models/User');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
require('dotenv').config();

const JWT_SECRET = process.env.JWT_SECRET || 'mahasiswa_rahasia_jwt_key_98765';


exports.register = async (req, res) => {
  try {
    const { name, email, phone, password } = req.body; // email is treated as username

    if (!name || !email || !phone || !password) {
      return res.status(400).json({ message: 'Semua field (Nama Lengkap, Username, Nomor Telepon, Password) wajib diisi' });
    }

    const existingUser = await User.findOne({ where: { email } });
    if (existingUser) {
      return res.status(400).json({ message: 'Username sudah terdaftar' });
    }

    const salt = await bcrypt.genSalt(10);
    const hashedPassword = await bcrypt.hash(password, salt);

    const user = await User.create({
      name,
      email,
      phone,
      password: hashedPassword,
      role: 'user', // registration always defaults to user role
    });

    return res.status(201).json({
      message: 'Registrasi berhasil',
      user: {
        id: user.id,
        name: user.name,
        email: user.email,
        phone: user.phone,
        role: user.role,
      },
    });
  } catch (error) {
    console.error(error);
    return res.status(500).json({ message: 'Terjadi kesalahan pada server saat registrasi' });
  }
};

exports.login = async (req, res) => {
  try {
    const { email, password } = req.body; // email is treated as username

    if (!email || !password) {
      return res.status(400).json({ message: 'Username dan password wajib diisi' });
    }

    const user = await User.findOne({ where: { email } });
    if (!user) {
      return res.status(400).json({ message: 'Username atau password salah' });
    }

    const isMatch = await bcrypt.compare(password, user.password);
    if (!isMatch) {
      return res.status(400).json({ message: 'Username atau password salah' });
    }

    const token = jwt.sign(
      { id: user.id, name: user.name, email: user.email, role: user.role },
      JWT_SECRET,
      { expiresIn: '1d' } 
    );

    return res.status(200).json({
      message: 'Login berhasil',
      token,
      user: {
        id: user.id,
        name: user.name,
        email: user.email,
        role: user.role,
      },
    });
  } catch (error) {
    console.error(error);
    return res.status(500).json({ message: 'Terjadi kesalahan pada server saat login' });
  }
};

exports.verifyToken = async (req, res) => {
  try {
    return res.status(200).json({
      valid: true,
      user: req.user,
    });
  } catch (error) {
    return res.status(401).json({ valid: false, message: 'Token tidak valid' });
  }
};
