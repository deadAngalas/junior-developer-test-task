<?php
declare(strict_types=1);

include 'includes/db.php';
require 'classes/DVD.php';
require 'classes/Book.php';
require 'classes/Furniture.php';

$type = $_GET['type'] ?? '';
echo ($type && class_exists($type)) ? $type::getFieldTemplate() : '';