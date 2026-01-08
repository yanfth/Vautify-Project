// server.js
const express = require('express');
const mongoose = require('mongoose');
const cors = require('cors');
const bcrypt = require('bcryptjs');
require('dotenv').config();

const app = express();

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.static('public')); // Untuk serve HTML file

// MongoDB Connection
const MONGODB_URI = process.env.MONGODB_URI || 'mongodb://localhost:27017/vaultify';

mongoose.connect(MONGODB_URI, {
    useNewUrlParser: true,
    useUnifiedTopology: true
})
.then(() => console.log('✅ Connected to MongoDB'))
.catch(err => console.error('❌ MongoDB connection error:', err));

// User Schema
const userSchema = new mongoose.Schema({
    username: {
        type: String,
        required: true,
        unique: true,
        trim: true,
        minlength: 3
    },
    email: {
        type: String,
        required: true,
        unique: true,
        trim: true,
        lowercase: true
    },
    password: {
        type: String,
        required: true,
        minlength: 6
    },
    registeredAt: {
        type: Date,
        default: Date.now
    },
    lastLogin: {
        type: Date
    }
});

// Hash password before saving
userSchema.pre('save', async function(next) {
    if (!this.isModified('password')) return next();
    
    try {
        const salt = await bcrypt.genSalt(10);
        this.password = await bcrypt.hash(this.password, salt);
        next();
    } catch (error) {
        next(error);
    }
});

// Method to compare password
userSchema.methods.comparePassword = async function(candidatePassword) {
    return await bcrypt.compare(candidatePassword, this.password);
};

const User = mongoose.model('User', userSchema);

// ==================== API ROUTES ====================

// Test route
app.get('/api/test', (req, res) => {
    res.json({ message: 'Server is running!' });
});

// Register endpoint
app.post('/api/register', async (req, res) => {
    try {
        const { username, password, email } = req.body;

        // Validation
        if (!username || !password) {
            return res.status(400).json({ 
                success: false, 
                message: 'Username dan password harus diisi!' 
            });
        }

        if (password.length < 6) {
            return res.status(400).json({ 
                success: false, 
                message: 'Password minimal 6 karakter!' 
            });
        }

        // Check if user already exists
        const existingUser = await User.findOne({ 
            $or: [{ username }, { email }] 
        });

        if (existingUser) {
            return res.status(400).json({ 
                success: false, 
                message: 'Username atau email sudah terdaftar!' 
            });
        }

        // Create new user
        const newUser = new User({
            username,
            email: email || `${username}@vaultify.com`,
            password
        });

        await newUser.save();

        console.log('✅ User registered:', username);

        res.status(201).json({ 
            success: true, 
            message: 'Registrasi berhasil!',
            user: {
                username: newUser.username,
                email: newUser.email,
                registeredAt: newUser.registeredAt
            }
        });

    } catch (error) {
        console.error('❌ Registration error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Terjadi kesalahan server!',
            error: error.message
        });
    }
});

// Login endpoint
app.post('/api/login', async (req, res) => {
    try {
        const { username, password } = req.body;

        // Validation
        if (!username || !password) {
            return res.status(400).json({ 
                success: false, 
                message: 'Username dan password harus diisi!' 
            });
        }

        // Find user
        const user = await User.findOne({ username });

        if (!user) {
            return res.status(401).json({ 
                success: false, 
                message: 'Username atau password salah!' 
            });
        }

        // Verify password
        const isPasswordValid = await user.comparePassword(password);

        if (!isPasswordValid) {
            return res.status(401).json({ 
                success: false, 
                message: 'Username atau password salah!' 
            });
        }

        // Update last login
        user.lastLogin = new Date();
        await user.save();

        console.log('✅ User logged in:', username);

        res.json({ 
            success: true, 
            message: 'Login berhasil!',
            user: {
                username: user.username,
                email: user.email,
                lastLogin: user.lastLogin
            }
        });

    } catch (error) {
        console.error('❌ Login error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Terjadi kesalahan server!',
            error: error.message
        });
    }
});

// Get user profile
app.get('/api/user/:username', async (req, res) => {
    try {
        const user = await User.findOne({ username: req.params.username })
            .select('-password'); // Don't send password

        if (!user) {
            return res.status(404).json({ 
                success: false, 
                message: 'User tidak ditemukan!' 
            });
        }

        res.json({ 
            success: true, 
            user 
        });

    } catch (error) {
        console.error('❌ Get user error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Terjadi kesalahan server!' 
        });
    }
});

// Delete user (for testing)
app.delete('/api/user/:username', async (req, res) => {
    try {
        const result = await User.deleteOne({ username: req.params.username });

        if (result.deletedCount === 0) {
            return res.status(404).json({ 
                success: false, 
                message: 'User tidak ditemukan!' 
            });
        }

        res.json({ 
            success: true, 
            message: 'User berhasil dihapus!' 
        });

    } catch (error) {
        console.error('❌ Delete user error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Terjadi kesalahan server!' 
        });
    }
});

// Start server
const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
    console.log(`🚀 Server running on http://localhost:${PORT}`);
});