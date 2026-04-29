<?php
session_start();
include "../admin/connection.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    header('Location: movies.php');
    exit;
}

$query = "SELECT * FROM movies WHERE id = $id";
$result = mysqli_query($conn, $query);
$movie = mysqli_fetch_assoc($result);

if(!$movie){
    header('Location: movies.php');
    exit;
}

// Check if reviews table exists
$tableCheck = "SHOW TABLES LIKE 'reviews'";
$tableResult = mysqli_query($conn, $tableCheck);

if(mysqli_num_rows($tableResult) > 0) {
    $reviewQuery = "SELECT * FROM reviews WHERE movie_id = $id ORDER BY created_at DESC";
    $reviewResult = mysqli_query($conn, $reviewQuery);
} else {
    $reviewResult = false;
}

// Fetch related movies
$movieGenres = explode(",", $movie['genre']);
$genreCondition = "";
foreach($movieGenres as $g){
    $g = trim($g);
    if(!empty($g)){
        if($genreCondition != "") $genreCondition .= " OR ";
        $genreCondition .= "genre LIKE '%$g%'";
    }
}

$relatedQuery = "SELECT * FROM movies WHERE ($genreCondition) AND id != $id LIMIT 6";
$relatedResult = mysqli_query($conn, $relatedQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title><?php echo htmlspecialchars($movie['title']); ?> - JETFLIX</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ===== LOADER ===== */
#loader-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    z-index: 9999;
}
.loader-logo img {
    animation: logoPulse 1.5s infinite;
    height: 150px;
    width: 150px;
}
.loader-text {
    display: flex;
    gap: 5px;
    font-size: 30px;
    font-weight: bold;
    color: white;
    margin-top: 20px;
}
.loader-text span {
    opacity: 0;
    animation: letterFade 1.2s forwards;
    color: #E50914;
}
.loader-text span:nth-child(1) { animation-delay: 0s; }
.loader-text span:nth-child(2) { animation-delay: 0.2s; }
.loader-text span:nth-child(3) { animation-delay: 0.4s; }
.loader-text span:nth-child(4) { animation-delay: 0.6s; }
.loader-text span:nth-child(5) { animation-delay: 0.8s; }
.loader-text span:nth-child(6) { animation-delay: 1s; }
.loader-text span:nth-child(7) { animation-delay: 1.2s; }
@keyframes logoPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}
@keyframes letterFade {
    0% { opacity: 0; transform: translateY(20px); }
    50% { opacity: 1; transform: translateY(0); }
    100% { opacity: 1; transform: translateY(0); }
}

/* Page Content - Initially hidden */
#page-content {
    display: none;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #0a0a0a;
    color: #fff;
    overflow-x: hidden;
}

/* ========== NAVBAR ========== */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.1));
    height: 70px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    backdrop-filter: blur(8px);
    transition: all 0.3s ease;
}

.logo {
    color: white;
    font-size: 26px;
    font-weight: bold;
}

.logo .s {
    color: #e50914;
    font-size: 42px;
    margin-right: 5px;
    font-weight: 800;
}

.menu {
    display: flex;
    list-style: none;
    gap: 38px;
    transition: all 0.3s ease;
}

.menu li {
    position: relative;
}

.menu a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: 0.2s;
    padding: 10px 0;
    display: inline-block;
}

.menu a:hover,
.menu a.active {
    color: #e50914;
}

