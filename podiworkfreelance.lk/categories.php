<?php include 'includes/header.php'; ?>

<div style="padding: 4rem 5%;">
    <div style="text-align: center; margin-bottom: 4rem;">
        <h1 style="font-size: 3rem;">All Categories</h1>
        <p style="color: #636e72;">Find the exact service you need from our talented Sri Lankan community.</p>
    </div>

    <div class="category-grid">
        <?php
        $cats = $conn->query("SELECT * FROM categories");
        while ($cat = $cats->fetch_assoc()):
            ?>
            <div class="category-card" onclick="location.href='search.php?cat=<?php echo $cat['id']; ?>'">
                <i class="material-icons" style="font-size: 3.5rem;">
                    <?php echo $cat['icon']; ?>
                </i>
                <h3 style="margin-top: 1rem;">
                    <?php echo $cat['name']; ?>
                </h3>
                <p style="font-size: 0.8rem; color: #b2bec3; margin-top: 0.5rem; transition: inherit;">150+ Professionals
                </p>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Featured Monetization Section -->
    <div
        style="margin-top: 6rem; background: var(--primary-green); color: white; padding: 4rem; border-radius: 30px; display: flex; align-items: center; justify-content: space-between;">
        <div style="max-width: 600px;">
            <h2 style="color: white; font-size: 2.5rem; margin-bottom: 1rem;">Are you a local creator?</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">Boost your visibility and get 10x more
                orders by featuring your services on our front page.</p>
            <button class="btn"
                style="background: var(--accent-gold); color: var(--primary-green); font-weight: 800;">Get Featured
                Now</button>
        </div>
        <div style="font-size: 8rem; opacity: 0.2;">
            <i class="material-icons" style="font-size: inherit;">trending_up</i>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>