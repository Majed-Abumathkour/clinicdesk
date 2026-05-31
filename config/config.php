<?php

const APP_NAME = 'ClinicDesk';
const BASE_URL = 'http://localhost/2026/ClinicDesk';
const ITEMS_PER_PAGE = 10;

const MAX_AVATAR_SIZE = 1048576; // 1MB
const MAX_DOCTOR_PHOTO_SIZE = 1048576; // 1MB
const MAX_PRESCRIPTION_SIZE = 3145728; // 3MB

const AVATAR_UPLOAD_DIR = __DIR__ . '/../public/uploads/avatars';
const DOCTOR_PHOTO_UPLOAD_DIR = __DIR__ . '/../public/uploads/doctor_photos';
const PRESCRIPTION_UPLOAD_DIR = __DIR__ . '/../public/uploads/prescriptions';

const APP_TIMEZONE = 'Asia/Hebron';

date_default_timezone_set(APP_TIMEZONE);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