.dropdown-menu {
    position: absolute;
    top: 45px;
    left: 0;
    background: #111;
    list-style: none;
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    min-width: 200px;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    z-index: 300;
    transition: all 0.3s ease;
    transform: translateY(10px);
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-menu li a {
    display: block;
    padding: 10px 20px;
    color: #ddd;
    font-size: 14px;
    transition: 0.2s;
}

.dropdown-menu li:hover {
    background: #e50914;
}

.dropdown-menu li:hover a {
    color: white;
}

/* Mobile Menu Button */
.menu-toggle {
    display: none;
    font-size: 24px;
    cursor: pointer;
    color: white;
    background: none;
    border: none;
    z-index: 1001;
}

/* User Menu Styles */
.user-menu {
    position: relative;
    display: inline-block;
}

.user-profile {
    background: #e50914;
    color: white;
    padding: 10px 24px;
    border-radius: 10px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.user-profile:hover {
    background: #b80710;
    transform: scale(1.02);
}

.user-dropdown {
    position: absolute;
    top: 50px;
    right: 0;
    background: #111;
    min-width: 220px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    z-index: 300;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    border: 1px solid rgba(229,9,20,0.3);
}

.user-menu:hover .user-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-info {
    padding: 15px 20px;
    color: #ddd;
    font-size: 14px;
    border-bottom: 1px solid #222;
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-info i {
    color: #e50914;
    font-size: 16px;
}

.dropdown-divider {
    height: 1px;
    background: #222;
    margin: 0;
}

.logout-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    color: #ddd;
    text-decoration: none;
    transition: 0.2s;
    font-size: 14px;
}

.logout-btn:hover {
    background: #e50914;
    color: white;
    border-radius: 0 0 12px 12px;
}

.logout-btn i {
    font-size: 14px;
}

.signup a {
    background: #e50914;
    color: white;
    padding: 10px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.signup a:hover {
    background: #b80710;
    transform: scale(1.02);
}

/* Responsive Navbar */
@media (max-width: 1024px) {
    .navbar {
        padding: 15px 40px;
    }
    .menu {
        gap: 25px;
    }
}
@media (max-width: 768px) {
    .navbar {
        padding: 12px 20px;
        height: 60px;
    }
    .menu-toggle {
        display: block;
    }
    .menu {
        position: fixed;
        top: 60px;
        left: -100%;
        width: 100%;
        background: #111;
        flex-direction: column;
        gap: 0;
        padding: 20px;
        transition: left 0.3s ease;
        z-index: 999;
        border-top: 1px solid #e50914;
        max-height: calc(100vh - 60px);
        overflow-y: auto;
    }
    .menu.active {
        left: 0;
    }
    .menu li {
        width: 100%;
        text-align: center;
    }
    .menu a {
        display: block;
        padding: 12px;
        font-size: 16px;
    }
    .dropdown-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        background: #1a1a1a;
        margin-top: 5px;
        display: none;
        width: 100%;
        text-align: center;
    }
    .dropdown.active .dropdown-menu {
        display: block;
    }
    .dropdown-menu li {
        padding: 8px;
    }
    .signup a {
        padding: 6px 16px;
        font-size: 12px;
    }
    .user-profile {
        padding: 6px 16px;
        font-size: 12px;
    }
    .user-dropdown {
        right: -10px;
        width: 180px;
    }
}

/* Main Container */
.movie-container {
    max-width: 1300px;
    margin: 100px auto 50px;
    padding: 30px;
    display: flex;
    gap: 50px;
    flex-wrap: wrap;
}

.movie-details {
    flex: 1;
    min-width: 300px;
}

.movie-title {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 15px;
    color: #e50914;
    line-height: 1.2;
}

.movie-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    color: #ddd;
    font-size: 16px;
}

.movie-meta span i {
    margin-right: 8px;
}

.rating {
    color: #FFD54A;
}

.genre {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.genre span {
    background: #222;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 14px;
    color: #ddd;
    transition: 0.3s;
}

.genre span:hover {
    background: #e50914;
    color: white;
    cursor: pointer;
}

.description {
    line-height: 1.8;
    margin-bottom: 30px;
    color: #ccc;
    font-size: 16px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 20px;
    margin-bottom: 35px;
    flex-wrap: wrap;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #1a1a1a;
    border: none;
    padding: 12px 24px;
    border-radius: 40px;
    color: white;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
}

.action-btn:hover {
    background: #e50914;
    transform: translateY(-2px);
}

.like-btn.active,
.watchlist-btn.active {
    background: #e50914;
}

.book-ticket-btn {
    width: 100%;
    background: linear-gradient(135deg, #e50914, #b80710);
    border: none;
    padding: 16px 30px;
    border-radius: 50px;
    color: white;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 20px;
    text-decoration: none;
}

.book-ticket-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(229, 9, 20, 0.4);
}

/* Movie Poster */
.movie-poster-wrapper {
    flex: 0 0 380px;
    position: relative;
}

.movie-poster {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
}

.movie-poster img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.4s;
}

.poster-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    opacity: 0;
    transition: opacity 0.3s;
}

