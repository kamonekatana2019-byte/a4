<?php require __DIR__ . '/ajax.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-0LY0HY7L01');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Festive Ideas Dining - Holiday feast banquet menus, slow-roasted heritage poultry, truffle pan reductions, champagne pairings, and festive table settings.">
    <title>Festive Ideas Dining | Holiday Celebration Feast Vault</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Festive<span>IdeasDining</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="collections.html">Collections</a></li>
                <li><a href="blog/index.html">Blogs</a></li>
                <li><a href="privacy-policy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>
            <button class="menu-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- SECTION 1: FESTIVE CELEBRATION FEAST HERO -->
        <section class="hero-dining-section">
            <div class="hero-dining-container">
                
                <!-- Left Text Column -->
                <div class="hero-dining-text reveal-item">
                    <span class="hero-badge">HOLIDAY FEAST TABLE /// CELEBRATION 5.0</span>
                    <h1><span class="gradient-text">Festive Ideas Dining</span> & Celebration Vault</h1>
                    <p class="hero-desc">Explore holiday feast banquet menus, slow-roasted heritage poultry, black truffle pan reductions, champagne pairings, and velvet festive table styling.</p>
                    
                    <div class="hero-btns" style="justify-content: flex-start; margin-bottom: 2.5rem;">
                        <a href="collections.html" class="btn btn-primary">Explore Festive Vault</a>
                        <a href="#blueprint" class="btn btn-secondary">Feast Menu Blueprint</a>
                    </div>

                    <div style="display: flex; gap: 2rem; border-top: 1px solid rgba(230, 57, 70, 0.25); padding-top: 2rem; flex-wrap: wrap;">
                        <div><strong style="color: var(--color-primary); font-size: 1.6rem; display: block; font-family: var(--font-heading);">5-Star Rated</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Celebration Catering</span></div>
                        <div><strong style="color: var(--color-primary); font-size: 1.6rem; display: block; font-family: var(--font-heading);">100% Organic</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Heritage Ingredients</span></div>
                        <div><strong style="color: var(--color-primary); font-size: 1.6rem; display: block; font-family: var(--font-heading);">Vintage Pair</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Grand Cru Champagne</span></div>
                    </div>
                </div>

                <!-- Right Hero Image Column with Floating Review Pill -->
                <div class="hero-dining-image reveal-item">
                    <div class="hero-dining-img-wrapper">
                        <img src="img/hero_dining.jpg" alt="Lavish holiday banquet table with candles, roasted turkey, and festive centerpieces" loading="lazy">
                    </div>
                    
                    <div class="floating-badge">
                        <div class="floating-badge-icon">🍷</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block; font-size: 1rem;">4.9 ★ (5,200+ Celebratory Diners)</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Festive Ideas Dining</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECTION 2: CONTINUOUS CHAMPAGNE GOLD MARQUEE TICKER BAND -->
        <div class="marquee-band">
            <div class="marquee-content">
                FESTIVE IDEAS DINING /// HOLIDAY CELEBRATION FEASTS /// GOURMET BANQUET MENUS /// FESTIVE TABLE STYLING /// BLACK TRUFFLE REDUCTIONS /// GRAND CRU PAIRINGS ///
            </div>
            <div class="marquee-content">
                FESTIVE IDEAS DINING /// HOLIDAY CELEBRATION FEASTS /// GOURMET BANQUET MENUS /// FESTIVE TABLE STYLING /// BLACK TRUFFLE REDUCTIONS /// GRAND CRU PAIRINGS ///
            </div>
        </div>

        <!-- SECTION 3: 4-COLUMN FESTIVE DINING CAPSULES -->
        <section style="padding: 6rem 2rem 3rem;">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>THE FESTIVE FEAST CAPSULES</h2>
                <p>Curated with organic heritage turkeys, black truffle reductions, and velvet table styling.</p>
            </div>

            <div class="product-grid reveal-item">
                
                <!-- Capsule 1 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 01</span>
                    <h3>Holiday Roasted Heritage Banquets</h3>
                    <p class="blog-excerpt">Slow-roasted heritage turkeys and prime rib roasts served with wild herb pan drippings and cranberry glaze.</p>
                </div>

                <!-- Capsule 2 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 02</span>
                    <h3>Artisanal Festive Dessert Towers</h3>
                    <p class="blog-excerpt">Multi-tiered holiday dessert displays featuring dark chocolate Yule logs, spiced tartlets, and macarons.</p>
                </div>

                <!-- Capsule 3 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 03</span>
                    <h3>Celebration Wine & Champagne Pairings</h3>
                    <p class="blog-excerpt">Sommelier-selected Grand Cru vintage champagnes and aged Bordeaux reds matched to roast courses.</p>
                </div>

            </div>
        </section>

        <!-- SECTION 4: THE FESTIVE FEAST ROAST & TABLE STYLING BLUEPRINT -->
        <section id="blueprint" style="background-color: var(--color-secondary); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>THE FESTIVE FEAST ROAST BLUEPRINT</h2>
                <p>Deconstructing 12-hour herb brining, black truffle pan reductions, and velvet table settings.</p>
            </div>
            
            <div class="luxury-card manifesto-box reveal-item" style="max-width: 980px; margin: 0 auto; padding: 4rem 3.5rem;">
                <div style="display: flex; gap: 3.5rem; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px; height: 380px; border-radius: 14px; overflow: hidden; border: 1px solid var(--color-border);">
                        <img src="img/craft.jpg" alt="Close-up of chef carving slow-roasted heritage meat and spooning festive truffle reduction" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1.3; min-width: 300px;">
                        <span class="hero-badge">FEAST PROTOCOL</span>
                        <h3 style="font-size: 2rem; margin-top: 0.5rem; margin-bottom: 1.2rem;">12-Hour Heritage Roast Brining & Truffle Glaze</h3>
                        <p style="color: var(--color-fg-muted); font-size: 1.05rem; line-height: 1.9; margin-bottom: 1.5rem;">"Mass-catered holiday banquets often suffer from dry, bland meats and instant gravy powders. At Festive Ideas Dining, our master executive chefs brine free-range heritage birds for 12 hours in fresh rosemary, sage, and sea salt, finishing with a rich reduction of French black truffles and Madeira wine."</p>
                        <p style="color: var(--color-primary); font-weight: 700; font-family: var(--font-heading); font-size: 1.1rem; letter-spacing: 1px;">&mdash; EXECUTIVE BANQUET CHEF &bull; FESTIVE IDEAS DINING</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: CURATED FESTIVE IDEAS DINING SELECTIONS GRID -->
        <section id="dining-catalog">
            <div class="section-title reveal-item">
                <h2>CURATED FESTIVE CELEBRATION SELECTIONS</h2>
                <p>Reserve gourmet holiday banquets, dessert towers, and festive table decor kits.</p>
            </div>
            
            <div class="product-grid">
                
                <!-- Item 1 -->
                <div class="luxury-card dining-card reveal-item" data-category="roasts">
                    <div class="product-img-wrapper">
                        <span class="category-tag">HERITAGE BANQUET</span>
                        <span class="price-badge">$185</span>
                        <img src="img/dining1.jpg" alt="Artisanal festive roast turkey platter with cranberry reduction glaze" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (580 Guest Reviews)</div>
                    <h3>Royal Heritage Roast Turkey Banquet</h3>
                    <p class="blog-excerpt">Slow-roasted organic turkey with chestnut stuffing, spiced cranberry compote, and truffle jus.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-primary); font-weight: 600;">Poultry: 100% Free-Range Organic</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Feast Menu</a>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="luxury-card dining-card reveal-item" data-category="desserts">
                    <div class="product-img-wrapper">
                        <span class="category-tag">DESSERT TOWER</span>
                        <span class="price-badge">$125</span>
                        <img src="img/dining2.jpg" alt="Festive dessert tower with champagne glasses and gold rimmed dessert plates" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (490 Guest Reviews)</div>
                    <h3>Grand Celebration Pastry & Dessert Tower</h3>
                    <p class="blog-excerpt">3-tier dessert tower featuring dark chocolate Yule logs, hazelnut praline tarts, and gold macarons.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-primary); font-weight: 600;">Pastry: Artisanal French Valrhona</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Feast Menu</a>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="luxury-card dining-card reveal-item" data-category="decor">
                    <div class="product-img-wrapper">
                        <span class="category-tag">TABLE STYLING</span>
                        <span class="price-badge">$220</span>
                        <img src="img/dining3.jpg" alt="Elegant holiday table setting with crimson velvet napkins and brass candlesticks" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (410 Guest Reviews)</div>
                    <h3>Crimson Velvet & Brass Festive Table Styling Kit</h3>
                    <p class="blog-excerpt">Bespoke holiday dining table decor kit with velvet runners, antiqued brass candlesticks, and gold chargers.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-primary); font-weight: 600;">Linens: Pure Velvet & Brass</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">View Feast Menu</a>
                    </div>
                </div>

            </div>
            
            <div style="text-align: center; margin-top: 4rem;" class="reveal-item">
                <a href="collections.html" class="btn btn-secondary">Explore Complete Festive Ideas Catalog</a>
            </div>
        </section>

        <!-- SECTION 6: ORGANIC CELEBRATION INGREDIENTS & MASS CATERED AUDIT MATRIX TABLE -->
        <section class="comparison-section">
            <div class="section-title reveal-item">
                <h2>FESTIVE DINING QUALITY & INGREDIENT AUDIT MATRIX</h2>
                <p>Compare Festive Ideas Dining standards against commercial mass catering options.</p>
            </div>
            
            <div class="luxury-card reveal-item" style="padding: 2.5rem; overflow-x: auto; border-radius: 16px;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 600px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--color-border); font-weight: 600;">
                            <th style="padding: 1rem; font-family: var(--font-heading); font-size: 1.4rem;">Culinary Spec</th>
                            <th style="padding: 1rem; color: var(--color-primary); font-family: var(--font-heading); font-size: 1.4rem;">Festive Ideas Dining</th>
                            <th style="padding: 1rem; color: var(--color-fg-muted); font-family: var(--font-heading); font-size: 1.4rem;">Mass Commercial Caterers</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Poultry & Meat Sourcing</td>
                            <td style="padding: 1rem; color: var(--color-primary);">100% Free-Range Organic Heritage Breeds</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Factory farmed frozen injected poultry</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Sauce & Pan Reduction</td>
                            <td style="padding: 1rem; color: var(--color-accent);">12-Hour French Black Truffle & Madeira Reduction</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Instant cornstarch powder gravy mixes</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Pastry & Chocolate Quality</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Pure Valrhona French Chocolate & Grass-Fed Butter</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Hydrogenated palm oil shortenings & artificial vanilla</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Wine & Champagne Pairings</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Grand Cru Vintage Champagnes & Aged Bordeaux</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Cheap bulk table wine blends</td>
                        </tr>
                        <tr>
                            <td style="padding: 1rem; font-weight: 600;">Table Decor & Linens</td>
                            <td style="padding: 1rem; color: var(--color-accent);">Crimson Velvet Linens & Solid Antiqued Brass Details</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Disposable paper napkins & plastic centerpieces</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SECTION 7: FESTIVE GUEST REVIEWS -->
        <section id="testimonials">
            <div class="section-title reveal-item">
                <h2>FESTIVE CELEBRATION GUEST REVIEWS</h2>
                <p>Read reviews from event hosts, culinary critics, and holiday party organizers.</p>
            </div>
            
            <div class="testimonials-grid">
                
                <!-- Review 1 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The roasted heritage turkey with black truffle reduction was the star of our Christmas banquet. Guests are still talking about it!"</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">EH</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Eleanor H.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Holiday Host &bull; New York</span>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The crimson velvet table setting kit transformed our dining room into a 5-star royal banquet hall. Truly spectacular elegance."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">AR</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Alexander R.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Event Designer &bull; Chicago</span>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"Grand Cru champagne pairings matched every course to perfection. Festive Ideas Dining is our go-to for all holiday celebrations."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">CD</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Claire D.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-primary);">Food & Wine Critic &bull; Boston</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECTION 8: INTERACTIVE ACCORDION FAQ -->
        <section id="faq" style="background-color: var(--color-secondary); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>FREQUENTLY ASKED QUESTIONS</h2>
                <p>Everything you need to know about holiday banquet catering, table styling, and wine pairings.</p>
            </div>
            
            <div class="faq-container reveal-item">
                
                <!-- FAQ 1 -->
                <div class="faq-item active">
                    <div class="faq-question">
                        <h3>What makes your holiday roasts superior to commercial catering?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We source exclusively 100% free-range organic heritage breeds, brined for 12 hours in wild herbs and slow-roasted to achieve golden crisp skin and moist, tender meat.</p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can banquet menus be customized for dietary preferences?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We offer organic vegetarian, gluten-free, and nut-free holiday banquet courses prepared with equal culinary artistry.</p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How far in advance should we reserve holiday banquet packages?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We recommend booking festive banquet packages at least 3 to 4 weeks prior to your event date to ensure preferred delivery schedules.</p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Are the table styling linens and brassware reusable?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely! All crimson velvet runners, antiqued brass candlesticks, and gold chargers are heirloom quality designed for lifetime holiday hosting.</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- REGISTRY NEWSLETTER & FOOTER -->
        <section class="newsletter-section reveal-item">
            <div class="luxury-card newsletter-box">
                <h2>JOIN THE FESTIVE DINING CLUB</h2>
                <p>Subscribe to our festive dining newsletter. Receive private invitations to seasonal banquet menu drops, wine pairing masterclasses, and table styling guides.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for joining the Festive Dining Club!');">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </section>

        <!-- Recent Gazette Articles -->
        <section class="recent-blogs">
            <div class="section-title reveal-item">
                <h2>FROM THE FESTIVE DINING GAZETTE</h2>
                <p>Expert articles on slow-roasted banquets, table styling, and champagne pairings.</p>
            </div>
            
            <div class="blog-grid">
                <!-- Blog 1 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/journal1.jpg" alt="Heritage organic festive poultry vs factory farmed frozen bird flavor audit" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Roast Mastery</span>
                        <h3>Slow-Roasted Holiday Banquets</h3>
                        <p class="blog-excerpt">12-hour herb brining techniques and crisp skin roasting science.</p>
                        <a href="blog/mastering-the-art-of-slow-roasted-holiday-banquets.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>

                <!-- Blog 2 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/craft.jpg" alt="Styling a festive holiday table with natural pinecones and velvet linens" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Table Aesthetics</span>
                        <h3>Luxurious Table Setting Guide</h3>
                        <p class="blog-excerpt">Layering velvet runners, antiqued brassware, and festive centerpieces.</p>
                        <a href="blog/styling-a-luxurious-festive-dinner-table-setting.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>

                <!-- Blog 3 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/journal2.jpg" alt="Artisanal festive dessert towers and pastry crafting" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Pastry Craft</span>
                        <h3>Artisanal Festive Dessert Towers</h3>
                        <p class="blog-excerpt">Building multi-tiered holiday displays with French Valrhona chocolate.</p>
                        <a href="blog/artisanal-festive-dessert-towers-and-pastry-crafting.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer (Sleek Compact Logo: 1.35rem) -->
    <footer>
        <div class="footer-container">
            <div class="footer-col" style="flex: 1.5;">
                <a href="index.php" class="logo" style="margin-bottom: 2rem; display: inline-block;">Festive<span>IdeasDining</span></a>
                <p>Festive Ideas Dining crafts holiday feast banquet menus, slow-roasted heritage poultry, black truffle pan reductions, champagne pairings, and festive table settings.</p>
            </div>
            <div class="footer-col">
                <h4>Drawer Navigation</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="collections.html">Collections</a></li>
                    <li><a href="blog/index.html">Blogs / Gazette</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Compliance</h4>
                <ul>
                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="cookies.html">Cookies Policy</a></li>
                </ul>
            </div>
            <div class="footer-col" style="flex: 1.2;">
                <h4>Atelier Headquarters</h4>
                <p><strong>Address:</strong><br>181 Mercer Street, New York, NY 10012, United States</p>
                <p><strong>Phone:</strong><br>+1-888-777-5845</p>
                <p><strong>Email:</strong><br>concierge@festiveideasdining.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Festive Ideas Dining. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms</a>
                <a href="cookies.html">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Popup Banner -->
    <div class="cookie-banner" id="cookieConsentBanner">
        <h4 class="cookie-title">We Value Your Privacy</h4>
        <p class="cookie-text">We use cookies to analyze web traffic metrics, verify banquet order security, and deliver personalized festive dining recommendations. By clicking "Accept All", you agree to our policies.</p>
        <div class="cookie-btns">
            <button class="btn btn-primary" id="acceptCookiesBtn">Accept All</button>
            <button class="btn btn-secondary" id="rejectCookiesBtn">Reject</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="script.js"></script>
</body>
</html>
