const Order = require('../models/Order');
const OrderItem = require('../models/OrderItem');
const axios = require('axios');
require('dotenv').config();

const PRODUCT_SERVICE_URL = process.env.PRODUCT_SERVICE_URL || 'http://localhost:8000';

exports.createOrder = async (req, res) => {
  try {
    const { items } = req.body; 
    const userId = req.user.id; 

    if (!items || !Array.isArray(items) || items.length === 0) {
      return res.status(400).json({ message: 'Keranjang belanja (items) kosong atau tidak valid' });
    }

    let total_price = 0;
    const validatedItems = [];

    for (const item of items) {
      try {
        const response = await axios.get(`${PRODUCT_SERVICE_URL}/api/products/${item.product_id}`);
        const product = response.data;

        if (!product) {
          return res.status(404).json({ message: `Produk dengan ID ${item.product_id} tidak ditemukan` });
        }

        if (product.stock < item.quantity) {
          return res.status(400).json({ 
            message: `Stok produk '${product.name}' tidak mencukupi. Tersedia: ${product.stock}, Diminta: ${item.quantity}` 
          });
        }

        validatedItems.push({
          product_id: product.id,
          product_name: product.name,
          quantity: item.quantity,
          price: product.price,
        });

        total_price += product.price * item.quantity;
      } catch (error) {
        console.error(`Error saat cek produk ID ${item.product_id}:`, error.message);
        if (error.response && error.response.status === 404) {
          return res.status(404).json({ message: `Produk dengan ID ${item.product_id} tidak ditemukan di katalog` });
        }
        return res.status(500).json({ message: 'Gagal menghubungi Product Service untuk cek stok' });
      }
    }


    for (const item of validatedItems) {
      try {
        await axios.post(`${PRODUCT_SERVICE_URL}/api/products/${item.product_id}/reduce-stock`, {
          quantity: item.quantity
        });
      } catch (error) {
        console.error(`Gagal mengurangi stok untuk produk ${item.product_name}:`, error.message);
        return res.status(500).json({ message: `Gagal memproses pengurangan stok untuk '${item.product_name}'` });
      }
    }

    const order = await Order.create({
      user_id: userId,
      total_price,
      status: 'completed',
    });

    const orderItemsData = validatedItems.map(item => ({
      order_id: order.id,
      product_id: item.product_id,
      product_name: item.product_name,
      quantity: item.quantity,
      price: item.price,
    }));

    await OrderItem.bulkCreate(orderItemsData);

    const completedOrder = await Order.findByPk(order.id, {
      include: [{ model: OrderItem, as: 'items' }]
    });

    return res.status(201).json({
      message: 'Checkout/Order berhasil dibuat',
      order: completedOrder,
    });

  } catch (error) {
    console.error('Terjadi kesalahan saat checkout:', error);
    return res.status(500).json({ message: 'Gagal memproses order' });
  }
};

exports.getOrders = async (req, res) => {
  try {
    const userId = req.user.id;

    const orders = await Order.findAll({
      where: { user_id: userId },
      include: [{ model: OrderItem, as: 'items' }],
      order: [['createdAt', 'DESC']]
    });

    return res.status(200).json(orders);
  } catch (error) {
    console.error(error);
    return res.status(500).json({ message: 'Gagal mengambil riwayat order' });
  }
};

exports.getOrderDetail = async (req, res) => {
  try {
    const { id } = req.params;
    const userId = req.user.id;

    const order = await Order.findOne({
      where: { id, user_id: userId },
      include: [{ model: OrderItem, as: 'items' }]
    });

    if (!order) {
      return res.status(404).json({ message: 'Order tidak ditemukan atau Anda tidak memiliki akses' });
    }

    return res.status(200).json(order);
  } catch (error) {
    console.error(error);
    return res.status(500).json({ message: 'Gagal mengambil detail order' });
  }
};