.movie-poster:hover .poster-overlay {
    opacity: 1;
}

.movie-poster:hover img {
    transform: scale(1.05);
}

.hover-btn {
    width: 60px;
    height: 60px;
    background: #e50914;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
    color: white;
}

.hover-btn i {
    font-size: 24px;
}

.hover-btn:hover {
    transform: scale(1.15);
}

/* Responsive Movie Container */
@media (max-width: 768px) {
    .movie-container {
        flex-direction: column;
        margin-top: 80px;
        padding: 20px;
        gap: 30px;
    }
    .movie-poster-wrapper {
        flex: auto;
        max-width: 280px;
        margin: 0 auto;
    }
    .movie-title {
        font-size: 28px;
        text-align: center;
    }
    .movie-meta {
        justify-content: center;
    }
    .genre {
        justify-content: center;
    }
    .action-buttons {
        justify-content: center;
    }
    .description {
        text-align: center;
    }
}

/* Bottom Sections */
.bottom-sections {
    max-width: 1300px;
    margin: 0 auto 60px;
    padding: 0 30px;
}

.section-tabs {
    display: flex;
    gap: 10px;
    border-bottom: 2px solid #333;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.tab-btn {
    background: transparent;
    border: none;
    padding: 12px 30px;
    font-size: 18px;
    font-weight: 600;
    color: #888;
    cursor: pointer;
    transition: 0.3s;
}

.tab-btn.active {
    color: #e50914;
    border-bottom: 2px solid #e50914;
    margin-bottom: -2px;
}

.tab-content {
    display: none;
    animation: fadeIn 0.5s;
}

