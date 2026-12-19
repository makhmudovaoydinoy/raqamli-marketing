<?php
/** Tizimdan chiqish. */
require_once __DIR__ . '/includes/functions.php';
logout_user();
session_start();            // flash xabar uchun yangi session
flash('success', 'Tizimdan chiqdingiz.');
redirect('index.php');
