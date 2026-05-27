<?php
// Simulated cart
$cart_count = 3;
$products = [
    ['id'=>1,'name'=>'Sneaker Wave X','price'=>89,'tag'=>'Nouveau','color'=>'#FF6B35'],
    ['id'=>2,'name'=>'Hoodie Neon Drop','price'=>65,'tag'=>'Top vente','color'=>'#7C3AED'],
    ['id'=>3,'name'=>'Cap Urban Vibes','price'=>34,'tag'=>'','color'=>'#059669'],
    ['id'=>4,'name'=>'Jacket Chrome','price'=>129,'tag'=>'Limité','color'=>'#DC2626'],
    ['id'=>5,'name'=>'Bag Street Core','price'=>55,'tag'=>'','color'=>'#0891B2'],
    ['id'=>6,'name'=>'Tee Acid Wash','price'=>28,'tag'=>'Nouveau','color'=>'#D97706'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DRXP — Streetwear Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600&family=DM+Mono&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #f8f7f4;
            --surface: #ffffff;
            --border: #e8e4de;
            --text: #111110;
            --muted: #888580;
            --accent1: #ff6b35;
            --accent2: #7c3aed;
            --accent3: #fbbf24;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── NAV ── */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--text);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 3rem;
            height: 64px;
        }

        .nav-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            color: #fff;
            letter-spacing: 0.05em;
        }

        .nav-logo span { color: var(--accent1); }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #aaa;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: #fff; }

        .nav-right { display: flex; align-items: center; gap: 1.2rem; }

        .cart-btn {
            position: relative;
            background: var(--accent1);
            color: #fff;
            border: none;
            padding: 0.55rem 1.2rem;
            border-radius: 6px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.05em;
            transition: background 0.2s;
        }
        .cart-btn:hover { background: #e55a25; }

        .cart-count {
            position: absolute;
            top: -8px; right: -8px;
            background: var(--accent3);
            color: var(--text);
            font-size: 0.68rem;
            font-weight: 700;
            width: 18px; height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── HERO ── */
        .hero {
            background: var(--text);
            min-height: 88vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            position: relative;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5rem 4rem;
            position: relative;
            z-index: 1;
        }

        .hero-eyebrow {
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            color: var(--accent1);
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            animation: fadeUp 0.5s ease both;
        }

        .hero h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(5rem, 9vw, 9rem);
            line-height: 0.9;
            color: #fff;
            letter-spacing: 0.02em;
            margin-bottom: 2rem;
            animation: fadeUp 0.5s 0.1s ease both;
        }

        .hero h1 .highlight {
            -webkit-text-stroke: 2px var(--accent1);
            color: transparent;
        }

        .hero-sub {
            color: #666;
            font-size: 1rem;
            line-height: 1.7;
            max-width: 380px;
            margin-bottom: 2.5rem;
            font-weight: 300;
            animation: fadeUp 0.5s 0.2s ease both;
        }

        .hero-btns {
            display: flex;
            gap: 1rem;
            animation: fadeUp 0.5s 0.3s ease both;
        }

        .btn-hero {
            padding: 1rem 2.2rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            transition: all 0.2s;
        }

        .btn-fill {
            background: var(--accent1);
            color: #fff;
            border: 2px solid var(--accent1);
        }
        .btn-fill:hover { background: #e55a25; transform: translateY(-2px); }

        .btn-ghost {
            background: transparent;
            color: #fff;
            border: 2px solid #333;
        }
        .btn-ghost:hover { border-color: #fff; transform: translateY(-2px); }

        /* HERO RIGHT */
        .hero-right {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            animation: fadeUp 0.5s 0.4s ease both;
        }

        .hero-visual {
            width: 100%;
            max-width: 420px;
            aspect-ratio: 3/4;
            border-radius: 20px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2020 50%, #1a1520 100%);
            position: relative;
            overflow: hidden;
            border: 1px solid #2a2a2a;
        }

        .hero-visual-inner {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .big-label {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 7rem;
            color: rgba(255,107,53,0.12);
            line-height: 1;
            letter-spacing: 0.05em;
            user-select: none;
        }

        .product-badge {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            right: 2rem;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .badge-name { color: #fff; font-size: 1rem; font-weight: 600; }
        .badge-price { color: var(--accent1); font-family: 'DM Mono', monospace; font-size: 1.1rem; }

        .floating-tag {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: var(--accent1);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* ── MARQUEE ── */
        .marquee-wrap {
            background: var(--accent1);
            overflow: hidden;
            padding: 0.8rem 0;
        }

        .marquee-track {
            display: flex;
            gap: 3rem;
            animation: marquee 18s linear infinite;
            white-space: nowrap;
        }

        .marquee-item {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            color: #fff;
            letter-spacing: 0.1em;
            flex-shrink: 0;
        }

        .marquee-dot { color: rgba(255,255,255,0.4); }

        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* ── PRODUCTS ── */
        .products-section { padding: 5rem 3rem; }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 3rem;
        }

        .section-eyebrow {
            font-family: 'DM Mono', monospace;
            font-size: 0.7rem;
            color: var(--accent1);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            letter-spacing: 0.02em;
            line-height: 1;
        }

        .view-all {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            padding-bottom: 2px;
            transition: color 0.2s, border-color 0.2s;
        }
        .view-all:hover { color: var(--text); border-color: var(--text); }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .product-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.1);
        }

        .product-img {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 5rem;
            letter-spacing: 0.05em;
            color: rgba(255,255,255,0.15);
            position: relative;
            overflow: hidden;
        }

        .product-tag {
            position: absolute;
            top: 1rem;
            left: 1rem;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            background: var(--text);
            color: #fff;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .product-tag.new { background: var(--accent1); }
        .product-tag.hot { background: var(--accent2); }
        .product-tag.limited { background: #dc2626; }

        .wishlist-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            transition: transform 0.2s;
        }
        .wishlist-btn:hover { transform: scale(1.15); }

        .product-info { padding: 1.2rem 1.4rem 1.4rem; }

        .product-name {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: var(--text);
        }

        .product-category {
            font-size: 0.78rem;
            color: var(--muted);
            margin-bottom: 1rem;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-family: 'DM Mono', monospace;
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--text);
        }

        .add-btn {
            background: var(--text);
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.04em;
            transition: background 0.2s, transform 0.1s;
        }
        .add-btn:hover { background: var(--accent1); transform: scale(1.03); }

        /* ── PROMO BANNER ── */
        .promo-section {
            margin: 0 3rem 5rem;
            background: var(--accent2);
            border-radius: 20px;
            padding: 4rem;
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 2rem;
            overflow: hidden;
            position: relative;
        }

        .promo-bg {
            position: absolute;
            right: -2rem;
            top: -2rem;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 12rem;
            color: rgba(255,255,255,0.06);
            line-height: 1;
            user-select: none;
            pointer-events: none;
        }

        .promo-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            color: rgba(255,255,255,0.6);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
        }

        .promo-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            color: #fff;
            line-height: 1;
            margin-bottom: 0.8rem;
        }

        .promo-sub {
            color: rgba(255,255,255,0.7);
            font-size: 0.95rem;
            font-weight: 300;
        }

        .promo-btn {
            background: #fff;
            color: var(--accent2);
            padding: 1rem 2.5rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.88rem;
            text-decoration: none;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            white-space: nowrap;
            transition: transform 0.2s;
        }
        .promo-btn:hover { transform: scale(1.04); }

        /* ── FOOTER ── */
        footer {
            background: var(--text);
            color: #666;
            padding: 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 3rem;
        }

        .footer-brand .nav-logo { display: block; margin-bottom: 0.8rem; }
        .footer-brand p { font-size: 0.85rem; line-height: 1.7; font-weight: 300; }

        .footer-col h4 {
            color: #fff;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 1.2rem;
        }

        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
        .footer-col a { color: #666; text-decoration: none; font-size: 0.85rem; transition: color 0.2s; }
        .footer-col a:hover { color: var(--accent1); }

        .footer-bottom {
            background: #0a0a0a;
            padding: 1.2rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #444;
            font-size: 0.78rem;
            font-family: 'DM Mono', monospace;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reveal { opacity: 0; transform: translateY(24px); transition: 0.6s ease; }
        .reveal.visible { opacity: 1; transform: none; }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; }
            .hero-right { display: none; }
            .products-grid { grid-template-columns: repeat(2, 1fr); }
            nav { padding: 0 1.5rem; }
            .nav-links { display: none; }
            footer { grid-template-columns: 1fr; }
            .promo-section { grid-template-columns: 1fr; padding: 2.5rem; margin: 0 1.5rem 3rem; }
            .products-section { padding: 3rem 1.5rem; }
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav>
    <div class="nav-logo">DR<span>X</span>P</div>
    <ul class="nav-links">
        <li><a href="#">Nouveautés</a></li>
        <li><a href="#">Hommes</a></li>
        <li><a href="#">Femmes</a></li>
        <li><a href="#">Accessoires</a></li>
        <li><a href="#">Soldes</a></li>
    </ul>
    <div class="nav-right">
        <button class="cart-btn">
            🛒 Panier
            <span class="cart-count"><?= $cart_count ?></span>
        </button>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-left">
        <div class="hero-eyebrow">// Nouvelle collection 2025</div>
        <h1>DROP<br><span class="highlight">SAISON</span><br>ZÉRO</h1>
        <p class="hero-sub">Des pièces qui parlent pour toi. Streetwear premium, livraison 24h, éditions limitées chaque semaine.</p>
        <div class="hero-btns">
            <a href="#products" class="btn-hero btn-fill">Shop maintenant</a>
            <a href="#" class="btn-hero btn-ghost">Voir le lookbook</a>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-visual">
            <div class="hero-visual-inner">
                <div class="big-label">DRXP</div>
            </div>
            <div class="floating-tag">Édition Limitée</div>
            <div class="product-badge">
                <div>
                    <div class="badge-name">Sneaker Wave X</div>
                    <div style="color:#666;font-size:0.78rem;">Nouveau drop</div>
                </div>
                <div class="badge-price">89€</div>
            </div>
        </div>
    </div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
    <div class="marquee-track">
        <?php for($i=0;$i<2;$i++): ?>
        <span class="marquee-item">NOUVEAUX DROPS</span>
        <span class="marquee-item marquee-dot">✦</span>
        <span class="marquee-item">LIVRAISON GRATUITE DÈS 60€</span>
        <span class="marquee-item marquee-dot">✦</span>
        <span class="marquee-item">STREETWEAR PREMIUM</span>
        <span class="marquee-item marquee-dot">✦</span>
        <span class="marquee-item">ÉDITIONS LIMITÉES</span>
        <span class="marquee-item marquee-dot">✦</span>
        <span class="marquee-item">RETOURS 30 JOURS</span>
        <span class="marquee-item marquee-dot">✦</span>
        <?php endfor; ?>
    </div>
</div>

<!-- PRODUCTS -->
<section class="products-section" id="products">
    <div class="section-header reveal">
        <div>
            <div class="section-eyebrow">// Collection actuelle</div>
            <h2 class="section-title">Nos Drops</h2>
        </div>
        <a href="#" class="view-all">Tout voir →</a>
    </div>

    <div class="products-grid">
        <?php foreach($products as $i => $p): ?>
        <div class="product-card reveal" style="animation-delay: <?= $i * 0.08 ?>s">
            <div class="product-img" style="background: linear-gradient(135deg, <?= $p['color'] ?>22, <?= $p['color'] ?>44);">
                <span><?= strtoupper(substr($p['name'],0,4)) ?></span>
                <?php if($p['tag']): ?>
                <span class="product-tag <?= $p['tag']==='Nouveau'?'new':($p['tag']==='Top vente'?'hot':'limited') ?>">
                    <?= $p['tag'] ?>
                </span>
                <?php endif; ?>
                <button class="wishlist-btn">♡</button>
            </div>
            <div class="product-info">
                <div class="product-name"><?= $p['name'] ?></div>
                <div class="product-category">Streetwear · Unisexe</div>
                <div class="product-footer">
                    <span class="product-price"><?= $p['price'] ?>€</span>
                    <button class="add-btn" onclick="this.textContent='✓ Ajouté'; this.style.background='#059669'; setTimeout(()=>{this.textContent='+ Panier';this.style.background=''},1500)">+ Panier</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PROMO BANNER -->
<div class="promo-section reveal">
    <div class="promo-bg">SALE</div>
    <div>
        <div class="promo-label">// Offre limitée</div>
        <div class="promo-title">-30% SUR<br>TOUT LE SITE</div>
        <div class="promo-sub">Code : <strong style="color:#fff;font-family:'DM Mono',monospace">DRXP30</strong> — Valable jusqu'au 31 mai</div>
    </div>
    <a href="#" class="promo-btn">J'en profite →</a>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-brand">
        <span class="nav-logo">DR<span>X</span>P</span>
        <p>Streetwear pour ceux qui refusent de passer inaperçus. Drops exclusifs chaque semaine.</p>
    </div>
    <div class="footer-col">
        <h4>Boutique</h4>
        <ul>
            <li><a href="#">Nouveautés</a></li>
            <li><a href="#">Hommes</a></li>
            <li><a href="#">Femmes</a></li>
            <li><a href="#">Accessoires</a></li>
            <li><a href="#">Soldes</a></li>
        </ul>
    </div>
    <div class="footer-col">
        <h4>Aide</h4>
        <ul>
            <li><a href="#">Livraison</a></li>
            <li><a href="#">Retours</a></li>
            <li><a href="#">Tailles</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">FAQ</a></li>
        </ul>
    </div>
</footer>
<div class="footer-bottom">
    <span>© <?= date('Y') ?> DRXP Store — Tous droits réservés</span>
    <span>Paiement sécurisé · Visa · Mastercard · PayPal</span>
</div>

<script>
    const reveals = document.querySelectorAll('.reveal');
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('visible'); obs.unobserve(e.target); }});
    }, { threshold: 0.08 });
    reveals.forEach(r => obs.observe(r));
</script>
</body>
</html>