.tab-content.active {
    display: block;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.description-full {
    background: #111;
    padding: 30px;
    border-radius: 16px;
    line-height: 1.8;
    color: #ccc;
}

/* Rate & Review */
.rate-section {
    background: #111;
    padding: 30px;
    border-radius: 16px;
}

.rating-stars-input {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.star-input {
    font-size: 35px;
    color: #444;
    cursor: pointer;
    transition: 0.2s;
}

.star-input:hover,
.star-input.active {
    color: #FFD54A;
}

.review-form textarea,
.review-form input {
    width: 100%;
    padding: 12px 15px;
    background: #222;
    border: 1px solid #333;
    border-radius: 8px;
    color: white;
    margin-bottom: 15px;
}

.review-form button {
    background: #e50914;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

/* Reviews List */
.reviews-list {
    background: #111;
    border-radius: 16px;
    padding: 20px;
}

.review-card {
    background: #1a1a1a;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    border-left: 4px solid #e50914;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    flex-wrap: wrap;
    gap: 10px;
}

.reviewer-name {
    font-weight: 600;
    color: #e50914;
}

.review-rating {
    color: #FFD54A;
}

.review-date {
    font-size: 12px;
    color: #888;
}

.review-text {
    color: #ccc;
    line-height: 1.6;
}

.no-reviews {
    text-align: center;
    padding: 40px;
    color: #888;
}

/* Related Movies */
.related-section {
    margin-top: 50px;
    padding-top: 30px;
    border-top: 1px solid #333;
}

.related-title {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 30px;
    border-left: 5px solid #e50914;
    padding-left: 18px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 25px;
}

.related-card {
    cursor: pointer;
    transition: transform 0.3s;
    border-radius: 12px;
    overflow: hidden;
    background: #111;
}

.related-card:hover {
    transform: translateY(-5px);
}

.related-card img {
    width: 100%;
    aspect-ratio: 2/3;
    object-fit: cover;
}

.related-info {
    padding: 12px;
}

.related-info h4 {
    font-size: 14px;
    margin-bottom: 5px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.related-rating {
    font-size: 12px;
    color: #FFD54A;
}

/* Responsive Bottom Sections */
@media (max-width: 768px) {
    .bottom-sections {
        padding: 0 20px;
    }
    .tab-btn {
        padding: 10px 20px;
        font-size: 14px;
    }
    .related-grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 15px;
    }
    .description-full {
        padding: 20px;
        font-size: 14px;
    }
    .rate-section {
        padding: 20px;
    }
    .star-input {
        font-size: 28px;
    }
}

/* Toast Notification */
.toast {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    background: #e50914;
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 500;
    z-index: 2500;
    animation: toastFadeInOut 2.5s ease;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
}

@keyframes toastFadeInOut {
    0% {
        opacity: 0;
        transform: translateX(-50%) translateY(20px);
    }
    15% {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
    85% {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateX(-50%) translateY(20px);
    }
}

/* ========== FOOTER ========== */
.footer {
    background: linear-gradient(135deg, #0a0a0a 0%, #000000 100%);
    color: #fff;
    padding: 60px 0 0 0;
    margin-top: 50px;
    border-top: 1px solid rgba(229, 9, 20, 0.3);
    position: relative;
}
.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #e50914, #ff6b6b, #e50914);
}
.footer-container {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}
.footer-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
}
.footer-col h3 {
    color: #e50914;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 12px;
}
.footer-col h3::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 3px;
    background: #e50914;
    border-radius: 2px;
}
.footer-col p {
    color: #aaa;
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 14px;
}
.footer-logo h2 {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 15px;
}
.footer-logo .s {
    color: #e50914;
    font-size: 42px;
}
.footer-logo span {
    color: #e50914;
}
.social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}
.social-links a {
    width: 40px;
    height: 40px;
    background: #1a1a1a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    transition: all 0.3s;
    text-decoration: none;
}
.social-links a:hover {
    background: #e50914;
    transform: translateY(-3px);
}
.footer-col ul {
    list-style: none;
}
.footer-col ul li {
    margin-bottom: 12px;
}
.footer-col ul li a {
    color: #aaa;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}
.footer-col ul li a i {
    font-size: 12px;
    transition: 0.3s;
}
.footer-col ul li a:hover {
    color: #e50914;
    padding-left: 5px;
}
.footer-col ul li a:hover i {
    transform: translateX(3px);
}
.newsletter-text {
    font-size: 14px;
    margin-bottom: 15px;
}
.newsletter-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
}
.newsletter-form input {
    flex: 1;
    padding: 12px 15px;
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 30px;
    color: white;
    font-size: 14px;
    transition: 0.3s;
}
.newsletter-form input:focus {
    outline: none;
    border-color: #e50914;
}
.newsletter-form button {
    width: 45px;
    height: 45px;
    background: #e50914;
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.newsletter-form button:hover {
    background: #b80710;
    transform: scale(1.05);
}
.app-download h3 {
    margin-bottom: 15px;
    font-size: 18px;
}
.app-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.app-buttons a {
    display: inline-block;
    transition: 0.3s;
}
.app-buttons a:hover {
    transform: translateY(-3px);
}
.app-buttons img {
    height: 40px;
    width: auto;
}
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 20px 0;
    margin-top: 20px;
}
.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}
.footer-bottom p {
    color: #888;
    font-size: 13px;
}
.footer-bottom p i {
    color: #e50914;
}
.payment-methods {
    display: flex;
    gap: 15px;
    font-size: 24px;
    color: #666;
}
.payment-methods i {
    transition: 0.3s;
    cursor: pointer;
}
.payment-methods i:hover {
    color: #e50914;
    transform: scale(1.1);
}

