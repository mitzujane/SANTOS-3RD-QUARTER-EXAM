<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

$provinces = [
    "Ilocos Norte",
    "Vigan, Ilocos Sur",
    "Baguio",
    "Pampanga",
    "Manila",
    "Batangas",
    "Coron, Palawan",
    "Boracay",
];

$images = [
    "ilocos.gif",
    "vigan.gif",
    "baguio.gif",
    "pampanga.gif",
    "manila.gif",
    "batangas.gif",
    "coron.gif",
    "boracay.gif",
];


$province_desc = [
    "Experience a scenic drive through Ilocos Norte, where the mountains meet the sea along the winding Patapat Viaduct. The journey includes a stop at the historic Cape Bojeador Lighthouse, one of the last Spanish colonial lighthouses of its kind. It’s a brief, beautiful escape into the heritage and natural landscapes of the Philippines.",
    "Experience the historic charm of Vigan, a UNESCO World Heritage site that feels like a living museum. This journey takes you through one of the world's best-preserved Spanish colonial towns, where you can walk along cobblestone streets lined with heritage houses dating back to the 1500s. It’s a brief, soulful escape into the heart of Philippine history and culture.",
    "Experience the refreshing, evergreen parks of Baguio, where the high altitude and cool mountain air create the perfect home for towering pine trees and vibrant flora. This journey takes you park-hopping through breathtaking views and lush landscapes that define the 'Summer Capital' of the Philippines. It’s a brief, scenic escape into a world of natural beauty and serene highland retreats.",
    "Discover why Pampanga is celebrated as the culinary capital of the Philippines. This journey dives into a vibrant food scene where culture and tradition blend into a unique fusion of Kapampangan flavors. It’s a colorful, delicious escape that proves there's always something new to taste in this foodie hotspot.",
    "Explore the energetic food streets of Manila, a city that truly loves to eat. From quick, no-fuss bites to local food crawls that offer a taste of the world, this tour showcases the delicious diversity of the capital. It’s a short, appetizing adventure perfect for anyone looking to find their next favorite meal in the heart of the city.",
    "Wander through Barangay Balisong in historic Batangas, the home of the legendary butterfly knife. Meet craftsmen like Mr. Ona, who has been perfecting this art since he was 12 years old, keeping a symbol of bravery and Filipino skill alive. It’s a brief, fascinating look at a heritage craft that remains a proud go-to souvenir.",
    "Discover the stunning islands of Coron, Palawan, where emerald waters meet towering limestone cliffs that date back to the Jurassic era. This virtual tour takes you on an island-hopping adventure through breathtaking landscapes, from hidden lagoons to historic island towns rich with local culture. It’s a brief, awe-inspiring escape into one of the most beautiful destinations in the Philippines.",
    "Experience the endless fun of Boracay, a world-famous island destination known for its stunning turquoise waters and vibrant adventure scene. This journey takes you from the sky to the waves, offering a bird’s-eye view of the sea through parasailing and the thrill of jet skiing and kiteboarding. Whether you’re racing on a banana boat or enjoying a peaceful sunset while paddleboarding, Boracay offers an unforgettable escape that captures the true spirit of island life.",
    ]
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HOMEPAGE</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="video-bg-wrapper">
        <video class="video-bg" src="video-two.mp4" autoplay muted loop playsinline></video>
        <div class="video-overlay"></div>

        <!-- Navbar -->
        <nav class="navbar">
            <a href="index.php" class="navbar-brand">
                <img
                    class="navbar-logo"
                    src="logo,png"
                    onerror="this.style.background='#e87c1e';this.src='';"
                    alt="Logo" />
                <span class="navbar-title">Tara, Travel?
                </span>
            </a>
            <div class="navbar-actions">
                <span style="color:#aaa;font-size:.9rem;margin-right:8px;">
                    Hi, <?= htmlspecialchars($_SESSION['registered_name'] ?? 'User') ?>
                </span>

                <a href="logout.php" class="btn-outline btn-logout">Logout</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="homepage-main">
            <h2> LOVE PHILIPPINES</h2>

            <div class="province-grid">
                <?php for ($i = 0; $i < count($provinces); $i++): ?>
                    <div class="province-card">
                        <img
                            src="<?= htmlspecialchars($images[$i]) ?>"
                            alt="<?= htmlspecialchars($provinces[$i]) ?>"
                            onerror="this.src='https://via.placeholder.com/300x220?text=No+Image';" />
                        <div class="province-body">
                            <h3><?= htmlspecialchars($provinces[$i]) ?></h3>
                            <p><?= htmlspecialchars($province_desc[$i]) ?></p>
                        </div>
                        <div class="province-footer">                            
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </main>

        <!-- Footer -->
        <footer>
            <div>Copyright &copy; 2026. All rights reserved.</div>
            <div>Designed with <span class="heart">&#9829;</span> | Computer Programming - D</div>
        </footer>
    </div>
</body>

</html>