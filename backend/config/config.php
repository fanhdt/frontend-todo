<?php
const DB_HOST = '127.0.0.1';
const DB_NAME = 'todo_app';
const DB_USER = 'root';
const DB_PASS = '';

// Alamat frontend yang boleh mengakses API (tanpa garis miring di akhir).
// Tambahkan URL tunnel frontend di sini.
const ALLOWED_ORIGINS = [
    'http://localhost:5500',
    'http://127.0.0.1:5500',
    'https://todo-app-tes.netlify.app'
];

const TOKEN_DAYS         = 7;  // masa berlaku token
const MAX_LOGIN_ATTEMPTS = 5;  // gagal login maksimal...
const LOCK_MINUTES       = 15; // ...dalam rentang waktu ini