/* Responsive Footer */
@media (max-width: 768px) {
    .footer {
        padding: 40px 0 0 0;
    }
    .footer-row {
        gap: 30px;
    }
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }
    .footer-col h3::after {
        left: 50%;
        transform: translateX(-50%);
    }
    .footer-col {
        text-align: center;
    }
    .social-links {
        justify-content: center;
    }
    .newsletter-form {
        max-width: 300px;
        margin: 0 auto 25px auto;
    }
    .app-buttons {
        justify-content: center;
    }
}
</style>
</head>
<body>

<!-- ========== LOADER ========== -->
<div id="loader-wrapper">
    <div class="loader-logo"><img src="./3D icon.png" alt="Logo"></div>
    <div class="loader-text">
        <span>J</span><span>E</span><span>T</span>
        <span>F</span><span>L</span><span>I</span><span>X</span>
    </div>
</div>

<!-- ========== PAGE CONTENT ========== -->
<div id="page-content">

<!-- ========== NAVBAR ========== -->
<nav class="navbar" id="navbar">
    <div class="logo"><span class="s">J</span>ETFLIX</div>
    <div class="menu-toggle" id="menuToggle">
        <i class="fa fa-bars"></i>
    </div>
    <ul class="menu" id="menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="movies.php">Movies</a></li>
        <li class="dropdown">
            <a href="#">Pages <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#">Blog <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="blog_listing.php">Blog Listing</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#">My Bookings <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="my_bookings.php">Current Booking</a></li>
                <li><a href="order_booking.php">Order Booking</a></li>
            </ul>
        </li>
    </ul>
    <div class="signup">
        <?php if($is_logged_in): ?>
        <div class="user-menu">
            <div class="user-profile">
                <i class="fa fa-user-circle"></i> <?php echo htmlspecialchars($user_name); ?>
                <i class="fa fa-caret-down"></i>
            </div>
            <div class="user-dropdown">
                <div class="user-info">
                    <i class="fa fa-envelope"></i> <?php echo htmlspecialchars($user_email); ?>
                </div>
                <div class="dropdown-divider"></div>
                <a href="logout.php" class="logout-btn">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <?php else: ?>
        <a href="login.php"><i class="fa fa-user"></i> Signup</a>
        <?php endif; ?>
    </div>
</nav>

