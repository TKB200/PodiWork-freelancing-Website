<?php
include 'includes/config.php';

// Mock session if not set for demo purposes
if (!isset($_SESSION['user_role'])) {
    $_SESSION['user_role'] = 'buyer'; // default
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'DemoUser';
}

// Toggle logic
if (isset($_GET['switch'])) {
    $_SESSION['user_role'] = ($_SESSION['user_role'] == 'buyer') ? 'seller' : 'buyer';
    header("Location: dashboard.php");
    exit();
}

include 'includes/header.php';
?>

<div class="dashboard-container" style="padding: 2rem 5%;">
    <div
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; background: white; padding: 1.5rem; border-radius: 15px; box-shadow: var(--shadow);">
        <div>
            <h1>Hello,
                <?php echo $_SESSION['username']; ?>! 👋
            </h1>
            <p>Welcome to your
                <?php echo ucfirst($_SESSION['user_role']); ?> Dashboard
            </p>
        </div>
        <a href="?switch=1" class="btn btn-primary">
            Switch to
            <?php echo ($_SESSION['user_role'] == 'buyer') ? 'Seller' : 'Buyer'; ?> Mode
        </a>
    </div>

    <?php if ($_SESSION['user_role'] == 'seller'): ?>
        <!-- Seller Mode -->
        <div class="seller-stats"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div
                style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; box-shadow: var(--shadow);">
                <h3 style="color: #636e72; font-size: 0.9rem;">Active Orders</h3>
                <h2 style="font-size: 2rem;">05</h2>
            </div>
            <div
                style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; box-shadow: var(--shadow);">
                <h3 style="color: #636e72; font-size: 0.9rem;">Earnings (LKR)</h3>
                <h2 style="font-size: 2rem;">Rs. 45,000</h2>
            </div>
            <div
                style="background: white; padding: 1.5rem; border-radius: 15px; text-align: center; box-shadow: var(--shadow);">
                <h3 style="color: #636e72; font-size: 0.9rem;">Rating</h3>
                <h2 style="font-size: 2rem; color: var(--accent-gold);">4.9 ⭐</h2>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <div class="manage-gigs"
                style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2>Manage Your Gigs</h2>
                    <button class="btn btn-outline">+ Create New Gig</button>
                </div>
                <!-- Mini Table -->
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="border-bottom: 1px solid #eee; text-align: left;">
                        <th style="padding: 1rem;">Gig Details</th>
                        <th>Impressions</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 1rem; display: flex; align-items: center; gap: 10px;">
                            <div style="width: 50px; height: 35px; background: #eee; border-radius: 5px;"></div>
                            <span>Logo Design for Local Startups</span>
                        </td>
                        <td>1.2k</td>
                        <td>Rs. 2500</td>
                        <td><span style="color: green;">Active</span></td>
                    </tr>
                </table>
            </div>

            <div class="portfolio-upload"
                style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                <h2>Portfolio Upload</h2>
                <p style="font-size: 0.9rem; color: #636e72; margin-bottom: 1.5rem;">Showcase your best work to local
                    buyers.</p>
                <div
                    style="border: 2px dashed #ccc; padding: 2rem; text-align: center; border-radius: 10px; cursor: pointer;">
                    <i class="material-icons" style="font-size: 3rem; color: #ccc;">cloud_upload</i>
                    <p>Click or drag images to upload</p>
                </div>
                <div class="portfolio-preview"
                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 1rem;">
                    <div style="aspect-ratio: 1/1; background: #eee; border-radius: 5px;"></div>
                    <div style="aspect-ratio: 1/1; background: #eee; border-radius: 5px;"></div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Buyer Mode -->
        <div class="buyer-dashboard">
            <div
                style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h2>Active Requests</h2>
                <p style="color: #636e72;">You haven't posted any requests lately.</p>
                <button class="btn btn-primary" style="margin-top: 1rem;">Post a Project Job</button>
            </div>

            <h2>Recommended for You</h2>
            <div class="gig-grid" style="margin-top: 1.5rem;">
                <!-- Sample buyer recommendations -->
                <div class="gig-card">
                    <div class="gig-image">
                        <img src="https://picsum.photos/seed/b1/300/200" alt="Gig"
                            style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <div class="gig-details">
                        <h3 class="gig-title">I will handle your social media marketing (FB/IG)</h3>
                        <div class="gig-footer">
                            <div class="rating">4.8 ⭐</div>
                            <div class="price">Rs. 8,000</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>