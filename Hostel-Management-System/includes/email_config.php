<?php
// Email configuration
const EMAIL_ENABLED = true; // set false to disable sending

// Provider can be: 'smtp' (PHPMailer), 'sendgrid', or 'mail' (php mail())
const EMAIL_PROVIDER = 'smtp';

// Common from (set this to your Gmail address when using Gmail SMTP)
const EMAIL_FROM = 'savitadummy18@gmail.com';
const EMAIL_FROM_NAME = 'KLE Tech Hostel';

// SMTP (Gmail) settings - your Gmail and 16-char app password
const SMTP_HOST = 'smtp.gmail.com';
const SMTP_PORT = 587;          // 587 for TLS, 465 for SSL
const SMTP_SECURE = 'tls';      // 'tls' or 'ssl'
const SMTP_USERNAME = 'savitadummy18@gmail.com';
const SMTP_PASSWORD = 'uhadtjxalonamvqg'; // your app password (no spaces)

// SendGrid settings (leave blank if not using)
const SENDGRID_API_KEY = '';
const SENDGRID_FROM = EMAIL_FROM;
const SENDGRID_FROM_NAME = EMAIL_FROM_NAME;