<div class="movie-container">
    <div class="movie-details">
        <h1 class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></h1>
        <div class="movie-meta">
            <span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($movie['duration']); ?></span>
            <span class="rating"><i class="fa-solid fa-star"></i> <?php echo floatval($movie['rating']); ?>/10</span>
        </div>
        <div class="genre">
            <?php 
            $genres = preg_split('/[,\/]+/', $movie['genre']); 
            foreach($genres as $g){ 
                $g = trim($g);
                if($g) echo "<span>" . htmlspecialchars($g) . "</span>"; 
            } 
            ?>
        </div>
        <div class="description">
            <?php echo nl2br(htmlspecialchars($movie['description'])); ?>
        </div>
        
        <div class="action-buttons">
            <button class="action-btn" onclick="shareMovie()"><i class="fa-solid fa-share-nodes"></i> Share</button>
            <button class="action-btn like-btn" id="likeBtn"><i class="fa-regular fa-heart"></i> Like</button>
            <button class="action-btn watchlist-btn" id="watchlistBtn"><i class="fa-regular fa-bookmark"></i> Watchlist</button>
            <button class="action-btn" onclick="downloadMovie()"><i class="fa-solid fa-download"></i> Download</button>
        </div>
        
        <a href="booking.php?movie_id=<?php echo $movie['id']; ?>" class="book-ticket-btn">
            <i class="fa-solid fa-ticket"></i> Book Ticket <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
    
    <div class="movie-poster-wrapper">
        <div class="movie-poster">
            <?php 
            $imgPath = $movie['image'];
            if(strpos($imgPath, 'Upload_Images/') !== false){
                $imgPath = str_replace('Upload_Images/', '', $imgPath);
            }
            ?>
            <img src="../admin/Upload_Images/<?php echo htmlspecialchars($imgPath); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
            <div class="poster-overlay">
                <?php if($movie['movie_link'] && $movie['movie_link'] != ''){ ?>
                <a href="<?php echo htmlspecialchars($movie['movie_link']); ?>" target="_blank" class="hover-btn">
                    <i class="fa-solid fa-play"></i>
                </a>
                <?php } ?>
                <div class="hover-btn" onclick="watchTrailer()">
                    <i class="fa-solid fa-clapperboard"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bottom-sections">
    <div class="section-tabs">
        <button class="tab-btn active" data-tab="description">📖 Description</button>
        <button class="tab-btn" data-tab="rate">⭐ Rate & Review</button>
        <button class="tab-btn" data-tab="reviews">💬 Customer Reviews (<?php echo ($reviewResult && mysqli_num_rows($reviewResult)) ? mysqli_num_rows($reviewResult) : 0; ?>)</button>
    </div>
    
    <div class="tab-content active" id="description-tab">
        <div class="description-full">
            <p><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>
        </div>
    </div>
    
    <div class="tab-content" id="rate-tab">
        <div class="rate-section">
            <h3 style="margin-bottom: 20px;">Rate this movie</h3>
            <div class="rating-stars-input" id="ratingStars">
                <i class="fa-regular fa-star star-input" data-rating="1"></i>
                <i class="fa-regular fa-star star-input" data-rating="2"></i>
                <i class="fa-regular fa-star star-input" data-rating="3"></i>
                <i class="fa-regular fa-star star-input" data-rating="4"></i>
                <i class="fa-regular fa-star star-input" data-rating="5"></i>
            </div>
            <div class="review-form">
                <input type="text" id="reviewerName" placeholder="Your Name" required>
                <textarea id="reviewText" rows="4" placeholder="Write your review here..."></textarea>
                <button onclick="submitReview()"><i class="fa-solid fa-paper-plane"></i> Submit Review</button>
            </div>
        </div>
    </div>
    
    <div class="tab-content" id="reviews-tab">
        <div class="reviews-list" id="reviewsList">
            <?php 
            if($reviewResult && mysqli_num_rows($reviewResult) > 0){
                mysqli_data_seek($reviewResult, 0);
                while($review = mysqli_fetch_assoc($reviewResult)){
            ?>
            <div class="review-card">
                <div class="review-header">
                    <span class="reviewer-name"><i class="fa-regular fa-user"></i> <?php echo htmlspecialchars($review['name']); ?></span>
                    <span class="review-rating">
                        <?php 
                        $revRating = $review['rating'];
                        for($i=1; $i<=5; $i++){
                            if($i <= $revRating){
                                echo '<i class="fa-solid fa-star"></i>';
                            } else {
                                echo '<i class="fa-regular fa-star"></i>';
                            }
                        }
                        ?>
                    </span>
                    <span class="review-date"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                </div>
                <div class="review-text"><?php echo nl2br(htmlspecialchars($review['review'])); ?></div>
            </div>
            <?php 
                }
            } else {
                echo '<div class="no-reviews"><i class="fa-regular fa-comment-dots"></i><p>No reviews yet. Be the first to review!</p></div>';
            }
            ?>
        </div>
    </div>
    
    <div class="related-section">
        <h3 class="related-title"><i class="fa-solid fa-film"></i> Related Movies</h3>
        <div class="related-grid">
            <?php 
            if(mysqli_num_rows($relatedResult) > 0){
                while($related = mysqli_fetch_assoc($relatedResult)){
                    $relImg = $related['image'];
                    if(strpos($relImg, 'Upload_Images/') !== false){
                        $relImg = str_replace('Upload_Images/', '', $relImg);
                    }
            ?>
            <div class="related-card" onclick="window.location.href='movie_details.php?id=<?php echo $related['id']; ?>'">
                <img src="../admin/Upload_Images/<?php echo htmlspecialchars($relImg); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                <div class="related-info">
                    <h4><?php echo htmlspecialchars($related['title']); ?></h4>
                    <div class="related-rating">
                        <i class="fa-solid fa-star"></i> <?php echo floatval($related['rating']); ?>/10
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                echo '<div class="no-reviews" style="grid-column:1/-1;">No related movies found.</div>';
            }
            ?>
        </div>
    </div>
</div>

<!-- ========== FOOTER SECTION ========== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-col">
                <div class="footer-logo">
                    <h2><span class="s">J</span>ETFLIX</h2>
                    <p>Your ultimate destination for unlimited entertainment. Stream the latest movies, TV shows, and exclusive content in stunning quality.</p>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php"><i class="fa-solid fa-angle-right"></i> Home</a></li>
                    <li><a href="movies.php"><i class="fa-solid fa-angle-right"></i> Movies</a></li>
                    <li><a href="about.php"><i class="fa-solid fa-angle-right"></i> About Us</a></li>
                    <li><a href="contact.php"><i class="fa-solid fa-angle-right"></i> Contact Us</a></li>
                    <li><a href="blog_listing.php"><i class="fa-solid fa-angle-right"></i> Blog</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>My Bookings</h3>
                <ul>
                    <li><a href="checkout.php"><i class="fa-solid fa-angle-right"></i> Checkout</a></li>
                    <li><a href="order_booking.php"><i class="fa-solid fa-angle-right"></i> Order Booking</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p class="newsletter-text">Subscribe to get latest updates about new movies and exclusive offers.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                </form>
                
                <div class="app-download">
                    <h3>Download App</h3>
                    <div class="app-buttons">
                        <a href="#"><img src="../admin/Upload_Images/google-play.png" alt="Google Play"></a>
                        <a href="#"><img src="../admin/Upload_Images/app-store.png" alt="App Store"></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>&copy; 2024 JETFLIX. All rights reserved. | Designed with <i class="fa-solid fa-heart" style="color: #e50914;"></i> for movie lovers</p>
                <div class="payment-methods">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

</div>

<script>
// ========== LOADER LOGIC ==========
window.addEventListener("load", function(){
    const loader = document.getElementById("loader-wrapper");
    const content = document.getElementById("page-content");
    setTimeout(()=>{
        loader.style.transition = "opacity 1s";
        loader.style.opacity = 0;
        setTimeout(()=>{
            loader.style.display = "none";
            content.style.display = "block";
        }, 1000);
    }, 2500);
});

// ========== MOBILE MENU TOGGLE ==========
const menuToggle = document.getElementById('menuToggle');
const menu = document.getElementById('menu');
const dropdowns = document.querySelectorAll('.dropdown');

if(menuToggle) {
    menuToggle.addEventListener('click', function() {
        menu.classList.toggle('active');
    });
}

// Handle dropdown on mobile
dropdowns.forEach(dropdown => {
    const link = dropdown.querySelector('a');
    if(link) {
        link.addEventListener('click', function(e) {
            if(window.innerWidth <= 768) {
                e.preventDefault();
                dropdown.classList.toggle('active');
            }
        });
    }
});

const movieId = <?php echo $movie['id']; ?>;
let selectedRating = 0;

// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(this.dataset.tab + '-tab').classList.add('active');
    });
});

