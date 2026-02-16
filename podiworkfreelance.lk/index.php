<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Find the perfect <span>local talent</span> for your business.</h1>
        <p>A Sri Lankan marketplace for small businesses to connect with skilled local freelancers. Get project done,
            safely and reliably.</p>

        <div class="search-container">
            <input type="text" placeholder="Try 'logo design' or 'video editing'...">
            <button class="btn btn-primary">Search</button>
        </div>

        <div class="popular-tags">
            <span style="font-size: 0.9rem; color: #636e72;">Popular: </span>
            <button class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Social Media</button>
            <button class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Data Entry</button>
        </div>
    </div>
    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1171&q=80"
            alt="Freelancers working">
    </div>
</section>

<section class="categories">
    <h2>Explore Categories</h2>
    <div class="category-grid">
        <?php
        $cats = $conn->query("SELECT * FROM categories LIMIT 6");
        while ($cat = $cats->fetch_assoc()):
            ?>
            <div class="category-card">
                <i class="material-icons">
                    <?php echo $cat['icon']; ?>
                </i>
                <h3>
                    <?php echo $cat['name']; ?>
                </h3>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="featured">
    <div class="section-header">
        <h2>Featured Local Gigs</h2>
        <a href="#" style="color: var(--secondary-green); font-weight: 600;">View All ></a>
    </div>

    <div class="gig-grid">
        <!-- Sample Featured Gigs -->
        <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="gig-card">
                <div class="gig-image">
                    <span class="top-rated-badge">FEATURED</span>
                    <img src="https://picsum.photos/seed/<?php echo $i; ?>/300/200" alt="Gig Image"
                        style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div class="gig-details">
                    <div class="seller-info">
                        <div class="seller-img"></div>
                        <span style="font-size: 0.9rem; font-weight: 600;">SriLankan_Dev
                            <?php echo $i; ?>
                        </span>
                    </div>
                    <h3 class="gig-title">I will create a professional modern website for your Sri Lankan business</h3>
                    <div class="gig-footer">
                        <div class="rating">
                            <i class="material-icons" style="font-size: 1rem;">star</i>
                            <span>4.9 (12)</span>
                        </div>
                        <div class="price">
                            <span style="font-size: 0.8rem; color: #636e72; font-weight: 400;">Starting at</span><br>
                            <span>Rs.
                                <?php echo $i * 5000; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>