<?php
/**
 * Demo content imported by install.php (optional checkbox).
 * Product names here are SAMPLES — edit or delete them from the admin panel
 * and add your real reviews.
 */
return [
    'categories' => [
        ['Electronics', 'electronics', 'Phones, earbuds, smartwatches, laptops and gadgets — tested and compared.', '📱', '#4f46e5', 1],
        ['Home & Kitchen', 'home-kitchen', 'Air fryers, mixers, purifiers and everything that makes home life easier.', '🍳', '#ea580c', 2],
        ['Beauty & Personal Care', 'beauty-personal-care', 'Skincare, haircare and grooming products reviewed for real results.', '💄', '#db2777', 3],
        ['Fashion & Footwear', 'fashion-footwear', 'Shoes, bags, watches and clothing — quality, fit and value checked.', '👟', '#0891b2', 4],
        ['Health & Fitness', 'health-fitness', 'Fitness gear, trackers and wellness products for an active life.', '💪', '#16a34a', 5],
        ['Baby & Kids', 'baby-kids', 'Safe, practical picks for parents — from strollers to learning toys.', '🧸', '#ca8a04', 6],
    ],

    'posts' => [
        [
            'type' => 'review', 'cat' => 'electronics', 'featured' => 1, 'days_ago' => 2,
            'title' => 'NovaBeat X2 Review: The Best Budget Earbuds Under ₹2,000?',
            'slug' => 'novabeat-x2-wireless-earbuds-review',
            'excerpt' => 'Punchy bass, 40-hour battery and a low-latency gaming mode — we spent two weeks with the NovaBeat X2 to see if it really beats pricier rivals.',
            'product_name' => 'NovaBeat X2 Wireless Earbuds (Sample)', 'rating' => 4.4, 'price' => '₹1,799',
            'affiliate_url' => 'https://www.amazon.in/', 'affiliate_label' => 'Check Price on Amazon',
            'verdict' => 'Great sound and battery life for the price. Call quality is average, but for music and casual gaming it is an easy recommendation.',
            'offers' => "Flipkart | https://www.flipkart.com/ | ₹1,749\nCroma | https://www.croma.com/ | ₹1,899",
            'how_tested' => 'Used as a daily driver for two weeks: commuting on the metro, three gym sessions, about 20 phone calls indoors and outdoors, and BGMI gaming sessions on an Android phone. Battery was measured at 60% volume.',
            'faqs' => "Q: Are the NovaBeat X2 waterproof?\nA: They are IPX5 rated, so sweat and light rain are fine, but don't swim or shower with them.\n\nQ: Do they work with iPhone?\nA: Yes. They connect over standard Bluetooth 5.3 to any iPhone or Android phone.\n\nQ: Is there an app?\nA: No, there is no companion app, so you can't change the EQ.",
            'pros' => "Strong, punchy bass\n40 hours total battery with case\nLow-latency mode works well for gaming\nComfortable for long sessions\nIPX5 sweat resistance",
            'cons' => "Call quality is only average outdoors\nNo app for EQ customisation\nCase feels a bit plasticky",
            'specs' => "Driver: 10 mm dynamic\nBluetooth: 5.3\nBattery (buds): 8 hours\nBattery (with case): 40 hours\nCharging: USB-C, fast charge 10 min = 2 hours\nWater resistance: IPX5\nWeight: 4.2 g per bud\nWarranty: 1 year",
            'content' => <<<HTML
<p>Budget earbuds have improved a lot, and the NovaBeat X2 is a good example. It promises premium features — low latency, long battery life and big bass — at a price that undercuts most well-known brands. We used it daily for two weeks: commuting, workouts, calls and mobile gaming.</p>
<h2>Design and comfort</h2>
<p>The X2 uses a stem-less design with a matte finish that doesn't attract fingerprints. Each bud weighs just over 4 grams, and with the medium ear tips they stayed put during runs. Three sizes of tips come in the box.</p>
<p>The charging case is compact enough for a jeans pocket. It uses USB-C, but there is no wireless charging at this price.</p>
<h2>Sound quality</h2>
<p>Out of the box the sound is tuned for bass lovers. Bollywood and EDM tracks sound energetic and full. Vocals are clear, though the highs can get slightly harsh at maximum volume. Without an EQ app you can't tweak the sound, so if you prefer a neutral tuning, this may not be for you.</p>
<div class="tip"><strong>Tip:</strong> Try the large ear tips if the bass feels weak — a better seal makes a big difference.</div>
<h2>Battery life</h2>
<p>We consistently got around 7.5 hours from the buds at 60% volume, close to the claimed 8 hours. With the case you get roughly five full charges. A 10-minute top-up gave us about 2 hours of playback.</p>
<h2>Calls and gaming</h2>
<p>Indoors, callers heard us clearly. On a busy road, background noise came through and our voice sounded thin. The gaming mode noticeably reduces audio delay — in BGMI footsteps felt in sync with the screen.</p>
<h2>Should you buy it?</h2>
<p>If you want strong bass, long battery life and decent gaming performance under ₹2,000, the NovaBeat X2 is one of the best value picks right now. If calls are your priority, spend a little more on a model with better microphones.</p>
HTML,
        ],
        [
            'type' => 'review', 'cat' => 'home-kitchen', 'featured' => 1, 'days_ago' => 5,
            'title' => 'CrispPro 4.5L Air Fryer Review: Healthy Frying Made Easy',
            'slug' => 'crisppro-air-fryer-review',
            'excerpt' => 'We cooked fries, paneer tikka, samosas and even a cake in the CrispPro 4.5L. Here is how it performed — and who should buy it.',
            'product_name' => 'CrispPro 4.5L Digital Air Fryer (Sample)', 'rating' => 4.6, 'price' => '₹4,499',
            'affiliate_url' => 'https://www.amazon.in/', 'affiliate_label' => 'Check Today\'s Price',
            'verdict' => 'Fast, even cooking with very little oil. The 4.5L basket suits a family of 3–4. Our top air fryer pick for most Indian kitchens.',
            'pros' => "Cooks evenly with crisp results\n8 handy presets including Indian snacks\nNon-stick basket is dishwasher safe\nQuiet compared to rivals\nTouch panel is easy to use",
            'cons' => "Takes up a fair amount of counter space\nBasket can feel small for 5+ people",
            'specs' => "Capacity: 4.5 litres\nPower: 1500 W\nTemperature range: 80–200 °C\nTimer: up to 60 minutes\nPresets: 8\nWarranty: 2 years",
            'content' => <<<HTML
<p>Air fryers promise the taste of deep-fried food with up to 90% less oil. We tested the CrispPro 4.5L for three weeks with everyday Indian snacks to see if it lives up to that promise.</p>
<h2>Build and controls</h2>
<p>The CrispPro has a sturdy body with a digital touch panel. Presets for fries, chicken, fish, paneer, cake and reheating cover most needs. The basket slides out smoothly and locks firmly.</p>
<h2>Cooking performance</h2>
<p>Frozen fries were golden and crunchy in 15 minutes at 200 °C with just one teaspoon of oil. Paneer tikka came out evenly charred, and leftover samosas regained their crispness in four minutes — far better than a microwave.</p>
<h2>Cleaning</h2>
<p>The non-stick basket and tray wipe clean easily and are dishwasher safe. After three weeks of use the coating still looks new.</p>
<h2>Verdict</h2>
<p>For a family of three or four, the CrispPro 4.5L is the air fryer we would buy. It is quick, consistent and easy to clean. Larger families should look at a 6L+ model.</p>
HTML,
        ],
        [
            'type' => 'review', 'cat' => 'beauty-personal-care', 'featured' => 1, 'days_ago' => 8,
            'title' => 'GlowShield SPF 50 Sunscreen Review: No White Cast, Really?',
            'slug' => 'glowshield-spf-50-sunscreen-review',
            'excerpt' => 'A lightweight gel sunscreen that claims zero white cast and all-day protection. We tested it through an Indian summer.',
            'product_name' => 'GlowShield SPF 50 PA++++ Gel Sunscreen (Sample)', 'rating' => 4.2, 'price' => '₹549',
            'affiliate_url' => 'https://www.amazon.in/', 'affiliate_label' => 'Buy on Amazon',
            'verdict' => 'Lightweight, absorbs fast and leaves no white cast. Needs reapplying on very sweaty days, but it is a great daily sunscreen.',
            'pros' => "Absolutely no white cast\nLight gel texture, non-greasy\nWorks well under makeup\nFragrance-free",
            'cons' => "Slight shine on very oily skin\nNot fully sweat-proof",
            'specs' => "SPF: 50\nPA rating: PA++++\nTexture: Gel\nSize: 50 g\nSkin type: All, best for normal to oily",
            'content' => <<<HTML
<p>Sunscreen is the most important step in any skincare routine, but many leave a white cast or feel heavy. GlowShield claims to fix both problems.</p>
<h2>Texture and finish</h2>
<p>The gel spreads easily and absorbs within a minute. On medium and deeper skin tones we saw no white cast at all.</p>
<h2>Wear test</h2>
<p>In 35 °C heat it held up well for an office day. During outdoor activity with heavy sweating, we needed to reapply after about two hours.</p>
<div class="warning">Always reapply sunscreen every 2–3 hours when outdoors, whatever the SPF on the label.</div>
<h2>Who should buy it?</h2>
<p>Anyone who wants a comfortable, invisible daily sunscreen. If you have very dry skin, layer a moisturiser underneath.</p>
HTML,
        ],
        [
            'type' => 'review', 'cat' => 'health-fitness', 'featured' => 1, 'days_ago' => 12,
            'title' => 'PulseFit 3 Smartwatch Review: Big Features, Small Price',
            'slug' => 'pulsefit-3-smartwatch-review',
            'excerpt' => 'AMOLED screen, Bluetooth calling and 100+ sports modes for under ₹3,000. Is the PulseFit 3 accurate enough to trust?',
            'product_name' => 'PulseFit 3 AMOLED Smartwatch (Sample)', 'rating' => 3.9, 'price' => '₹2,799',
            'affiliate_url' => 'https://www.flipkart.com/', 'affiliate_label' => 'Check Price on Flipkart',
            'verdict' => 'Bright screen and handy calling make it great value. Fitness tracking is fine for casual use, but not for serious athletes.',
            'pros' => "Bright, sharp AMOLED display\nClear Bluetooth calling\nWeek-long battery life\nLots of watch faces",
            'cons' => "Heart-rate readings lag during intense workouts\nNo built-in GPS\nCompanion app feels basic",
            'specs' => "Display: 1.43\" AMOLED\nBattery: up to 7 days\nCalling: Bluetooth\nWater resistance: IP68\nSports modes: 100+\nGPS: Connected (via phone)",
            'content' => <<<HTML
<p>Budget smartwatches now come with features that cost ₹15,000 a few years ago. The PulseFit 3 is packed with them — but are they any good?</p>
<h2>Display and design</h2>
<p>The 1.43-inch AMOLED screen is the highlight: bright enough outdoors, with deep blacks and smooth animations.</p>
<h2>Fitness tracking</h2>
<p>Step counts were within 5% of a premium tracker. Heart-rate readings were accurate at rest, but lagged during HIIT sessions. Without built-in GPS, you need your phone for outdoor run maps.</p>
<h2>Battery and calling</h2>
<p>We got six to seven days with moderate use. Calls through the watch were clear on both ends in a quiet room.</p>
<h2>Verdict</h2>
<p>A stylish, feature-rich watch for everyday notifications and casual fitness. Serious runners should save up for a model with built-in GPS.</p>
HTML,
        ],
        [
            'type' => 'article', 'cat' => 'electronics', 'featured' => 0, 'days_ago' => 3,
            'title' => 'How to Choose Wireless Earbuds: A Complete Buying Guide',
            'slug' => 'how-to-choose-wireless-earbuds',
            'excerpt' => 'Bass, battery, ANC, codecs, latency — we explain what actually matters before you spend your money.',
            'content' => <<<HTML
<p>With hundreds of models on sale, choosing earbuds can feel overwhelming. This guide breaks down the features that really matter, so you can pick the right pair for your budget.</p>
<h2>1. Set your budget first</h2>
<p>Under ₹2,000 you get good battery and bass. Between ₹2,000–₹5,000 you start getting active noise cancellation (ANC) and better microphones. Above ₹5,000, expect premium sound, multipoint connection and app support.</p>
<h2>2. Sound signature</h2>
<p>Bass-heavy tuning suits Bollywood, hip-hop and EDM. If you listen to podcasts or classical music, look for a "balanced" or "neutral" sound. An EQ app lets you adjust either way.</p>
<h2>3. Battery life</h2>
<p>Look at both the bud battery (aim for 6+ hours) and the total with the case (30+ hours is great). Fast charging is very handy for commuters.</p>
<h2>4. Noise cancellation</h2>
<p>ANC reduces constant background noise like traffic and AC hum. Budget ANC is improving fast but is still weaker than premium options.</p>
<h2>5. Calls and microphones</h2>
<p>If you take many calls, check reviews for call quality in noisy places — this is where cheap earbuds struggle most.</p>
<h2>6. Gaming and latency</h2>
<p>Gamers should look for a dedicated low-latency mode (under 80 ms). It keeps sound in sync with what you see.</p>
<h2>Quick checklist</h2>
<ul>
  <li>Budget decided</li>
  <li>Sound style matches your music</li>
  <li>6+ hours battery per charge</li>
  <li>ANC if you commute</li>
  <li>Good mics if you take calls</li>
  <li>At least IPX4 for workouts</li>
</ul>
<p>Ready to buy? Read our <a href="/novabeat-x2-wireless-earbuds-review/">NovaBeat X2 review</a> for a strong budget option.</p>
HTML,
        ],
        [
            'type' => 'article', 'cat' => 'home-kitchen', 'featured' => 0, 'days_ago' => 6,
            'title' => 'Air Fryer vs OTG: Which One Should You Buy?',
            'slug' => 'air-fryer-vs-otg',
            'excerpt' => 'Both promise healthy cooking, but they work very differently. Here is a simple comparison to help you decide.',
            'content' => <<<HTML
<p>Air fryers and OTGs (oven-toaster-grills) are two of the most popular kitchen appliances in India. They overlap, but each has clear strengths.</p>
<h2>How they work</h2>
<p>An air fryer circulates very hot air at high speed in a small chamber, giving a crisp "fried" finish. An OTG uses heating rods top and bottom, more like a traditional oven.</p>
<h2>Side-by-side comparison</h2>
<table>
  <thead><tr><th>Feature</th><th>Air fryer</th><th>OTG</th></tr></thead>
  <tbody>
    <tr><td>Best for</td><td>Snacks, fries, reheating</td><td>Baking, grilling, large batches</td></tr>
    <tr><td>Speed</td><td>Faster</td><td>Slower (needs preheating)</td></tr>
    <tr><td>Capacity</td><td>2–7 litres</td><td>10–60 litres</td></tr>
    <tr><td>Price range</td><td>₹3,000–₹12,000</td><td>₹3,500–₹15,000</td></tr>
    <tr><td>Cleaning</td><td>Easy</td><td>More effort</td></tr>
  </tbody>
</table>
<h2>Which should you choose?</h2>
<p>Pick an <strong>air fryer</strong> if you want quick, crispy snacks with less oil. Pick an <strong>OTG</strong> if you love baking cakes, bread or pizza, or cook for a big family.</p>
<div class="tip"><strong>Tip:</strong> Many families end up owning both — start with the one that matches what you cook most often.</div>
HTML,
        ],
        [
            'type' => 'article', 'cat' => 'beauty-personal-care', 'featured' => 0, 'days_ago' => 10,
            'title' => 'Sunscreen Guide: SPF, PA Ratings and Choosing for Your Skin Type',
            'slug' => 'sunscreen-buying-guide',
            'excerpt' => 'What do SPF 50 and PA++++ actually mean? A simple guide to picking the right sunscreen for Indian weather.',
            'content' => <<<HTML
<p>Sunscreen labels are full of numbers and symbols. Here is what they mean and how to choose the right one.</p>
<h2>What SPF means</h2>
<p>SPF measures protection against UVB rays, which cause sunburn. For daily use in India, SPF 30–50 is recommended.</p>
<h2>What the PA rating means</h2>
<p>PA measures protection against UVA rays, which cause tanning and ageing. More plus signs mean more protection — PA+++ or PA++++ is ideal.</p>
<h2>Choose by skin type</h2>
<ul>
  <li><strong>Oily skin:</strong> gel or matte fluid textures</li>
  <li><strong>Dry skin:</strong> cream sunscreens with hydrating ingredients</li>
  <li><strong>Sensitive skin:</strong> fragrance-free, mineral (zinc oxide) formulas</li>
</ul>
<h2>How much to apply</h2>
<p>Use about two finger-lengths for your face and neck, and reapply every 2–3 hours outdoors.</p>
HTML,
        ],

        // ---------- Pages ----------
        [
            'type' => 'page', 'title' => 'About Us', 'slug' => 'about',
            'excerpt' => 'Who we are and how we review products.',
            'content' => <<<HTML
<p><strong>MyCustomerGuide</strong> helps shoppers make confident buying decisions. We publish honest product reviews, comparisons and buying guides across electronics, home, beauty, fashion and fitness.</p>
<h2>Our review process</h2>
<ol>
  <li><strong>Research:</strong> we study specifications, prices, and hundreds of real buyer reviews.</li>
  <li><strong>Compare:</strong> we compare each product against its closest alternatives at the same price.</li>
  <li><strong>Score:</strong> we rate products out of 5 on performance, build quality, features and value.</li>
  <li><strong>Update:</strong> we revisit reviews when prices or newer models change our recommendation.</li>
</ol>
<h2>Our promise</h2>
<p>Brands cannot pay for a review or a rating. When we link to a store we may earn a small commission, which helps keep this site free — it never changes our verdict. Read our <a href="/affiliate-disclosure/">affiliate disclosure</a>.</p>
<h2>Get in touch</h2>
<p>Have a product you'd like us to review, or feedback on a review? <a href="/contact/">Contact us</a>.</p>
HTML,
        ],
        [
            'type' => 'page', 'title' => 'Contact', 'slug' => 'contact',
            'excerpt' => 'Questions, feedback or review requests — we would love to hear from you.',
            'content' => '<p>Have a question about a review, a product suggestion, or a business enquiry? Fill in the form below and we will reply within 1–2 working days.</p>',
        ],
        [
            'type' => 'page', 'title' => 'Affiliate Disclosure', 'slug' => 'affiliate-disclosure',
            'excerpt' => 'How MyCustomerGuide makes money.',
            'content' => <<<HTML
<p>MyCustomerGuide is reader-supported. Some links on this website are affiliate links. If you click one and make a purchase, we may earn a commission at no extra cost to you.</p>
<p>We participate in affiliate programmes including Amazon Associates and other retailer programmes. As an Amazon Associate we earn from qualifying purchases.</p>
<h2>Our editorial independence</h2>
<p>Commissions never influence our ratings or recommendations. We recommend products we believe are worth your money, and we clearly point out their downsides.</p>
HTML,
        ],
        [
            'type' => 'page', 'title' => 'Privacy Policy', 'slug' => 'privacy-policy',
            'excerpt' => 'How we collect and use information.',
            'content' => <<<HTML
<p><em>Template — please review and adapt this policy to your business before relying on it.</em></p>
<h2>Information we collect</h2>
<p>When you leave a comment, send a message or subscribe to our newsletter, we store the details you enter (such as your name and email) and your IP address to prevent spam.</p>
<h2>Cookies and analytics</h2>
<p>We may use analytics tools such as Google Analytics to understand how visitors use our site. Affiliate partners may set cookies to track purchases made through our links.</p>
<h2>How we use information</h2>
<p>We use your information to respond to messages, publish your comments, send newsletters you asked for, and improve the website. We do not sell your personal data.</p>
<h2>Your choices</h2>
<p>You can unsubscribe from emails at any time or ask us to delete your data by contacting us through the <a href="/contact/">contact page</a>.</p>
HTML,
        ],
        [
            'type' => 'page', 'title' => 'Terms of Use', 'slug' => 'terms',
            'excerpt' => 'Terms for using this website.',
            'content' => <<<HTML
<p><em>Template — please review and adapt these terms to your business before relying on them.</em></p>
<h2>Information only</h2>
<p>Content on this website is for general information. Prices and availability change often — always check the retailer's site before buying.</p>
<h2>User content</h2>
<p>By posting a comment or review you confirm it is your own honest opinion. We may edit or remove content that is spam, abusive or misleading.</p>
<h2>External links</h2>
<p>We link to third-party stores. We are not responsible for their products, prices, delivery or policies.</p>
HTML,
        ],
    ],

    'comments' => [
        ['novabeat-x2-wireless-earbuds-review', 'Rahul S.', 5, 'Bought these after reading this review. Bass is amazing for the price and battery easily lasts my whole week of commuting.'],
        ['novabeat-x2-wireless-earbuds-review', 'Priya M.', 4, 'Good earbuds, but I agree the calls are not great outside. For music they are perfect.'],
        ['crisppro-air-fryer-review', 'Anjali K.', 5, 'Made aloo tikki and fries in this — my family loves it. Very easy to clean too.'],
    ],
];