// Rating stars
document.querySelectorAll('.star-input').forEach(star => {
    star.addEventListener('click', function() {
        selectedRating = parseInt(this.dataset.rating);
        document.querySelectorAll('.star-input').forEach((s, i) => {
            if(i < selectedRating) s.className = 'fa-solid fa-star star-input active';
            else s.className = 'fa-regular fa-star star-input';
        });
    });
    
    star.addEventListener('mouseover', function() {
        const rating = parseInt(this.dataset.rating);
        document.querySelectorAll('.star-input').forEach((s, i) => {
            if(i < rating) s.className = 'fa-solid fa-star star-input';
            else s.className = 'fa-regular fa-star star-input';
        });
    });
    
    star.addEventListener('mouseout', function() {
        document.querySelectorAll('.star-input').forEach((s, i) => {
            if(i < selectedRating) s.className = 'fa-solid fa-star star-input active';
            else s.className = 'fa-regular fa-star star-input';
        });
    });
});

function submitReview() {
    const name = document.getElementById('reviewerName').value;
    const review = document.getElementById('reviewText').value;
    
    if(!name || !review) { showToast('Please fill all fields'); return; }
    if(selectedRating === 0) { showToast('Please select a rating'); return; }
    
    fetch('submit_review.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `movie_id=${movieId}&name=${encodeURIComponent(name)}&rating=${selectedRating}&review=${encodeURIComponent(review)}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showToast('Review submitted successfully!');
            document.getElementById('reviewerName').value = '';
            document.getElementById('reviewText').value = '';
            selectedRating = 0;
            document.querySelectorAll('.star-input').forEach(s => s.className = 'fa-regular fa-star star-input');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(data.error || 'Error submitting review');
        }
    });
}

