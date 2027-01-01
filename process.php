<?php
require 'security.php';
include 'db.php';

// Handle membership form submission
if (isset($_POST['join'])) {
    $planId = (int) ($_POST['plan_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);

    $stmt = $conn->prepare("SELECT id FROM classes WHERE id = ?");
    $stmt->bind_param("i", $planId);
    $stmt->execute();
    if ($name === '' || !$email || !$stmt->get_result()->fetch_assoc()) {
        http_response_code(400);
        exit("Please choose a plan and enter a valid name and email.");
    }

    $stmt = $conn->prepare("INSERT INTO members (plan_id, name, email) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $planId, $name, $email);
    $stmt->execute();
    exit("Membership request submitted!");
}

// Everything below changes classes, so only the admin can do it
require_admin_post();

$category = $_POST['category'] ?? '';
$name = $_POST['plan_name'] ?? '';
$price = (float) ($_POST['price'] ?? 0);
$feature1 = $_POST['feature1'] ?? '';
$feature2 = $_POST['feature2'] ?? '';
$id = (int) ($_POST['id'] ?? 0);

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO classes (category, plan_name, price, feature1, feature2) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $category, $name, $price, $feature1, $feature2);
    $stmt->execute();
} elseif (isset($_POST['edit'])) {
    $stmt = $conn->prepare("UPDATE classes SET category = ?, plan_name = ?, price = ?, feature1 = ?, feature2 = ? WHERE id = ?");
    $stmt->bind_param("ssdssi", $category, $name, $price, $feature1, $feature2, $id);
    $stmt->execute();
} elseif (isset($_POST['delete'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    } catch (mysqli_sql_exception $ex) {
        exit("This class has members, so it can't be deleted.");
    }
} elseif (isset($_POST['add_predefined_plans'])) {
    $plans = [
        ['Individuals Plan', 'Basic', 16, 'Smart workout plan', 'At-home workouts'],
        ['Individuals Plan', 'Standard', 29, 'Personalized training', 'Gym access (5 days/week), Group fitness classes'],
        ['Individuals Plan', 'Premium', 45, '24/7 Gym access', 'Personal trainer, Nutrition guide, Sauna & pool access'],
        ['Couples Plan', 'Basic', 30, 'Access for two', 'Home workout guide, Weekend gym access'],
        ['Couples Plan', 'Standard', 50, 'Gym access (6 days/week)', 'Couple training sessions, Group fitness classes'],
        ['Couples Plan', 'Premium', 75, 'Unlimited gym access', 'Personal trainer, Nutrition plan, Spa & sauna'],
        ['Students Plan', 'Basic', 12, 'Flexible workout plans', 'Weekend gym access'],
        ['Students Plan', 'Standard', 22, 'Full-time gym access', 'Fitness classes, Free WiFi & study area'],
        ['Students Plan', 'Premium', 35, '24/7 gym access', 'Personal training, Exam stress management yoga']
    ];
    $find = $conn->prepare("SELECT id FROM classes WHERE category = ? AND plan_name = ? AND price = ? AND feature1 = ? AND feature2 = ?");
    $add = $conn->prepare("INSERT INTO classes (category, plan_name, price, feature1, feature2) VALUES (?, ?, ?, ?, ?)");
    $added = 0;
    foreach ($plans as $plan) {
        $find->bind_param("ssdss", ...$plan);
        $find->execute();
        if ($find->get_result()->num_rows === 0) {
            $add->bind_param("ssdss", ...$plan);
            $add->execute();
            $added++;
        }
    }
    if ($added === 0) {
        exit("No changes found. Predefined plans already exist.");
    }
}

header("Location: dashboard.php");
exit();