function shareMovie() {
    if(navigator.share) {
        navigator.share({title: '<?php echo addslashes($movie['title']); ?>', url: window.location.href});
    } else {
        navigator.clipboard.writeText(window.location.href);
        showToast('Link copied!');
    }
}

function downloadMovie() { showToast('Download option coming soon!'); }

function watchTrailer() {
    <?php if($movie['movie_link'] && $movie['movie_link'] != ''){ ?>
    window.open('<?php echo htmlspecialchars($movie['movie_link']); ?>', '_blank');
    <?php } else { showToast('Trailer not available'); } ?>
}

function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

// Like and Watchlist from localStorage
let liked = JSON.parse(localStorage.getItem('liked_movies') || '[]');
let watchlist = JSON.parse(localStorage.getItem('watchlist_movies') || '[]');

if(liked.includes(movieId)) {
    document.getElementById('likeBtn').classList.add('active');
    document.getElementById('likeBtn').innerHTML = '<i class="fa-solid fa-heart"></i> Liked';
}

if(watchlist.includes(movieId)) {
    document.getElementById('watchlistBtn').classList.add('active');
    document.getElementById('watchlistBtn').innerHTML = '<i class="fa-solid fa-bookmark"></i> Watchlisted';
}

document.getElementById('likeBtn').onclick = function() {
    if(this.classList.contains('active')) {
        this.classList.remove('active');
        this.innerHTML = '<i class="fa-regular fa-heart"></i> Like';
        liked = liked.filter(id => id !== movieId);
    } else {
        this.classList.add('active');
        this.innerHTML = '<i class="fa-solid fa-heart"></i> Liked';
        liked.push(movieId);
    }
    localStorage.setItem('liked_movies', JSON.stringify(liked));
};

document.getElementById('watchlistBtn').onclick = function() {
    if(this.classList.contains('active')) {
        this.classList.remove('active');
        this.innerHTML = '<i class="fa-regular fa-bookmark"></i> Watchlist';
        watchlist = watchlist.filter(id => id !== movieId);
    } else {
        this.classList.add('active');
        this.innerHTML = '<i class="fa-solid fa-bookmark"></i> Watchlisted';
        watchlist.push(movieId);
    }
    localStorage.setItem('watchlist_movies', JSON.stringify(watchlist));
};

// Newsletter Form
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    if(email) {
        showToast('Thanks for subscribing! 🎉');
        this.reset();
    }
});
</script>

</body>
</html>