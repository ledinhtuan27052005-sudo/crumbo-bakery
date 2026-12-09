@extends('layouts.client')

@section('title', 'CRUMBO — Artisan Bread & Pastries Made With Pure Love')

@section('content')
<!-- =====================================================================
     HERO CRUMBO 3D STAGE — BAKE THE COOKIES (KHÔNG KHUNG BO GÓC + ĐỔ BÓNG ẢNH 3D SÂU)
     ===================================================================== -->
<section id="crumboHeroCard"
         class="crumbo-hero-card hero-theme-2"
         onmousemove="handleHeroParallax(event)"
         onmouseenter="pauseHeroAuto()"
         onmouseleave="resumeHeroAuto()">

    <!-- Tiêu đề lớn BAKE [CRUNCHY] THE COOKI[TASTY]S đúng chuẩn ảnh mẫu -->
    <h1 class="crumbo-hero-title">
        BAKE <span class="sticker-crunchy">CRUNCHY</span> THE <span class="text-nowrap">COOKIES</span> <span class="sticker-tasty">TASTY</span>
    </h1>

    <div class="row align-items-center g-4 position-relative" style="z-index: 5;">
        <!-- Cột Trái: Tên Bánh Cỡ Lớn Font Độc Đáo + Nguyên Liệu Đan Xen Vào Chữ + Nút Đặt Hàng -->
        <div class="col-lg-4">
            <!-- Khối Tên Bánh Cỡ Lớn có 2 nguyên liệu 3D đan xen tinh tế vào chữ -->
            <div class="hero-title-interleaved-wrap">
                <img id="titleInlineFruit1"
                     src="{{ asset('images/cakes/FRUITS/strawberry_slices_arc.png') }}?v=hd"
                     class="title-inline-fruit fruit-pos-between"
                     alt="Inline Cake Ingredient 1">
                <img id="titleInlineFruit2"
                     src="{{ asset('images/cakes/FRUITS/twin_raspberries.png') }}?v=hd"
                     class="title-inline-fruit fruit-pos-corner"
                     alt="Inline Cake Ingredient 2">
                <h2 class="hero-cake-display-name mb-0" id="heroMainCakeTitle">
                    STRAWBERRY<br>WAFFLE TART
                </h2>
            </div>

            <p class="text-muted small mb-3" id="heroDescText" style="line-height: 1.68; max-width: 400px;">
                Giỏ bánh quế bơ nướng giòn rụm ôm trọn viên kem Mascarpone vani, phủ dâu tây tươi cắt lát, phúc bồn tử và sốt dâu rừng.
            </p>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ url('/menu/fresh-strawberry-waffle-tartlet') }}" id="heroOrderNowBtn" class="btn-crumbo-caramel shadow-sm">
                    ORDER NOW <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ url('/my-orders') }}" class="btn-crumbo-outline bg-white shadow-sm">
                    TRA CỨU ĐƠN
                </a>
            </div>
        </div>

        <!-- Cột Giữa Mở Rộng (col-lg-5): Sân khấu Bánh 3D CỠ ĐẠI + Nguyên Liệu Điểm Xuyết Vừa Đủ Tinh Tế -->
        <div class="col-lg-5 text-center">
            <div class="hero-3d-stage" onclick="nextHeroCake()">
                <!-- Hào quang mềm & Đổ bóng chân đế 3D dưới đáy bánh -->
                <div class="hero-3d-glow"></div>
                <div class="hero-3d-pedestal"></div>

                <!-- HOẠT CẢNH NGUYÊN LIỆU BÁNH 1 (Berry Glaze Cheesecake — 4 nguyên liệu chọn lọc tinh tế) -->
                <div class="cake-ingredient-group" data-scene-group="0">
                    <img src="{{ asset('images/cakes/FRUITS/berry_tower.png') }}?v=hd" class="hero-fruit-actor" style="width:116px;height:180px;top:6%;left:-64px;z-index:8;--sp:1.4;filter:drop-shadow(0 24px 26px rgba(38,20,12,0.38));animation:fruitFloat1 4.4s ease-in-out infinite;" alt="Berry Tower">
                    <img src="{{ asset('images/cakes/FRUITS/strawberry_half.png') }}?v=hd" class="hero-fruit-actor" style="width:90px;height:90px;top:-12px;right:-42px;z-index:7;--sp:-1.15;filter:drop-shadow(0 18px 20px rgba(220,38,38,0.32));animation:fruitFloat3 4.2s ease-in-out infinite;" alt="Fresh Strawberry Half">
                    <img src="{{ asset('images/cakes/FRUITS/four_raspberries.png') }}?v=hd" class="hero-fruit-actor" style="width:104px;height:114px;bottom:10px;left:-44px;z-index:8;--sp:-1.2;filter:drop-shadow(0 22px 24px rgba(190,18,60,0.34));animation:fruitFloat2 4.1s ease-in-out infinite;" alt="Four Raspberries">
                    <img src="{{ asset('images/cakes/FRUITS/twin_raspberries.png') }}?v=hd" class="hero-fruit-actor" style="width:82px;height:70px;top:46%;right:-58px;z-index:7;--sp:1.05;filter:drop-shadow(0 16px 18px rgba(190,18,60,0.3));animation:fruitFloat4 3.9s ease-in-out infinite;" alt="Twin Raspberries">
                </div>

                <!-- HOẠT CẢNH NGUYÊN LIỆU BÁNH 2 (Royal Chocolate Crown — Dòng Sô-cô-la Tan Chảy & Nguyên Liệu Sống Động Chọn Lọc) -->
                <div class="cake-ingredient-group" data-scene-group="1">
                    <img src="{{ asset('images/cakes/FRUITS/chocolate_drip_rich.png') }}?v=hd" class="hero-fruit-actor" style="width:236px;height:112px;top:-28px;right:-96px;transform:rotate(10deg);z-index:8;--sp:1.45;filter:drop-shadow(0 24px 28px rgba(38,20,12,0.42));animation:fruitFloat2 4.3s ease-in-out infinite;" alt="Rich Melted Chocolate Drip">
                    <img src="{{ asset('images/cakes/FRUITS/floating_choco_chunks.png') }}?v=hd" class="hero-fruit-actor" style="width:176px;height:146px;top:24%;right:-92px;z-index:8;--sp:-1.4;filter:drop-shadow(0 26px 28px rgba(0,0,0,0.44));animation:fruitFloat1 3.9s ease-in-out infinite;" alt="Belgian Chocolate Chunks">
                    <img src="{{ asset('images/cakes/FRUITS/ganache_swirl.png') }}?v=hd" class="hero-fruit-actor" style="width:154px;height:194px;bottom:-8px;left:-78px;z-index:8;--sp:1.35;filter:drop-shadow(0 24px 26px rgba(0,0,0,0.4));animation:fruitFloat2 4.4s ease-in-out infinite;" alt="Ganache Swirl">
                    <img src="{{ asset('images/cakes/FRUITS/choco_drop.png') }}?v=hd" class="hero-fruit-actor" style="width:112px;height:162px;top:2%;left:-74px;z-index:8;--sp:1.25;filter:drop-shadow(0 20px 24px rgba(0,0,0,0.38));animation:fruitFloat3 3.6s ease-in-out infinite;" alt="Falling Chocolate Drop">
                </div>

                <!-- HOẠT CẢNH NGUYÊN LIỆU BÁNH 3 (Strawberry Waffle Tart — Mặc định — 4 nguyên liệu chọn lọc tinh tế) -->
                <div class="cake-ingredient-group active-group" data-scene-group="2">
                    <img src="{{ asset('images/cakes/FRUITS/strawberry_cascade_1.png') }}?v=hd" class="hero-fruit-actor" style="width:132px;height:180px;top:-12px;right:-62px;z-index:8;--sp:-1.35;filter:drop-shadow(0 24px 26px rgba(220,38,38,0.36));animation:fruitFloat4 4.5s ease-in-out infinite;" alt="Falling Strawberries">
                    <img src="{{ asset('images/cakes/FRUITS/strawberry_slices_arc.png') }}?v=hd" class="hero-fruit-actor" style="width:128px;height:156px;top:12%;left:-66px;z-index:8;--sp:1.3;filter:drop-shadow(0 22px 24px rgba(220,38,38,0.34));animation:fruitFloat2 4.3s ease-in-out infinite;" alt="Strawberry Slices Arc">
                    <img src="{{ asset('images/cakes/FRUITS/strawberry_half.png') }}?v=hd" class="hero-fruit-actor" style="width:82px;height:82px;bottom:14px;left:-34px;z-index:7;--sp:1.05;filter:drop-shadow(0 18px 20px rgba(220,38,38,0.32));animation:fruitFloat1 4.0s ease-in-out infinite;" alt="Half Strawberry">
                    <img src="{{ asset('images/cakes/FRUITS/twin_raspberries.png') }}?v=hd" class="hero-fruit-actor" style="width:78px;height:66px;top:50%;right:-54px;z-index:7;--sp:0.95;filter:drop-shadow(0 16px 18px rgba(190,18,60,0.3));animation:fruitFloat3 3.9s ease-in-out infinite;" alt="Fresh Raspberries">
                </div>

                <!-- HOẠT CẢNH NGUYÊN LIỆU BÁNH 4 (Blueberry Ganache Stack — 4 nguyên liệu chọn lọc tinh tế) -->
                <div class="cake-ingredient-group" data-scene-group="3">
                    <img src="{{ asset('images/cakes/FRUITS/blueberry_cluster.png') }}?v=hd" class="hero-fruit-actor" style="width:138px;height:120px;top:8%;left:-64px;z-index:8;--sp:1.35;filter:drop-shadow(0 24px 26px rgba(30,41,59,0.38));animation:fruitFloat1 4.3s ease-in-out infinite;" alt="Blueberry Cluster">
                    <img src="{{ asset('images/cakes/FRUITS/floating_choco_chunks.png') }}?v=hd" class="hero-fruit-actor" style="width:126px;height:104px;bottom:12px;left:-42px;z-index:8;--sp:1.15;filter:drop-shadow(0 20px 22px rgba(0,0,0,0.36));animation:fruitFloat3 4.4s ease-in-out infinite;" alt="Dark Chocolate Ganache">
                    <img src="{{ asset('images/cakes/FRUITS/blueberry_cluster.png') }}?v=hd" class="hero-fruit-actor" style="width:92px;height:80px;top:-6px;right:-46px;transform:rotate(25deg);z-index:7;--sp:-1.1;filter:drop-shadow(0 18px 20px rgba(30,41,59,0.32));animation:fruitFloat2 4.1s ease-in-out infinite;" alt="Blueberry Top Right">
                    <img src="{{ asset('images/cakes/FRUITS/choco_drop.png') }}?v=hd" class="hero-fruit-actor" style="width:74px;height:106px;top:46%;right:-56px;z-index:7;--sp:-1.0;filter:drop-shadow(0 16px 18px rgba(0,0,0,0.32));animation:fruitFloat4 3.9s ease-in-out infinite;" alt="Ganache Drop">
                </div>

                <!-- HOẠT CẢNH NGUYÊN LIỆU BÁNH 5 (Espresso Choco Macaron — 4 nguyên liệu chọn lọc tinh tế) -->
                <div class="cake-ingredient-group" data-scene-group="4">
                    <img src="{{ asset('images/cakes/FRUITS/floating_choco_chunks.png') }}?v=hd" class="hero-fruit-actor" style="width:140px;height:118px;top:4%;right:-62px;z-index:8;--sp:1.35;filter:drop-shadow(0 24px 26px rgba(38,20,12,0.38));animation:fruitFloat1 4.2s ease-in-out infinite;" alt="Dark Choco Chunks">
                    <img src="{{ asset('images/cakes/FRUITS/ganache_swirl.png') }}?v=hd" class="hero-fruit-actor" style="width:120px;height:150px;bottom:8px;left:-52px;z-index:8;--sp:-1.2;filter:drop-shadow(0 20px 22px rgba(38,20,12,0.34));animation:fruitFloat2 4.4s ease-in-out infinite;" alt="Espresso Ganache">
                    <img src="{{ asset('images/cakes/FRUITS/cocoa_powder.png') }}?v=hd" class="hero-fruit-actor" style="width:98px;height:86px;top:12%;left:-58px;z-index:7;--sp:1.05;filter:drop-shadow(0 18px 20px rgba(38,20,12,0.3));animation:fruitFloat3 3.9s ease-in-out infinite;" alt="Cocoa Powder Splash">
                    <img src="{{ asset('images/cakes/FRUITS/choco_drop.png') }}?v=hd" class="hero-fruit-actor" style="width:78px;height:112px;bottom:52px;right:-54px;z-index:7;--sp:-1.0;filter:drop-shadow(0 16px 18px rgba(38,20,12,0.28));animation:fruitFloat4 4.1s ease-in-out infinite;" alt="Chocolate Drop">
                </div>

                <!-- Ảnh Bánh 3D Trung Tâm CỠ ĐẠI Tách Nền + Đổ Bóng Sâu -->
                <img id="hero3dCakeImg"
                     src="{{ asset('images/cakes/IMG_REMOVE/5e9e9daea6842b7f959d15a37d13a5b6-removebg-preview.png') }}?v=hd"
                     class="hero-3d-cake-img"
                     alt="Strawberry Waffle Tart 3D">
            </div>

            <!-- Dải điều khiển Hero: Mũi tên Trái/Phải + 5 Dots -->
            <div class="d-flex justify-content-center align-items-center gap-2 mt-3 flex-wrap position-relative" style="z-index: 30;">
                <button type="button" onclick="prevHeroCake()" class="btn btn-sm bg-white border rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;color:var(--crumbo-espresso);position:relative;z-index:31;" title="Bánh trước" aria-label="Bánh trước">
                    <i class="bi bi-chevron-left fw-bold"></i>
                </button>
                <div class="hero-dots-nav" id="heroDotsNav" role="tablist" aria-label="Chọn bánh trưng bày" style="position:relative;z-index:31;">
                    <button type="button" onclick="setHeroCake(0)" class="hero-dot" title="Berry Glaze Cheesecake" aria-label="Bánh 1: Berry Glaze Cheesecake"></button>
                    <button type="button" onclick="setHeroCake(1)" class="hero-dot" title="Royal Chocolate Crown" aria-label="Bánh 2: Royal Chocolate Crown"></button>
                    <button type="button" onclick="setHeroCake(2)" class="hero-dot active" title="Strawberry Waffle Tart" aria-label="Bánh 3: Strawberry Waffle Tart"></button>
                    <button type="button" onclick="setHeroCake(3)" class="hero-dot" title="Blueberry Ganache Stack" aria-label="Bánh 4: Blueberry Ganache Stack"></button>
                    <button type="button" onclick="setHeroCake(4)" class="hero-dot" title="Espresso Choco Macaron" aria-label="Bánh 5: Espresso Choco Macaron"></button>
                </div>
                <button type="button" onclick="nextHeroCake()" class="btn btn-sm bg-white border rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;color:var(--crumbo-espresso);position:relative;z-index:31;" title="Bánh tiếp theo" aria-label="Bánh tiếp theo">
                    <i class="bi bi-chevron-right fw-bold"></i>
                </button>
            </div>
        </div>

        <!-- Cột Phải (col-lg-3): Giá Bánh Để Như TAG THẺ BOUTIQUE (.crumbo-price-callout) -->
        <div class="col-lg-3 text-lg-center text-center">
            <div class="hero-hangtag-wrap">
                <!-- Móc kim loại / dây treo uốn cong móc xuyên qua lỗ khuyên Tag Thẻ -->
                <svg class="hero-hangtag-hook-svg" viewBox="0 0 110 75" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="8" cy="26" r="5.5" fill="#ffe347" stroke="#26140c" stroke-width="2.5"/>
                    <path d="M 10 26 C 34 -8, 86 -6, 94 42" stroke="#26140c" stroke-width="4.2" stroke-linecap="round" fill="none"/>
                    <path d="M 10 26 C 34 -8, 86 -6, 94 42" stroke="#fbbf24" stroke-width="2.2" stroke-dasharray="4 3" stroke-linecap="round" fill="none"/>
                </svg>

                <div class="crumbo-price-callout">
                    <div class="hangtag-grommet-hole"></div>
                    <div class="fw-extrabold text-uppercase" style="font-size:0.6rem;letter-spacing:0.1em;color:#78350f;" id="heroTagSerial">
                        CRUMBO • TAG #03
                    </div>
                    <div class="hangtag-stitch-divider"></div>
                    <div class="price-big" id="heroPriceText">49.000đ</div>
                    <div class="callout-cake-name" id="heroSubTitle">Strawberry Waffle Tart</div>
                    <div class="small fw-semibold" id="heroSubDesc" style="font-size:0.68rem;color:#9a3412;">Fresh Berry &amp; Mascarpone Bowl</div>
                    <div class="hangtag-barcode"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ẢNH NỀN BÁNH MÌ BAGUETTE TÁCH PHÔNG CỐ ĐỊNH BÊN TRÁI DƯỚI PHẦN BANNER (HIỂN THỊ 2/3 ẢNH DỌC, LẤP 1/3) -->
<div class="crumbo-left-baguette-bg" id="crumboLeftBaguetteBg" aria-hidden="true">
    <img src="{{ asset('images/cakes/IMG_REMOVE/baguette_kraft_bag.png') }}?v=hd"
         alt="CRUMBO Artisan French Baguette Background">
</div>

<!-- KHỐI CONTENT BÊN DƯỚI BANNER (CÁCH PHẦN ẢNH BÁNH MÌ BÊN TRÁI ĐÚNG 10PX) -->
<div class="crumbo-below-banner-content">

<script>
const heroCakes = [
    {
        img: "{{ asset('images/cakes/IMG_REMOVE/berry_glaze_cheesecake.png') }}?v=hd",
        url: "{{ url('/menu/raspberry-coulis-ny-cheesecake') }}",
        pos: "left",
        price: "65.000đ",
        title: "Berry Glaze Cheesecake",
        giantTitle: "BERRY GLAZE<br>CHEESECAKE",
        sub: "Raspberry Coulis & Blackberry Slice",
        badge: "CHEESECAKE NƯỚNG PHÁP • SỐT PHÚC BỒN TỬ ĐỎ",
        desc: "Cốt bánh phô mai New York nướng mịn mượt trên đế bánh quy bơ nghiền, phủ lớp sốt phúc bồn tử đỏ bóng gương chảy tràn, mâm xôi đen và lá bạc hà tươi.",
        pill1Img: "{{ asset('images/cakes/FRUITS/berry_tower.png') }}?v=hd",
        pill1Txt: "Phúc Bồn Tử & Mâm Xôi Đen",
        pill2Img: "{{ asset('images/cakes/FRUITS/four_raspberries.png') }}?v=hd",
        pill2Txt: "Sốt Coulis Quả Mọng & Phô Mai"
    },
    {
        img: "{{ asset('images/cakes/IMG_REMOVE/c46f3bd4ebc9fa86f9dd16e3210cfbb6-removebg-preview.png') }}?v=hd",
        url: "{{ url('/menu/crumbo-royal-chocolate-crown-cake') }}",
        pos: "center",
        price: "439.000đ",
        title: "Royal Chocolate Crown",
        giantTitle: "ROYAL DARK<br>CHOCO CROWN",
        sub: "Belgian Dark Glaze Whole Cake",
        badge: "72% CACAO BỈ • SỐT GANACHE HẠT PHỈ",
        desc: "Vương miện sô-cô-la đen bóng gương kết hợp kem tươi whipping Pháp và cốt Mousse cacao 72% tan chảy đậm đà.",
        pill1Img: "{{ asset('images/cakes/FRUITS/floating_choco_chunks.png') }}?v=hd",
        pill1Txt: "Sô-cô-la Đen Bỉ 72%",
        pill2Img: "{{ asset('images/cakes/FRUITS/ganache_swirl.png') }}?v=hd",
        pill2Txt: "Sốt Ganache Hạt Phỉ"
    },
    {
        img: "{{ asset('images/cakes/IMG_REMOVE/5e9e9daea6842b7f959d15a37d13a5b6-removebg-preview.png') }}?v=hd",
        url: "{{ url('/menu/fresh-strawberry-waffle-tartlet') }}",
        pos: "right",
        price: "49.000đ",
        title: "Strawberry Waffle Tart",
        giantTitle: "STRAWBERRY<br>WAFFLE TART",
        sub: "Fresh Berry & Mascarpone Bowl",
        badge: "GIỎ BÁNH QUẾ DÂU TƯƠI • KEM VANI MÁT LẠNH",
        desc: "Giỏ bánh quế bơ nướng giòn rụm ôm trọn viên kem Mascarpone vani, phủ dâu tây tươi cắt lát, phúc bồn tử và sốt dâu rừng.",
        pill1Img: "{{ asset('images/cakes/FRUITS/strawberry_slices_arc.png') }}?v=hd",
        pill1Txt: "Dâu Tây Đà Lạt Cắt Lát",
        pill2Img: "{{ asset('images/cakes/FRUITS/twin_raspberries.png') }}?v=hd",
        pill2Txt: "Sốt Dâu Rừng & Phúc Bồn Tử"
    },
    {
        img: "{{ asset('images/cakes/IMG_REMOVE/75b08dd4424e393d5edaf620fca44425-removebg-preview.png') }}?v=hd",
        url: "{{ url('/menu/blueberry-ganache-croissant-cake') }}",
        pos: "center",
        price: "68.000đ",
        title: "Blueberry Ganache Stack",
        giantTitle: "BLUEBERRY<br>GANACHE",
        sub: "French Butter Croissant Stack",
        badge: "BÁNH NGÀN LỚP BƠ PHÁP • CHÙM VIỆT QUẤT TƯƠI",
        desc: "Bánh ngàn lớp bơ Pháp nướng vàng giòn kẹp kem phô mai, rưới sốt sô-cô-la đen chảy tràn và phủ chùm việt quất tươi mọng.",
        pill1Img: "{{ asset('images/cakes/FRUITS/blueberry_cluster.png') }}?v=hd",
        pill1Txt: "Chùm Việt Quất Hữu Cơ",
        pill2Img: "{{ asset('images/cakes/FRUITS/floating_choco_chunks.png') }}?v=hd",
        pill2Txt: "Sốt Ganache Sô-cô-la"
    },
    {
        img: "{{ asset('images/cakes/IMG_REMOVE/espresso_choco_macaron.png') }}?v=hd",
        url: "{{ url('/menu/espresso-coffee-bean-dark-ganache-macaron') }}",
        pos: "left",
        price: "52.000đ",
        title: "Espresso Choco Macaron",
        giantTitle: "ESPRESSO<br>CHOCO MACARON",
        sub: "Dark Ganache & Roasted Coffee Bean",
        badge: "MACARON CACAO PHÁP • NHÂN GANACHE CÀ PHÊ ESPRESSO",
        desc: "Vỏ bánh Macaron hạnh nhân cacao nướng giòn xốp kẹp sốt sô-cô-la đen Ganache đậm đặc, điểm kem vani Pháp, sô-cô-la cuộn và hạt cà phê Arabica rang mộc.",
        pill1Img: "{{ asset('images/cakes/FRUITS/floating_choco_chunks.png') }}?v=hd",
        pill1Txt: "Ganache Sô-cô-la Đen 72%",
        pill2Img: "{{ asset('images/cakes/FRUITS/ganache_swirl.png') }}?v=hd",
        pill2Txt: "Cà Phê Espresso & Kem Vani"
    }
];
let currentHeroIdx = 2;
let heroAutoTimer = null;
let heroManualPaused = false;
let targetPx = 0, targetPy = 0, curPx = 0, curPy = 0, parallaxRaf = null;

// Preload toàn bộ ảnh bánh & nguyên liệu để chuyển cảnh tức thì 0ms độ trễ
heroCakes.forEach(c => {
    const pre = new Image(); pre.src = c.img;
    const p1 = new Image(); p1.src = c.pill1Img;
    const p2 = new Image(); p2.src = c.pill2Img;
});

function setHeroCake(idx) {
    currentHeroIdx = idx;
    const item = heroCakes[idx];
    const orderNowBtn = document.getElementById('heroOrderNowBtn');
    if (orderNowBtn && item.url) {
        orderNowBtn.href = item.url;
    }
    const heroCard = document.getElementById('crumboHeroCard');
    if (heroCard) {
        heroCard.classList.remove('hero-theme-0', 'hero-theme-1', 'hero-theme-2', 'hero-theme-3', 'hero-theme-4', 'hero-theme-5');
        heroCard.classList.add('hero-theme-' + idx);
    }

    // Chỉ bật đúng nhóm nguyên liệu của chiếc bánh đang chọn
    document.querySelectorAll('.cake-ingredient-group').forEach(grp => {
        const gIdx = parseInt(grp.getAttribute('data-scene-group'), 10);
        grp.classList.toggle('active-group', gIdx === idx);
    });

    // Đồng bộ trạng thái sáng nổi trên dải 6 thẻ Hoạt Cảnh Nguyên Liệu bên dưới
    document.querySelectorAll('#heroStoryboardCards .ingredient-scene-card').forEach(card => {
        const cIdx = parseInt(card.getAttribute('data-storyboard-idx'), 10);
        card.classList.toggle('active-scene-card', cIdx === idx);
    });

    const imgEl = document.getElementById('hero3dCakeImg');
    const descEl = document.getElementById('heroDescText');
    const mainTitleEl = document.getElementById('heroMainCakeTitle');
    if (!imgEl) return;

    // Hiệu ứng chuyển đổi nhẹ nhàng, êm ái
    imgEl.style.opacity = '0.45';
    imgEl.style.transform = 'scale(0.96) rotate(-2deg)';
    if (descEl) { descEl.style.opacity = '0.5'; }
    if (mainTitleEl) {
        mainTitleEl.style.opacity = '0.35';
        mainTitleEl.style.transform = 'translateY(8px) scale(0.97)';
    }

    setTimeout(() => {
        imgEl.src = item.img;
        const priceEl = document.getElementById('heroPriceText');
        const subTitleEl = document.getElementById('heroSubTitle');
        const subDescEl = document.getElementById('heroSubDesc');
        const topBadge = document.getElementById('heroTopBadge');
        const tagSerialEl = document.getElementById('heroTagSerial');

        if (priceEl) priceEl.innerText = item.price;
        if (subTitleEl) subTitleEl.innerText = item.title;
        if (subDescEl) subDescEl.innerText = item.sub;
        if (topBadge) topBadge.innerText = item.badge;
        if (tagSerialEl) tagSerialEl.innerText = 'CRUMBO • TAG #0' + (idx + 1);
        if (mainTitleEl) {
            mainTitleEl.innerHTML = item.giantTitle;
            mainTitleEl.style.opacity = '1';
            mainTitleEl.style.transform = 'translateY(0) scale(1)';
        }
        const inlineF1 = document.getElementById('titleInlineFruit1');
        const inlineF2 = document.getElementById('titleInlineFruit2');
        if (inlineF1 && item.pill1Img) inlineF1.src = item.pill1Img;
        if (inlineF2 && item.pill2Img) inlineF2.src = item.pill2Img;
        if (descEl) {
            descEl.innerText = item.desc;
            descEl.style.opacity = '1';
        }

        const pImg1 = document.getElementById('pillImg1');
        const pTxt1 = document.getElementById('pillTxt1');
        const pImg2 = document.getElementById('pillImg2');
        const pTxt2 = document.getElementById('pillTxt2');
        if (pImg1 && item.pill1Img) pImg1.src = item.pill1Img;
        if (pTxt1 && item.pill1Txt) pTxt1.innerText = item.pill1Txt;
        if (pImg2 && item.pill2Img) pImg2.src = item.pill2Img;
        if (pTxt2 && item.pill2Txt) pTxt2.innerText = item.pill2Txt;

        requestAnimationFrame(() => {
            imgEl.style.opacity = '1';
            imgEl.style.transform = '';
        });
    }, 150);

    const dots = document.querySelectorAll('#heroDotsNav .hero-dot');
    dots.forEach((d, dIdx) => {
        d.classList.toggle('active', dIdx === idx);
    });
}
function nextHeroCake() { setHeroCake((currentHeroIdx + 1) % heroCakes.length); }
function prevHeroCake() { setHeroCake((currentHeroIdx - 1 + heroCakes.length) % heroCakes.length); }
function pauseHeroAuto() { if (heroAutoTimer) { clearInterval(heroAutoTimer); heroAutoTimer = null; } }
function resumeHeroAuto() {
    if (heroManualPaused) return;
    pauseHeroAuto();
    heroAutoTimer = setInterval(nextHeroCake, 5200);
}
function toggleHeroAutoPlay() {
    heroManualPaused = !heroManualPaused;
    const icon = document.getElementById('heroPausePlayIcon');
    const txt = document.getElementById('heroPausePlayText');
    if (heroManualPaused) {
        pauseHeroAuto();
        if (icon) icon.className = 'bi bi-play-fill';
        if (txt) txt.innerText = 'Tiếp tục';
    } else {
        if (icon) icon.className = 'bi bi-pause-fill';
        if (txt) txt.innerText = 'Tạm dừng';
        resumeHeroAuto();
    }
}
function updateParallaxFrame() {
    curPx += (targetPx - curPx) * 0.14;
    curPy += (targetPy - curPy) * 0.14;
    const card = document.getElementById('crumboHeroCard');
    if (card) {
        card.style.setProperty('--px', curPx.toFixed(2) + 'px');
        card.style.setProperty('--py', curPy.toFixed(2) + 'px');
    }
    if (Math.abs(targetPx - curPx) > 0.08 || Math.abs(targetPy - curPy) > 0.08) {
        parallaxRaf = requestAnimationFrame(updateParallaxFrame);
    } else {
        parallaxRaf = null;
    }
}
function handleHeroParallax(e) {
    const card = e.currentTarget;
    const rect = card.getBoundingClientRect();
    const rx = (e.clientX - rect.left) / rect.width - 0.5;
    const ry = (e.clientY - rect.top) / rect.height - 0.5;
    targetPx = rx * 22;
    targetPy = ry * 22;
    if (!parallaxRaf) {
        parallaxRaf = requestAnimationFrame(updateParallaxFrame);
    }
}
function syncLeftBaguetteBg() {
    const bg = document.getElementById('crumboLeftBaguetteBg');
    const hero = document.getElementById('crumboHeroCard');
    if (!bg || !hero) return;
    const heroRect = hero.getBoundingClientRect();
    const topPos = Math.max(88, heroRect.bottom + 8);
    bg.style.top = topPos + 'px';
}
window.addEventListener('scroll', syncLeftBaguetteBg, { passive: true });
window.addEventListener('resize', syncLeftBaguetteBg, { passive: true });
document.addEventListener('DOMContentLoaded', () => {
    resumeHeroAuto();
    syncLeftBaguetteBg();
});
</script>

<!-- =====================================================================
     PHẦN 1: DANH MỤC SẢN PHẨM — BỐ CỤC ATELIER COUTURE MOSAIC 8 KHỐI ĐA HÌNH HỌC BẤT ĐỐI XỨNG
     (Trụ Vòm Cung 2 Tầng + Capsule Panorama + Khối Lá Bo Chéo + Cánh Hoa 3D & Hoa Quả Bay)
     ===================================================================== -->
<section class="mb-5">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4 px-2">
        <div>
            <h2 class="crumbo-display fs-2 mb-0">KHÁM PHÁ 8 DÒNG BÁNH NGHỆ THUẬT CRUMBO</h2>
        </div>
        <a href="{{ url('/menu') }}" class="btn-crumbo-dark mt-2 mt-md-0">
            Mở toàn bộ thực đơn ({{ $foods->count() }} món) <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>

    @php
        $coutureMeta = [
            1 => [
                'pos' => 'couture-pos-1',
                'img' => 'images/cakes/IMG_REMOVE/0c8367b272c977aa14fee33ef6012410-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/strawberry_half.png',
                'fruit2' => 'images/cakes/FRUITS/four_raspberries.png',
                'kicker' => 'SIGNATURE ENTREMET • 01',
                'subtitle' => 'Cốt bánh kem Mascarpone vân sóng thủ công phủ quả mọng tươi & sô-cô-la Bỉ 72% cho tiệc sinh nhật.',
                'badge_bg' => '#be123c',
                'badge_color' => '#ffffff',
            ],
            2 => [
                'pos' => 'couture-pos-2',
                'img' => 'images/cakes/IMG_REMOVE/b93991b59c2f8a45768d6376a96ea4cf-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/oreo_twin.png',
                'fruit2' => 'images/cakes/FRUITS/cookies_cream_scoop.png',
                'kicker' => 'ARTISAN SLICE CAKE • 02',
                'subtitle' => 'Những lát bánh cắt miếng Cheesecake nướng chảy, Oreo Cream & Mousse Pháp béo mịn chuẩn vị.',
                'badge_bg' => '#26140c',
                'badge_color' => '#ffe347',
            ],
            3 => [
                'pos' => 'couture-pos-3',
                'img' => 'images/cakes/IMG_REMOVE/5e9e9daea6842b7f959d15a37d13a5b6-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/strawberry_slices_arc.png',
                'fruit2' => 'images/cakes/FRUITS/twin_raspberries.png',
                'kicker' => 'WAFFLE & TART • 03',
                'subtitle' => 'Giỏ bánh quế bơ giòn rụm ôm viên kem vani mát lạnh & dâu tây tươi.',
                'badge_bg' => '#c2410c',
                'badge_color' => '#ffffff',
            ],
            4 => [
                'pos' => 'couture-pos-4',
                'img' => 'images/cakes/IMG_REMOVE/ef75e27885a211509f78103b0b477837-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/twin_raspberries.png',
                'fruit2' => null,
                'kicker' => 'PLATED DESSERT • 04',
                'subtitle' => 'Tráng miệng Fine-Dining bày đĩa sứ cùng sốt quả mọng và kem lạnh.',
                'badge_bg' => '#9d174d',
                'badge_color' => '#ffffff',
            ],
            5 => [
                'pos' => 'couture-pos-5',
                'img' => 'images/cakes/IMG_REMOVE/75b08dd4424e393d5edaf620fca44425-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/blueberry_cluster.png',
                'fruit2' => 'images/cakes/FRUITS/choco_drop.png',
                'kicker' => 'MILLE-FEUILLE & PARFAIT • 05',
                'subtitle' => 'Bánh ngàn lớp bơ Pháp rưới sốt sô-cô-la Ganache & chùm việt quất.',
                'badge_bg' => '#5b21b6',
                'badge_color' => '#ffffff',
                'dark' => false,
            ],
            6 => [
                'pos' => 'couture-pos-6',
                'img' => 'images/cakes/IMG_REMOVE/59d0b3fc9d8ad51e14ec5d013d29c5a9-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/floating_choco_chunks.png',
                'fruit2' => null,
                'kicker' => 'FRENCH VIENNOISERIE • 06',
                'subtitle' => 'Sừng bò Croissant 27 lớp bơ Pháp nướng vàng giòn phủ hạt dẻ cười.',
                'badge_bg' => '#92400e',
                'badge_color' => '#ffffff',
            ],
            7 => [
                'pos' => 'couture-pos-7',
                'img' => 'images/cakes/IMG_REMOVE/64223c38551c1706a55bb10e4d446564-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/cocoa_powder.png',
                'fruit2' => null,
                'kicker' => 'SUPREME ROLL • 07',
                'subtitle' => 'Bánh cuộn tròn New York Roll nhân kem Pistachio & sô-cô-la tan chảy.',
                'badge_bg' => '#065f46',
                'badge_color' => '#ffffff',
            ],
            8 => [
                'pos' => 'couture-pos-8',
                'img' => 'images/cakes/IMG_REMOVE/f99cb36003266ad11be63592f941001e-removebg-preview.png',
                'fruit1' => 'images/cakes/FRUITS/blueberry_cluster.png',
                'fruit2' => null,
                'kicker' => 'PARISIAN MACARON • 08',
                'subtitle' => 'Vỏ hạnh nhân Pháp giòn xốp kẹp kem bơ vani hoa bưởi & việt quất tươi.',
                'badge_bg' => '#0369a1',
                'badge_color' => '#ffffff',
            ],
        ];
    @endphp

    <div class="patisserie-couture-grid">
        @php
            $extraHorizontalPositions = ['couture-pos-7', 'couture-pos-8', 'couture-pos-6', 'couture-pos-5', 'couture-pos-4'];
            $extraBadgeStyles = [
                ['badge_bg' => '#065f46', 'badge_color' => '#ffffff', 'fruit1' => 'images/cakes/FRUITS/cocoa_powder.png'],
                ['badge_bg' => '#0369a1', 'badge_color' => '#ffffff', 'fruit1' => 'images/cakes/FRUITS/blueberry_cluster.png'],
                ['badge_bg' => '#92400e', 'badge_color' => '#ffffff', 'fruit1' => 'images/cakes/FRUITS/floating_choco_chunks.png'],
                ['badge_bg' => '#5b21b6', 'badge_color' => '#ffffff', 'fruit1' => 'images/cakes/FRUITS/blueberry_cluster.png'],
                ['badge_bg' => '#9d174d', 'badge_color' => '#ffffff', 'fruit1' => 'images/cakes/FRUITS/twin_raspberries.png'],
            ];
        @endphp
        @foreach($categories as $idx => $cat)
            @php
                $cIdx = $idx + 1;
                $cNumLabel = str_pad((string) $cIdx, 2, '0', STR_PAD_LEFT);

                // Luôn lấy class bố cục theo vị trí hiển thị ($cIdx) để các khối mới (#09+) đồng bộ hàng ngang 4 cột
                $posClass = $cIdx <= 8
                    ? ('couture-pos-' . $cIdx)
                    : $extraHorizontalPositions[($cIdx - 9) % count($extraHorizontalPositions)];

                if (isset($coutureMeta[$cat->id])) {
                    $meta = $coutureMeta[$cat->id];
                } else {
                    $extraStyle = $extraBadgeStyles[max(0, $cIdx - 9) % count($extraBadgeStyles)];
                    $matchedFood = $foods->firstWhere('category_id', $cat->id)
                        ?? $foods->firstWhere('slug', $cat->slug)
                        ?? $foods->first(fn($f) => mb_strtolower(trim($f->name)) === mb_strtolower(trim($cat->name)));
                    $fallbackMeta = $coutureMeta[(($cIdx - 1) % 8) + 1];
                    $meta = [
                        'img'         => $matchedFood ? $matchedFood->image : $fallbackMeta['img'],
                        'fruit1'      => $extraStyle['fruit1'],
                        'fruit2'      => null,
                        'badge_bg'    => $extraStyle['badge_bg'],
                        'badge_color' => $extraStyle['badge_color'],
                        'dark'        => false,
                    ];
                }

                $isDark = !empty($meta['dark']);
                $isPngImg = str_ends_with(strtolower((string) $meta['img']), '.png');
            @endphp

            @if($cIdx === 1)
                <!-- KHỐI #01: TRỤ VÒM CUNG HOÀNG GIA 2 TẦNG (CHIẾM 4 CỘT DỌC × 2 HÀNG BÊN TRÁI) -->
                <a href="{{ url('/menu?category=' . $cat->slug) }}" class="couture-cat-card {{ $posClass }}">
                    <span class="couture-num-watermark" style="top:18px;right:24px;">{{ $cNumLabel }}</span>
                    <div>
                        <span class="badge rounded-pill px-3 py-1 mb-2" style="background:{{ $meta['badge_bg'] }};color:{{ $meta['badge_color'] }};font-weight:800;font-size:0.7rem;">
                            {{ $cat->foods_count }} MẪU BÁNH
                        </span>
                        <h3 class="crumbo-display fs-3 mb-1">{{ $cat->name }}</h3>
                    </div>

                    <div class="position-relative my-2 d-flex align-items-center justify-content-center" style="width:100%;min-height:230px;">
                        <div class="couture-cake-halo" style="width:230px;height:230px;"></div>
                        @if(!empty($meta['fruit1']))
                            <img src="{{ asset($meta['fruit1']) }}?v=hd" class="couture-mini-fruit" style="width:58px;height:58px;top:4px;left:14px;" alt="Fruit Accent">
                        @endif
                        @if(!empty($meta['fruit2']))
                            <img src="{{ asset($meta['fruit2']) }}?v=hd" class="couture-mini-fruit" style="width:62px;height:66px;bottom:6px;right:12px;" alt="Berry Accent">
                        @endif
                        <img src="{{ asset($meta['img']) }}?v=hd" class="couture-cake-img" style="width:225px;height:210px;{{ $isPngImg ? '' : 'object-fit:cover;border-radius:24px;' }}" alt="{{ $cat->name }}">
                    </div>

                    <span class="couture-explore-pill">
                        Khám phá <i class="bi bi-arrow-up-right"></i>
                    </span>
                </a>
            @elseif($cIdx === 3)
                <!-- KHỐI #03: LÁ BO CHÉO NGHỆ THUẬT (3 CỘT HÀNG 1 BÊN PHẢI) -->
                <a href="{{ url('/menu?category=' . $cat->slug) }}" class="couture-cat-card {{ $posClass }}">
                    <span class="couture-num-watermark" style="bottom:10px;right:16px;font-size:4.2rem;">{{ $cNumLabel }}</span>
                    <div>
                        <span class="badge rounded-pill px-2 py-1 mb-2" style="background:{{ $meta['badge_bg'] }};color:{{ $meta['badge_color'] }};font-weight:800;font-size:0.66rem;">
                            {{ $cat->foods_count }} MÓN
                        </span>
                        <h4 class="crumbo-display fs-5 mb-2">{{ $cat->name }}</h4>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-auto position-relative">
                        <span class="couture-explore-pill">
                            Xem ngay <i class="bi bi-arrow-right"></i>
                        </span>
                        <div class="position-relative">
                            @if(!empty($meta['fruit1']))
                                <img src="{{ asset($meta['fruit1']) }}?v=hd" class="couture-mini-fruit" style="width:52px;height:64px;top:-22px;left:-20px;" alt="Fruit">
                            @endif
                            <img src="{{ asset($meta['img']) }}?v=hd" class="couture-cake-img" style="width:128px;height:122px;margin-bottom:-8px;margin-right:-6px;{{ $isPngImg ? '' : 'object-fit:cover;border-radius:20px;' }}" alt="{{ $cat->name }}">
                        </div>
                    </div>
                </a>
            @else
                <!-- CÁC KHỐI NGANG ĐA HÌNH HỌC (#02, #04, #05, #06, #07, #08, #09+...) -->
                <a href="{{ url('/menu?category=' . $cat->slug) }}" class="couture-cat-card {{ $posClass }}">
                    <span class="couture-num-watermark" style="top:10px;right:18px;font-size:4.4rem;{{ $isDark ? 'color:#fff;opacity:0.1;' : '' }}">{{ $cNumLabel }}</span>
                    <div class="pe-2 position-relative" style="z-index:3;max-width:60%;">
                        <span class="badge rounded-pill px-2 py-1 mb-2" style="background:{{ $meta['badge_bg'] }};color:{{ $meta['badge_color'] }};font-weight:800;font-size:0.66rem;">
                            {{ $cat->foods_count }} MÓN
                        </span>
                        <h4 class="crumbo-display {{ $cIdx === 2 ? 'fs-4' : 'fs-5' }} mb-3 {{ $isDark ? 'text-white' : '' }}" style="line-height:1.22;">
                            {{ $cat->name }}
                        </h4>
                        <span class="couture-explore-pill">
                            Khám phá <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>

                    <div class="position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="width:40%;">
                        <div class="couture-cake-halo" style="width:155px;height:155px;"></div>
                        @if(!empty($meta['fruit1']))
                            <img src="{{ asset($meta['fruit1']) }}?v=hd" class="couture-mini-fruit" style="width:48px;height:48px;top:-12px;left:-6px;" alt="Fruit Accent">
                        @endif
                        @if(!empty($meta['fruit2']))
                            <img src="{{ asset($meta['fruit2']) }}?v=hd" class="couture-mini-fruit" style="width:42px;height:42px;bottom:-8px;right:0;" alt="Fruit Accent 2">
                        @endif
                        <img src="{{ asset($meta['img']) }}?v=hd"
                             class="couture-cake-img"
                             style="width:{{ $cIdx === 2 ? '172px' : '142px' }};height:{{ $cIdx === 2 ? '156px' : '136px' }};{{ $isPngImg ? '' : 'object-fit:cover;border-radius:20px;' }}"
                             alt="{{ $cat->name }}">
                    </div>
                </a>
            @endif
        @endforeach
    </div>
</section>

<!-- =====================================================================
     PHẦN 2: TOP BÁNH ĐƯỢC ĐẶT NHIỀU NHẤT TUẦN QUA — VÒNG QUAY NỬA HÌNH TRÒN ĐỒNG BỘ TOP 5 THỰC TẾ
     ===================================================================== -->
@php
    $wheelFoods = ($topSellingFoods ?? collect())->take(5)->values();
    $firstWheelFood = $wheelFoods->first();
    $wheelCount = $wheelFoods->count();
    $wheelPalettes = [
        ['accent' => '#be123c', 'aura_core' => 'rgba(251, 113, 133, 0.42)', 'aura_mid' => 'rgba(255, 228, 234, 0.28)'],
        ['accent' => '#b45309', 'aura_core' => 'rgba(245, 158, 11, 0.40)', 'aura_mid' => 'rgba(254, 243, 199, 0.28)'],
        ['accent' => '#6d28d9', 'aura_core' => 'rgba(167, 139, 250, 0.38)', 'aura_mid' => 'rgba(237, 233, 254, 0.26)'],
        ['accent' => '#c2410c', 'aura_core' => 'rgba(251, 146, 60, 0.42)', 'aura_mid' => 'rgba(255, 237, 213, 0.28)'],
        ['accent' => '#0f766e', 'aura_core' => 'rgba(45, 212, 191, 0.36)', 'aura_mid' => 'rgba(204, 251, 241, 0.26)'],
    ];
    $wheelJsonData = $wheelFoods->map(function($f, $idx) use ($wheelPalettes) {
        $pal = $wheelPalettes[$idx % count($wheelPalettes)];
        $sold = (int) ($f->total_sold ?? 0);
        $rating = number_format((float) ($f->avg_rating ?? 5.0), 1);
        return [
            'id' => $f->id,
            'rank' => '#0' . ($idx + 1),
            'name' => $f->name,
            'slug' => $f->slug,
            'url' => url('/menu/' . $f->slug),
            'category' => $f->category->name ?? 'Artisan Patisserie',
            'desc' => $f->description,
            'image' => asset($f->image) . '?v=hd',
            'price_fmt' => number_format($f->effectivePrice(), 0, ',', '.') . 'đ',
            'old_price_fmt' => $f->sale_price ? number_format($f->price, 0, ',', '.') . 'đ' : '',
            'prep_time' => ($f->preparation_time ?? 20) . ' phút chuẩn bị',
            'orders_week' => $sold . ' lượt đã bán',
            'rating' => $rating,
            'accent' => $pal['accent'],
            'aura_core' => $pal['aura_core'],
            'aura_mid' => $pal['aura_mid'],
        ];
    });
@endphp

<section class="bestseller-wheel-showcase"
         id="bestsellerWheelSection"
         style="--wheel-aura-core: rgba(251, 113, 133, 0.42); --wheel-aura-mid: rgba(255, 228, 234, 0.28);"
         onmouseenter="pauseBestsellerWheel()"
         onmouseleave="resumeBestsellerWheel()">
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-2">
        <div>
            <h2 class="crumbo-display fs-2 mb-0">TOP BÁNH ĐƯỢC ĐẶT NHIỀU NHẤT TUẦN QUA</h2>
        </div>
        <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
            @if($wheelCount > 1)
                <button type="button" onclick="stepBestsellerWheel(-1)" class="wheel-spin-btn" title="Xoay bánh trước">
                    <i class="bi bi-chevron-up"></i>
                </button>
                <button type="button" onclick="stepBestsellerWheel(1)" class="wheel-spin-btn" title="Xoay bánh tiếp theo">
                    <i class="bi bi-chevron-down"></i>
                </button>
            @endif
            <a href="{{ url('/menu') }}" class="btn-crumbo-outline bg-white ms-1">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    @if($firstWheelFood)
    <div class="row g-4 align-items-center">
        <!-- NỬA TRÁI (6/12): VÒNG QUAY NỬA HÌNH TRÒN GỌN GÀNG KHÔNG ĐÈ CHỮ -->
        <div class="col-lg-6">
            <div class="bestseller-semicircle-stage" id="bestsellerSemicircleStage">
                <div class="semicircle-orbit-track"></div>

                <div class="bestseller-orbit-wheel" id="bestsellerOrbitWheel">
                    @foreach($wheelFoods as $wIdx => $wFood)
                        @php
                            if ($wheelCount === 1) {
                                $spokeAngle = 0;
                                $spokeState = 'active-spoke';
                            } elseif ($wheelCount === 2) {
                                $spokeAngle = $wIdx === 0 ? 0 : 66;
                                $spokeState = $wIdx === 0 ? 'active-spoke' : 'neighbor-spoke';
                            } elseif ($wheelCount === 3) {
                                $spokeAngle = $wIdx === 0 ? 0 : ($wIdx === 1 ? 66 : -66);
                                $spokeState = $wIdx === 0 ? 'active-spoke' : 'neighbor-spoke';
                            } else {
                                $spokeAngle = $wIdx * (360 / $wheelCount);
                                $spokeState = $wIdx === 0 ? 'active-spoke' : (($wIdx === 1 || $wIdx === $wheelCount - 1) ? 'neighbor-spoke' : 'back-spoke');
                            }
                            $isWheelPng = str_ends_with(strtolower((string) $wFood->image), '.png');
                        @endphp
                        <div class="wheel-cake-spoke {{ $spokeState }}"
                             data-wheel-idx="{{ $wIdx }}"
                             style="--spoke-deg: {{ $spokeAngle }}deg;"
                             onclick="spinBestsellerWheelTo({{ $wIdx }})">
                            <div class="wheel-cake-upright">
                                <div class="wheel-cake-plate" title="{{ $wFood->name }}">
                                    <span class="wheel-rank-mini-pill">#0{{ $wIdx + 1 }}</span>
                                    <img src="{{ asset($wFood->image) }}?v=hd"
                                         class="{{ $isWheelPng ? '' : 'is-photo-cake' }}"
                                         alt="{{ $wFood->name }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- NỬA PHẢI (6/12): NỘI DUNG BÁNH HÀI HÒA KHÔNG KHUNG + TAG GIÁ MÓC BÊN TRONG -->
        <div class="col-lg-6">
            <div class="bestseller-info-panel" id="bestsellerInfoPanel">
                <!-- Dòng thông tin Top & Danh mục -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge rounded-pill px-3 py-2" style="background:var(--crumbo-espresso);color:var(--crumbo-yellow);font-weight:900;font-size:0.76rem;" id="wheelInfoRank">
                        <i class="bi bi-crown-fill me-1"></i> TOP #01
                    </span>
                    <span class="badge rounded-pill px-3 py-2" style="background:rgba(255,255,255,0.85);color:#be123c;font-weight:800;font-size:0.75rem;border:1px solid rgba(190,18,60,0.18);" id="wheelInfoCategory">
                        {{ $firstWheelFood->category->name ?? 'Artisan Patisserie' }}
                    </span>
                    <span class="small fw-bold ms-sm-auto" style="color:#b45309;" id="wheelInfoStats">
                        <i class="bi bi-star-fill text-warning"></i> {{ number_format((float) ($firstWheelFood->avg_rating ?? 5.0), 1) }} • {{ (int) ($firstWheelFood->total_sold ?? 0) }} lượt đã bán
                    </span>
                </div>

                <!-- Tên bánh chữ lớn trải rộng hài hòa -->
                <h3 class="hero-cake-display-name mb-3" id="wheelInfoTitle" style="font-size:clamp(2.05rem, 3.1vw, 2.9rem);--hero-title-accent:#be123c;">
                    {{ $firstWheelFood->name }}
                </h3>

                <!-- Mô tả hương vị + chỉ số chuẩn bị gọn gàng -->
                <p class="mb-3" id="wheelInfoDesc" style="line-height:1.72;font-size:1.02rem;color:#4a3328;max-width:540px;">
                    {{ $firstWheelFood->description }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                    <span class="wheel-meta-chip">
                        <i class="bi bi-clock-history text-warning"></i>
                        <span id="wheelInfoPrep">{{ ($firstWheelFood->preparation_time ?? 20) }} phút chuẩn bị</span>
                    </span>
                    <span class="wheel-meta-chip">
                        <i class="bi bi-snow2 text-info"></i> Bảo quản lạnh 0°C – 4°C
                    </span>
                    <span class="wheel-meta-chip">
                        <i class="bi bi-award-fill text-danger"></i> 100% Bơ Pháp &amp; Kem Tươi
                    </span>
                </div>

                <!-- Cụm Tag Giá Quần Áo + Chọn Nhanh Tối Đa 5 Bánh + Nút Đặt Mua Cân Đối -->
                <div class="bestseller-action-hangtag-row">
                    <!-- TAG GIÁ NHƯ TAG QUẦN ÁO ĐẶT Ở KHUNG NỘI DUNG -->
                    <div class="clothing-hangtag-anchor" id="wheelClothingHangTag">
                        <svg class="hangtag-hook-svg" viewBox="0 0 110 75" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="8" cy="24" r="5.5" fill="#ffe347" stroke="#26140c" stroke-width="2.5"/>
                            <path d="M 10 24 C 34 -8, 86 -6, 94 42" stroke="#26140c" stroke-width="4.2" stroke-linecap="round" fill="none"/>
                            <path d="M 10 24 C 34 -8, 86 -6, 94 42" stroke="#fbbf24" stroke-width="2.2" stroke-dasharray="4 3" stroke-linecap="round" fill="none"/>
                        </svg>

                        <div class="clothing-price-tag-body">
                            <div class="hangtag-grommet-hole"></div>
                            <div class="fw-extrabold text-uppercase" style="font-size:0.6rem;letter-spacing:0.1em;color:#78350f;" id="wheelTagSerial">
                                CRUMBO • TOP #01
                            </div>
                            <div class="hangtag-stitch-divider"></div>
                            <div class="hangtag-price-main" id="wheelTagPrice">
                                {{ number_format($firstWheelFood->effectivePrice(), 0, ',', '.') }}đ
                            </div>
                            <div class="small text-decoration-line-through fw-bold"
                                 style="font-size:0.7rem;color:#9a3412;min-height:16px;"
                                 id="wheelTagOldPrice">
                                {{ $firstWheelFood->sale_price ? number_format($firstWheelFood->price, 0, ',', '.') . 'đ' : '' }}
                            </div>
                            <div class="hangtag-barcode"></div>
                        </div>
                    </div>

                    <!-- Cột Chọn nhanh tối đa 5 bánh & Nút Đặt Hàng -->
                    <div class="flex-grow-1">
                        @if($wheelCount > 1)
                            <div class="wheel-quick-Selector mb-3" id="wheelQuickPills">
                                @foreach($wheelFoods as $qIdx => $qFood)
                                    <button type="button"
                                            class="wheel-quick-pill {{ $qIdx === 0 ? 'active' : '' }}"
                                            data-quick-idx="{{ $qIdx }}"
                                            onclick="spinBestsellerWheelTo({{ $qIdx }})"
                                            title="{{ $qFood->name }}">
                                        <img src="{{ asset($qFood->image) }}?v=hd" alt="{{ $qFood->name }}">
                                        <span>#0{{ $qIdx + 1 }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <a href="{{ url('/menu/' . $firstWheelFood->slug) }}" id="wheelOrderBtn" class="btn-crumbo-caramel flex-grow-1 justify-content-center py-3 px-4">
                                <i class="bi bi-bag-plus-fill"></i> ĐẶT BÁNH NGAY
                            </a>
                            <a href="{{ url('/menu/' . $firstWheelFood->slug) }}" id="wheelDetailLink" class="btn-crumbo-outline bg-white py-3 px-3">
                                Chi tiết <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
        <div class="crumbo-section-card text-center py-5 mt-3 mb-0">
            <i class="bi bi-award fs-1 text-warning d-block mb-2"></i>
            <h4 class="crumbo-display fs-4 mb-2">CHƯA CÓ SẢN PHẨM BÁN CHẠY NÀO</h4>
            <p class="text-muted small mb-3">Danh sách Top 5 bánh bán chạy nhất sẽ tự động đồng bộ ngay khi có đơn hàng đặt mua mới tại CRUMBO.</p>
            <a href="{{ url('/menu') }}" class="btn-crumbo-caramel">
                <i class="bi bi-cake2"></i> Khám phá Thực đơn ngay
            </a>
        </div>
    @endif
</section>

<script>
const bestsellerWheelData = @json($wheelJsonData);
let curWheelIdx = 0;
let curWheelDeg = 0;
let wheelAutoTimer = null;

function spinBestsellerWheelTo(targetIdx) {
    if (!bestsellerWheelData || !bestsellerWheelData.length) return;
    const total = bestsellerWheelData.length;
    targetIdx = ((targetIdx % total) + total) % total;
    curWheelIdx = targetIdx;

    const stage = document.getElementById('bestsellerSemicircleStage');

    if (total >= 4) {
        // Xoay tròn mượt trên quỹ đạo cho 4–5 bánh
        const targetBaseDeg = -targetIdx * (360 / total);
        let diff = ((targetBaseDeg - curWheelDeg) % 360 + 540) % 360 - 180;
        curWheelDeg += diff;
        if (stage) {
            stage.style.setProperty('--wheel-deg', curWheelDeg + 'deg');
        }
        document.querySelectorAll('#bestsellerOrbitWheel .wheel-cake-spoke').forEach(sp => {
            const sIdx = parseInt(sp.getAttribute('data-wheel-idx'), 10);
            const rel = ((sIdx - targetIdx) % total + total) % total;
            sp.classList.toggle('active-spoke', rel === 0);
            sp.classList.toggle('neighbor-spoke', rel === 1 || rel === total - 1);
            sp.classList.toggle('back-spoke', rel > 1 && rel < total - 1);
        });
    } else {
        // Bố cục gọn trên nửa vòng phải khi có 1–3 bánh đã bán
        curWheelDeg = 0;
        if (stage) {
            stage.style.setProperty('--wheel-deg', '0deg');
        }
        document.querySelectorAll('#bestsellerOrbitWheel .wheel-cake-spoke').forEach(sp => {
            const sIdx = parseInt(sp.getAttribute('data-wheel-idx'), 10);
            const rel = ((sIdx - targetIdx) % total + total) % total;
            let deg = 0;
            if (rel === 0) deg = 0;
            else if (rel === 1) deg = 66;
            else deg = -66;
            sp.style.setProperty('--spoke-deg', deg + 'deg');
            sp.classList.toggle('active-spoke', rel === 0);
            sp.classList.toggle('neighbor-spoke', rel !== 0);
            sp.classList.remove('back-spoke');
        });
    }

    // Đồng bộ nút chọn nhanh
    document.querySelectorAll('#wheelQuickPills .wheel-quick-pill').forEach(btn => {
        const bIdx = parseInt(btn.getAttribute('data-quick-idx'), 10);
        btn.classList.toggle('active', bIdx === targetIdx);
    });

    const item = bestsellerWheelData[targetIdx];

    // Cập nhật ngay link đặt bánh & xem chi tiết sang đúng trang bánh đang chọn
    const wheelOrderBtnImmediate = document.getElementById('wheelOrderBtn');
    const wheelDetailImmediate = document.getElementById('wheelDetailLink');
    if (wheelOrderBtnImmediate && item.url) wheelOrderBtnImmediate.href = item.url;
    if (wheelDetailImmediate && item.url) wheelDetailImmediate.href = item.url;

    // Cập nhật màu loang Ombré theo bánh đang hiển thị
    const sec = document.getElementById('bestsellerWheelSection');
    if (sec && item.aura_core) {
        sec.style.setProperty('--wheel-aura-core', item.aura_core);
        sec.style.setProperty('--wheel-aura-mid', item.aura_mid);
    }

    // Hiệu ứng đung đưa Tag Giá Quần Áo & cập nhật giá
    const hangTag = document.getElementById('wheelClothingHangTag');
    const tagSerial = document.getElementById('wheelTagSerial');
    const tagPrice = document.getElementById('wheelTagPrice');
    const tagOldPrice = document.getElementById('wheelTagOldPrice');
    if (hangTag) {
        hangTag.classList.remove('tag-FilterBounce');
        void hangTag.offsetWidth;
        hangTag.classList.add('tag-FilterBounce');
    }
    if (tagSerial) tagSerial.innerText = 'CRUMBO • TOP ' + item.rank;
    if (tagPrice) tagPrice.innerText = item.price_fmt;
    if (tagOldPrice) tagOldPrice.innerText = item.old_price_fmt || '';

    // Cập nhật nửa bên phải: Nội dung chi tiết của bánh đang chọn
    const panel = document.getElementById('bestsellerInfoPanel');
    if (panel) {
        panel.style.opacity = '0.5';
        panel.style.transform = 'translateY(6px)';
    }
    setTimeout(() => {
        const rankEl = document.getElementById('wheelInfoRank');
        const catEl = document.getElementById('wheelInfoCategory');
        const statsEl = document.getElementById('wheelInfoStats');
        const titleEl = document.getElementById('wheelInfoTitle');
        const descEl = document.getElementById('wheelInfoDesc');
        const prepEl = document.getElementById('wheelInfoPrep');
        const orderEl = document.getElementById('wheelOrderBtn');
        const detailEl = document.getElementById('wheelDetailLink');

        if (rankEl) rankEl.innerHTML = '<i class="bi bi-crown-fill me-1"></i> TOP ' + item.rank;
        if (catEl) catEl.innerText = item.category;
        if (statsEl) statsEl.innerHTML = '<i class="bi bi-star-fill text-warning"></i> ' + item.rating + ' • ' + item.orders_week;
        if (titleEl) {
            titleEl.innerText = item.name;
            if (item.accent) titleEl.style.setProperty('--hero-title-accent', item.accent);
        }
        if (descEl) descEl.innerText = item.desc;
        if (prepEl) prepEl.innerText = item.prep_time;
        if (orderEl) orderEl.href = item.url;
        if (detailEl) detailEl.href = item.url;

        if (panel) {
            panel.style.opacity = '1';
            panel.style.transform = 'translateY(0)';
        }
    }, 150);
}

function stepBestsellerWheel(delta) {
    if (!bestsellerWheelData || bestsellerWheelData.length <= 1) return;
    spinBestsellerWheelTo(curWheelIdx + delta);
}
function pauseBestsellerWheel() {
    if (wheelAutoTimer) clearInterval(wheelAutoTimer);
}
function resumeBestsellerWheel() {
    pauseBestsellerWheel();
    if (!bestsellerWheelData || bestsellerWheelData.length <= 1) return;
    wheelAutoTimer = setInterval(() => {
        stepBestsellerWheel(1);
    }, 5200);
}
document.addEventListener('DOMContentLoaded', () => {
    resumeBestsellerWheel();
});
</script>

<!-- =====================================================================
     PHẦN 3: BANNER KHUYẾN MÃI — ĐỒNG BỘ TỐI ĐA 3 MÃ CÒN HẠN GẦN NHẤT + ĐẾM NGƯỢC THỰC TẾ
     ===================================================================== -->
@php
    $activePromoCoupons = ($coupons ?? collect())->take(3)->values();
    $maxPercentDiscount = (int) ($activePromoCoupons->where('discount_type', 'percent')->max('discount_value') ?? 0);
    $soonestPromo = $soonestCoupon ?? $activePromoCoupons->first(fn($c) => $c->end_date !== null);
@endphp
<section class="crumbo-promo-banner">
    <img src="{{ asset('images/cakes/FRUITS/chocolate_drip.png') }}?v=hd" style="position:absolute;top:-10px;right:12%;width:290px;opacity:0.45;pointer-events:none;" alt="Chocolate Drip">
    <img src="{{ asset('images/cakes/FRUITS/strawberry_slices_arc.png') }}?v=hd" style="position:absolute;bottom:-18px;left:36%;width:130px;opacity:0.28;pointer-events:none;" alt="Strawberries">

    <div class="row align-items-center g-4 position-relative" style="z-index: 3;">
        <!-- Cột Trái (7/12): Sân khấu Ưu đãi + Đồng hồ đếm ngược chạy thật theo mã sắp hết hạn nhất -->
        <div class="col-lg-7">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <span class="badge rounded-pill px-3 py-1 mb-2" style="background:var(--crumbo-yellow);color:#26140c;font-weight:800;">
                        <i class="bi bi-lightning-charge-fill me-1"></i> FLASH SALE TRONG NGÀY
                    </span>
                    <h2 class="crumbo-display text-white fs-2 mb-2">
                        @if($maxPercentDiscount > 0)
                            ƯU ĐÃI BÁNH TIỆC &amp; TRÀ CHIỀU LÊN ĐẾN <span style="color:var(--crumbo-yellow);">{{ $maxPercentDiscount }}%</span>
                        @else
                            ƯU ĐÃI BÁNH TIỆC &amp; TRÀ CHIỀU <span style="color:var(--crumbo-yellow);">CRUMBO</span>
                        @endif
                    </h2>
                    <p class="small text-white-50 mb-3">
                        Tặng kèm bộ nến sinh nhật ánh kim, dao gỗ và thiệp viết tay cho mọi đơn bánh nguyên chiếc.
                    </p>
                    @if($soonestPromo && $soonestPromo->end_date)
                        <div class="d-flex flex-column align-items-start gap-2">
                            <div class="promo-countdown-box" id="promoLiveCountdown" data-end-iso="{{ $soonestPromo->end_date->toIso8601String() }}">
                                <div class="promo-time-unit d-none" id="cdDaysWrap">
                                    <span class="num" id="cdDays">00</span>
                                    <span class="lbl">Ngày</span>
                                </div>
                                <span class="fw-bold fs-4 text-warning d-none" id="cdDaysSep">:</span>
                                <div class="promo-time-unit">
                                    <span class="num" id="cdHours">00</span>
                                    <span class="lbl">Giờ</span>
                                </div>
                                <span class="fw-bold fs-4 text-warning">:</span>
                                <div class="promo-time-unit">
                                    <span class="num" id="cdMins">00</span>
                                    <span class="lbl">Phút</span>
                                </div>
                                <span class="fw-bold fs-4 text-warning">:</span>
                                <div class="promo-time-unit">
                                    <span class="num" id="cdSecs">00</span>
                                    <span class="lbl">Giây</span>
                                </div>
                            </div>
                            <div class="small text-warning fw-semibold" style="font-size:0.74rem;">
                                <i class="bi bi-hourglass-split me-1"></i>
                                Mã <strong>{{ $soonestPromo->code }}</strong> sắp hết hạn ({{ $soonestPromo->end_date->format('d/m/Y H:i') }})
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-5 text-center position-relative">
                    <img src="{{ asset('images/cakes/IMG_REMOVE/3d3e310734550f9dc5f0d0bd75092a49-removebg-preview.png') }}?v=hd" style="width:100%;max-width:255px;height:210px;object-fit:contain;filter:drop-shadow(0 24px 28px rgba(0,0,0,0.45));animation:heroCakeLevitate 4.2s ease-in-out infinite;" alt="Promo Cake 3D">
                    <img src="{{ asset('images/cakes/FRUITS/four_raspberries.png') }}?v=hd" style="position:absolute;bottom:0;right:6px;width:68px;height:74px;object-fit:contain;filter:drop-shadow(0 12px 14px rgba(0,0,0,0.35));animation:fruitFloat2 4s ease-in-out infinite;" alt="Raspberries">
                </div>
            </div>
        </div>

        <!-- Cột Phải (5/12): Tối đa 3 Mã Giảm Giá Còn Hạn Gần Nhất -->
        <div class="col-lg-5 promo-perforated-divider">
            <div class="small fw-bold text-uppercase mb-2" style="color:var(--crumbo-yellow);letter-spacing:0.08em;">
                <i class="bi bi-ticket-perforated-fill me-1"></i> VOUCHER ĐỘC QUYỀN
            </div>
            <div class="d-flex flex-column gap-2">
                @forelse($activePromoCoupons as $cp)
                    <div class="coupon-ticket-card">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge rounded-pill bg-dark text-warning fw-bold px-2 py-1">{{ $cp->code }}</span>
                                <span class="fw-bold small" style="color:#c9733b;">
                                    @if($cp->discount_type === 'percent')
                                        Giảm {{ number_format($cp->discount_value, 0) }}%
                                    @else
                                        Giảm {{ number_format($cp->discount_value, 0, ',', '.') }}đ
                                    @endif
                                </span>
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.74rem;">
                                Đơn tối thiểu {{ number_format($cp->min_order_amount, 0, ',', '.') }}đ
                                @if($cp->end_date)
                                    • HSD: <strong>{{ $cp->end_date->format('d/m/Y') }}</strong>
                                @endif
                            </div>
                        </div>
                        <button type="button" onclick="copyCouponCode('{{ $cp->code }}', this)" class="btn btn-sm rounded-pill fw-bold px-3" style="background:var(--crumbo-espresso);color:#ffe347;white-space:nowrap;">
                            <i class="bi bi-clipboard-check"></i> Lưu mã
                        </button>
                    </div>
                @empty
                    <div class="coupon-ticket-card justify-content-center py-4 text-center">
                        <div class="fw-bold text-muted small">
                            <i class="bi bi-ticket-perforated me-1"></i> Hiện chưa có mã giảm giá
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     PHẦN 4: BỘ SƯU TẬP BÁNH MỚI RA LÒ — 8 SẢN PHẨM ĐANG BÁN MỚI NHẤT TỪ ADMIN (KHÔNG THANH LỌC)
     ===================================================================== -->
<section class="new-arrivals-atelier-section">
    <div class="text-center mb-4">
        <h2 class="crumbo-display fs-2 mb-0">BỘ SƯU TẬP BÁNH MỚI RA LÒ</h2>
    </div>

    @php
        $latestFoods = ($newFoods ?? collect())->take(8);
    @endphp
    <div class="row g-4 pt-1" id="newArrivalsGrid">
        @foreach($latestFoods as $nFood)
            @php
                $isNewPng = str_ends_with(strtolower((string) $nFood->image), '.png');
            @endphp
            <div class="col-md-6 col-lg-3 new-arrival-item">
                <div class="new-halo-card text-center">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge rounded-pill" style="background:#dcfce7;color:#166534;font-weight:800;font-size:0.68rem;">
                                <i class="bi bi-clock-history me-1"></i> Ra lò 07:30
                            </span>
                            @if($nFood->sale_price)
                                <span class="badge rounded-pill bg-danger text-white" style="font-size:0.68rem;">ƯU ĐÃI</span>
                            @else
                                <span class="badge rounded-pill bg-warning text-dark" style="font-size:0.68rem;">NEW</span>
                            @endif
                        </div>

                        <a href="{{ url('/menu/' . $nFood->slug) }}" class="new-halo-circle text-decoration-none">
                            <img src="{{ asset($nFood->image) }}?v=hd"
                                 style="{{ $isNewPng ? '' : 'object-fit:cover;border-radius:50%;width:148px;height:148px;' }}"
                                 alt="{{ $nFood->name }}">
                        </a>

                        <div class="small fw-bold text-uppercase mb-1" style="color:#15803d;font-size:0.68rem;letter-spacing:0.04em;">
                            {{ $nFood->category->name ?? 'Artisan Collection' }}
                        </div>
                        <a href="{{ url('/menu/' . $nFood->slug) }}" class="crumbo-product-title d-block fs-6 mb-1">
                            {{ $nFood->name }}
                        </a>
                        <p class="small text-muted mb-2" style="font-size:0.76rem;">
                            {{ \Illuminate\Support\Str::limit($nFood->description, 68) }}
                        </p>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2 mt-2 border-top">
                        <div class="text-start">
                            <div class="crumbo-display fs-5" style="color:var(--crumbo-espresso);">
                                {{ number_format($nFood->effectivePrice(), 0, ',', '.') }}đ
                            </div>
                        </div>
                        <a href="{{ url('/menu/' . $nFood->slug) }}" class="btn-add-cart-pill" style="background:#166534;color:#fff;border-color:#166534;">
                            <i class="bi bi-bag-plus"></i> Đặt món
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- =====================================================================
     PHẦN 4.5: BỘ SƯU TẬP VIDEO REELS NGHỆ NHÂN (BỐ CỤC 4 Ô CẠNH NHAU)
     ===================================================================== -->
<section class="crumbo-section-card reels-4col-section" style="background: linear-gradient(145deg, #fffdf9 0%, #f6ebdd 100%);">
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4">
        <div>
            <h2 class="crumbo-display fs-2 mb-0">THƯỞNG THỨC BÁNH TƯƠI QUA ỐNG KÍNH NGHỆ NHÂN</h2>
        </div>
    </div>

    @php
        $foodsBySlug = ($foods ?? collect())->keyBy('slug');
        $reelTemplates = [
            [
                'video'         => 'videos/cakes/pin_1090434128531369292.mp4',
                'poster'        => 'videos/cakes/pin_1090434128531369292.jpg',
                'tag'           => 'REEL 01 • CHOCO QUENELLE',
                'title'         => 'Hazelnut Ganache & Kem Sô-cô-la Lạnh',
                'desc'          => 'Bánh cắt miếng cacao đen kẹp mousse hạt phỉ và viên kem sô-cô-la bóng mượt.',
                'slug'          => 'black-forest-cherry-layer-slice',
                'fallback_name' => 'Black Forest Cherry Layer Slice',
                'fallback_img'  => 'images/cakes/IMG_REMOVE/437781f14c0f9738846d4e76e4705c89-removebg-preview.png',
                'fallback_price'=> 59000,
            ],
            [
                'video'         => 'videos/cakes/pin_697776536049833753.mp4',
                'poster'        => 'videos/cakes/pin_697776536049833753.jpg',
                'tag'           => 'REEL 02 • CARAMEL BISCOFF',
                'title'         => 'Lotus Biscoff Caramel Swirl Cheesecake',
                'desc'          => 'Sốt caramel bơ mặn chảy tràn trên cốt phô mai nướng mềm tan và đế bánh quy giòn.',
                'slug'          => 'caramel-banana-cream-tartlet',
                'fallback_name' => 'Caramel Banana Cream Tartlet Spoon',
                'fallback_img'  => 'images/cakes/IMG_REMOVE/089f9fc03fc28c375f26f22e3150a2eb-removebg-preview.png',
                'fallback_price'=> 49000,
            ],
            [
                'video'         => 'videos/cakes/pin_1133710906211554681.mp4',
                'poster'        => 'videos/cakes/pin_1133710906211554681.jpg',
                'tag'           => 'REEL 03 • ENTREMET TABLE',
                'title'         => 'Bàn Tiệc Bánh Pháp Entremet & Pistachio',
                'desc'          => 'Bộ sưu tập Mousse táo xanh bóng gương, Tart hạt dẻ cười Kunafa và Tart sô-cô-la.',
                'slug'          => 'mango-pistachio-matcha-layer-slice',
                'fallback_name' => 'Mango Pistachio Matcha Layer Slice',
                'fallback_img'  => 'images/cakes/IMG_REMOVE/d60a8b0af5013620c070109ba11d38d5-removebg-preview.png',
                'fallback_price'=> 62000,
            ],
            [
                'video'         => 'videos/cakes/pin_1133218325028103173.mp4',
                'poster'        => 'videos/cakes/pin_1133218325028103173.jpg',
                'tag'           => 'REEL 04 • NY CHEESECAKE',
                'title'         => 'New York Blueberry Compote Cheesecake',
                'desc'          => 'Cốt phô mai New York béo ngậy phủ sốt mứt việt quất tươi nấu thủ công.',
                'slug'          => 'blackberry-mirror-glaze-mousse-slice',
                'fallback_name' => 'Blackberry Mirror Glaze Mousse Slice',
                'fallback_img'  => 'images/cakes/IMG_REMOVE/4ee43b52432c698cebc406f8ce0f1145-removebg-preview.png',
                'fallback_price'=> 65000,
            ],
        ];

        $patisserieReels = collect($reelTemplates)->map(function ($tpl) use ($foodsBySlug) {
            $food = $foodsBySlug->get($tpl['slug']);
            $price = $food ? $food->effectivePrice() : $tpl['fallback_price'];
            return [
                'video'      => $tpl['video'],
                'poster'     => $tpl['poster'],
                'tag'        => $tpl['tag'],
                'title'      => $tpl['title'],
                'desc'       => $tpl['desc'],
                'cake_name'  => $food ? $food->name : $tpl['fallback_name'],
                'cake_price' => number_format($price, 0, ',', '.') . 'đ',
                'cake_img'   => ($food && $food->image) ? $food->image : $tpl['fallback_img'],
                'cake_url'   => url('/menu/' . $tpl['slug']),
            ];
        })->all();
    @endphp

    <!-- Bố cục 4 ô Video Reels cạnh nhau trên 1 hàng (col-md-6 col-xl-3) -->
    <div class="row g-4">
        @foreach($patisserieReels as $rIdx => $reel)
            <div class="col-md-6 col-xl-3">
                <div class="crumbo-video-reel-card">
                    <video
                        id="crumboReelVideo{{ $rIdx }}"
                        src="{{ asset($reel['video']) }}"
                        poster="{{ asset($reel['poster']) }}"
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="metadata"
                        onclick="openReelCinemaModal({{ $rIdx }})"
                        style="cursor: pointer;"
                        title="Nhấn để phóng to màn hình rạp chiếu"
                    ></video>

                    <div class="reel-top-controls">
                        <span class="reel-live-badge">
                            <span class="reel-live-dot"></span> {{ $reel['tag'] }}
                        </span>
                        <div class="d-flex gap-1">
                            <button type="button" id="reelMuteBtn{{ $rIdx }}" class="reel-ctrl-btn" onclick="event.stopPropagation(); toggleReelMute({{ $rIdx }}, this)" title="Bật / Tắt tiếng">
                                <i class="bi bi-volume-mute-fill"></i>
                            </button>
                            <button type="button" class="reel-ctrl-btn" onclick="event.stopPropagation(); openReelCinemaModal({{ $rIdx }})" title="Xem toàn màn hình">
                                <i class="bi bi-arrows-fullscreen"></i>
                            </button>
                        </div>
                    </div>

                    <div class="reel-bottom-overlay">
                        <h6 class="fw-bold mb-1 text-white" style="font-size:0.95rem;line-height:1.25;">{{ $reel['title'] }}</h6>
                        <p class="small text-white-50 mb-2" style="font-size:0.75rem;line-height:1.35;">{{ $reel['desc'] }}</p>
                        <a href="{{ $reel['cake_url'] }}" class="reel-product-pill">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <img src="{{ asset($reel['cake_img']) }}?v=hd" alt="{{ $reel['cake_name'] }}">
                                <div class="text-truncate">
                                    <div class="fw-bold text-truncate" style="font-size:0.76rem;">{{ $reel['cake_name'] }}</div>
                                    <div class="fw-extrabold" style="font-size:0.74rem;color:var(--crumbo-caramel-dark);">{{ $reel['cake_price'] }}</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill px-2 py-1" style="background:var(--crumbo-espresso);color:var(--crumbo-yellow);font-size:0.68rem;">
                                Đặt ngay <i class="bi bi-arrow-right"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- MODAL XEM VIDEO REEL PHÓNG TO (CINEMA LIGHTBOX) -->
<div class="modal fade" id="crumboReelCinemaModal" tabindex="-1" aria-hidden="true" style="z-index: 2060;">
    <div class="modal-dialog modal-dialog-centered" style="max-width:430px;">
        <div class="modal-content border-0 rounded-5 overflow-hidden shadow-lg" style="background:#160b06;color:#fff;">
            <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom border-secondary border-opacity-25">
                <span class="badge rounded-pill bg-warning text-dark fw-bold" id="modalReelTag">CRUMBO REEL HD</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="position-relative" style="height:min(560px, 68vh);background:#000;">
                <video id="modalReelVideoPlayer" src="" controls autoplay loop playsinline style="width:100%;height:100%;object-fit:cover;"></video>
            </div>
            <div class="p-3 d-flex align-items-center justify-content-between gap-2" style="background:#26140c;">
                <div class="min-w-0">
                    <div class="fw-bold small text-truncate" id="modalReelTitle">Artisan Patisserie Reel</div>
                    <div class="text-warning small fw-bold text-truncate" id="modalReelPrice">59.000đ</div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <button type="button" onclick="stepModalReel(-1)" class="btn btn-sm btn-outline-light rounded-pill px-2" title="Video trước"><i class="bi bi-chevron-left"></i></button>
                    <button type="button" onclick="stepModalReel(1)" class="btn btn-sm btn-outline-light rounded-pill px-2" title="Video tiếp"><i class="bi bi-chevron-right"></i></button>
                    <a id="modalReelOrderBtn" href="{{ url('/menu') }}" class="btn btn-sm rounded-pill fw-bold px-3 text-nowrap d-inline-flex align-items-center gap-1" style="background:var(--crumbo-yellow);color:#26140c;">
                        <i class="bi bi-bag-check-fill"></i> Đặt món
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =====================================================================
     PHẦN 5: GIỚI THIỆU THƯƠNG HIỆU — BỐ CỤC DẢI TIMELINE 4 KHUNG GIỜ + COLLAGE CHỒNG LỚP
     ===================================================================== -->
<section class="crumbo-section-card">
    <div class="text-center mb-4">
        <h2 class="crumbo-display fs-2 mb-1">NGHỆ THUẬT BÁNH PHÁP NƯỚNG MỚI MỖI SÁNG</h2>
    </div>

    <!-- Dải Timeline 4 Khung Giờ Nướng Bánh Thủ Công -->
    <div class="baking-timeline-ribbon">
        <div class="timeline-step-card">
            <span class="timeline-hour-pill"><i class="bi bi-sunrise-fill me-1"></i> 05:30 SÁNG</span>
            <h6 class="crumbo-display mb-1">Tuyển Chọn Hoa Quả &amp; Cán Bơ Pháp</h6>
            <p class="small text-muted mb-0" style="font-size:0.78rem;">Dâu tây Đà Lạt, phúc bồn tử tươi về xưởng; cán 27 lớp bơ Pháp Elle &amp; Vire cho mẻ Croissant.</p>
        </div>
        <div class="timeline-step-card">
            <span class="timeline-hour-pill"><i class="bi bi-fire me-1"></i> 07:30 SÁNG</span>
            <h6 class="crumbo-display mb-1">Ra Lò Mẻ Croissant &amp; New York Roll</h6>
            <p class="small text-muted mb-0" style="font-size:0.78rem;">Nướng vàng giòn các dòng bánh sừng bò, bánh cuộn tròn Supreme Roll và vỏ Macaron hạnh nhân.</p>
        </div>
        <div class="timeline-step-card">
            <span class="timeline-hour-pill"><i class="bi bi-droplet-half me-1"></i> 09:00 SÁNG</span>
            <h6 class="crumbo-display mb-1">Bắt Kem Mascarpone &amp; Sốt Ganache 72%</h6>
            <p class="small text-muted mb-0" style="font-size:0.78rem;">Hoàn thiện bánh sinh nhật Entremet nguyên chiếc và bánh cắt miếng kem phô mai Oreo tươi.</p>
        </div>
        <div class="timeline-step-card">
            <span class="timeline-hour-pill"><i class="bi bi-truck me-1"></i> 45 PHÚT GIAO LẠNH</span>
            <h6 class="crumbo-display mb-1">Đóng Gói Túi Giữ Nhiệt &amp; Đá Khô 4°C</h6>
            <p class="small text-muted mb-0" style="font-size:0.78rem;">Giao tận tay khách hàng tại Hà Nội kèm bộ nến ánh kim, dao gỗ và thiệp viết tay miễn phí.</p>
        </div>
    </div>

    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <h3 class="crumbo-display fs-3 mb-3">
                CAM KẾT 100% BÁNH TƯƠI TRONG NGÀY — KHÔNG CỐT BÁNH ĐÔNG LẠNH
            </h3>
            <p class="text-muted mb-4">
                Tại <strong>CRUMBO Artisan Patisserie</strong>, mỗi chiếc bánh là một tác phẩm thủ công được chế biến trong ngày. Chúng tôi kết hợp kỹ thuật làm bánh Pháp cổ điển với nguồn trái cây tươi nông trại để giữ trọn vị ngọt thanh tự nhiên.
            </p>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="brand-pillar-box">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <img src="{{ asset('images/cakes/FRUITS/strawberry_half.png') }}?v=hd" style="width:28px;height:28px;object-fit:contain;" alt="Fruit">
                            <span class="fw-bold small">100% Trái Cây Tươi Sáng Sớm</span>
                        </div>
                        <p class="small text-muted mb-0" style="font-size:0.78rem;">Dâu tây Đà Lạt, việt quất và phúc bồn tử nhập mới mỗi ngày.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="brand-pillar-box">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <img src="{{ asset('images/cakes/FRUITS/oreo_twin.png') }}?v=hd" style="width:28px;height:28px;object-fit:contain;" alt="Oreo">
                            <span class="fw-bold small">Sô-cô-la Bỉ 72% &amp; Kem Phô Mai</span>
                        </div>
                        <p class="small text-muted mb-0" style="font-size:0.78rem;">Sử dụng bơ Elle &amp; Vire Pháp, Mascarpone Ý và cacao nguyên chất.</p>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <a href="{{ url('/menu') }}" class="btn-crumbo-caramel">
                    KHÁM PHÁ THỰC ĐƠN <i class="bi bi-arrow-right"></i>
                </a>
                @php
                    $brandAddress = \App\Models\StoreSetting::getValue('store_address', 'Số 80 Trịnh Văn Bô, Nam Từ Liêm, Hà Nội');
                    $brandOpen = \App\Models\StoreSetting::getValue('open_time', '07:30');
                    $brandClose = \App\Models\StoreSetting::getValue('close_time', '22:00');
                @endphp
                <div class="small text-muted">
                    <i class="bi bi-geo-alt-fill text-danger"></i> <strong>{{ $brandAddress }}</strong> • Mở cửa: {{ $brandOpen }} – {{ $brandClose }}
                </div>
            </div>
        </div>

        <!-- Cột phải: Tổ hợp khung ảnh & Video thực tế Nghệ thuật 3D -->
        <div class="col-lg-6">
            <div class="brand-collage-stage">
                <div class="row g-3 w-100 align-items-center">
                    <div class="col-6">
                        <div class="crumbo-framed-photo mb-3" style="height:215px;">
                            <video src="{{ asset('videos/cakes/pin_1133710906211554681.mp4') }}" poster="{{ asset('videos/cakes/pin_1133710906211554681.jpg') }}" autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;border-radius:18px;"></video>
                        </div>
                        <div class="crumbo-framed-photo" style="height:175px;">
                            <img src="{{ asset('images/cakes/BANH_CAT_MIENG/b93991b59c2f8a45768d6376a96ea4cf.jpg') }}?v=hd" alt="Oreo Cheesecake Slice">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="crumbo-framed-photo mb-3" style="height:175px;">
                            <img src="{{ asset('images/cakes/BANH_COSSOR/59d0b3fc9d8ad51e14ec5d013d29c5a9.jpg') }}?v=hd" alt="Pistachio Chocolate Croissant">
                        </div>
                        <div class="crumbo-framed-photo" style="height:215px;">
                            <video src="{{ asset('videos/cakes/pin_1132936850051047955.mp4') }}" poster="{{ asset('videos/cakes/pin_1132936850051047955.jpg') }}" autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;border-radius:18px;"></video>
                        </div>
                    </div>
                </div>
                <!-- Đạo cụ 3D nổi giữa Collage -->
                <div class="p-3 rounded-circle bg-white shadow-lg position-absolute d-flex flex-column align-items-center justify-content-center text-center" style="width:128px;height:128px;border:3px solid var(--crumbo-yellow);z-index:5;">
                    <img src="{{ asset('images/cakes/FRUITS/berry_tower.png') }}?v=hd" style="width:42px;height:62px;object-fit:contain;" alt="Berry">
                    <span class="crumbo-display" style="font-size:0.75rem;line-height:1.1;">100% PURE<br>ARTISAN</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     PHẦN 6: ĐĂNG KÝ NHẬN ƯU ĐÃI — BỐ CỤC THIỆP MỜI VIP VÀNG ÁNH KIM
     ===================================================================== -->
<section class="crumbo-newsletter-card">
    <img src="{{ asset('images/cakes/FRUITS/strawberry_cascade_1.png') }}?v=hd" style="position:absolute;top:-15px;left:2%;width:105px;opacity:0.35;pointer-events:none;" alt="Strawberries">
    <img src="{{ asset('images/cakes/FRUITS/blueberry_cluster.png') }}?v=hd" style="position:absolute;bottom:-10px;right:3%;width:110px;opacity:0.3;pointer-events:none;" alt="Blueberries">

    <div class="row align-items-center g-4 position-relative" style="z-index: 3;">
        <div class="col-lg-6">
            <h2 class="crumbo-display fs-2 mb-2">
                ĐĂNG KÝ NHẬN ƯU ĐÃI &amp; VOUCHER THÁNG SINH NHẬT
            </h2>
            <p class="small mb-0 opacity-85">
                @if(isset($coupons) && $coupons->isNotEmpty())
                    Để lại Email hoặc Số điện thoại để nhận ngay mã ưu đãi đang hoạt động
                    @foreach($coupons->take(2) as $nCp)
                        <strong>{{ $nCp->code }}</strong>@if(!$loop->last) và @endif
                    @endforeach
                    cùng quà tặng tháng sinh nhật khi đặt bánh!
                @else
                    Để lại Email hoặc Số điện thoại để nhận thông báo sớm nhất các chương trình ưu đãi mới và quà tặng đặc biệt trong tháng sinh nhật của bạn!
                @endif
            </p>
        </div>

        <div class="col-lg-6">
            <form onsubmit="handlePromoSignup(event)" class="bg-white p-3 rounded-4 shadow-sm border" novalidate>
                <div class="row g-2 align-items-center">
                    <div class="col-sm-5">
                        <input type="text" id="vipContactInput" class="form-control" placeholder="Email hoặc SĐT (09...)" required>
                    </div>
                    <div class="col-sm-4">
                        <select class="form-select" id="vipBirthMonth">
                            <option value="">Tháng sinh nhật...</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}">Sinh nhật Tháng {{ $m }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" id="vipSubmitBtn" class="btn-crumbo-dark w-100 justify-content-center py-2 text-nowrap">
                            NHẬN MÃ
                        </button>
                    </div>
                </div>
                <div id="vipSignupError" class="alert alert-danger rounded-3 mt-2 mb-0 py-2 px-3 small fw-semibold d-none"></div>
                <div id="vipSignupSuccess" class="alert alert-success rounded-3 mt-2 mb-0 py-2 px-3 small fw-bold d-none"></div>
            </form>
        </div>
    </div>
</section>
</div><!-- end .crumbo-below-banner-content -->

<script>
function copyCouponCode(code, btn) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(code);
    }
    const origHtml = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check2-all"></i> Đã lưu ' + code;
    btn.style.background = '#16a34a';
    btn.style.color = '#fff';
    setTimeout(() => {
        btn.innerHTML = origHtml;
        btn.style.background = 'var(--crumbo-espresso)';
        btn.style.color = '#ffe347';
    }, 2200);
}

async function handlePromoSignup(e) {
    e.preventDefault();
    const contactEl = document.getElementById('vipContactInput');
    const monthEl = document.getElementById('vipBirthMonth');
    const errBox = document.getElementById('vipSignupError');
    const okBox = document.getElementById('vipSignupSuccess');
    const btn = document.getElementById('vipSubmitBtn');
    if (errBox) errBox.classList.add('d-none');
    if (okBox) okBox.classList.add('d-none');

    const contact = contactEl ? contactEl.value.trim() : '';
    const birthMonth = monthEl ? monthEl.value : '';
    if (!contact) {
        if (errBox) {
            errBox.textContent = 'Vui lòng nhập Email hoặc Số điện thoại của bạn.';
            errBox.classList.remove('d-none');
        }
        return;
    }

    if (btn) btn.disabled = true;
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch("{{ route('newsletter.subscribe') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ contact, birth_month: birthMonth || null }),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
            if (errBox) {
                errBox.textContent = data.message || 'Thông tin không hợp lệ. Vui lòng kiểm tra lại.';
                errBox.classList.remove('d-none');
            }
            return;
        }
        if (okBox) {
            const codesArr = Array.isArray(data.codes) ? data.codes : [];
            const codesHtml = codesArr.length > 0
                ? ' ' + codesArr.map(c => '<code class="fs-6 text-danger mx-1">' + c + '</code>').join('&amp;')
                : '';
            okBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> ' + (data.message || 'Đăng ký thành công!') + codesHtml;
            okBox.classList.remove('d-none');
        }
    } catch (err) {
        if (errBox) {
            errBox.textContent = 'Không thể kết nối máy chủ. Vui lòng thử lại sau.';
            errBox.classList.remove('d-none');
        }
    } finally {
        if (btn) btn.disabled = false;
    }
}

// Điều khiển Video Reels Thực Tế & Modal Cinema Lightbox
const crumboReelsData = @json($patisserieReels);
let currentModalReelIdx = 0;
let allReelsPlaying = true;

function muteAllCardReels(exceptIdx = -1) {
    crumboReelsData.forEach((_, i) => {
        if (i === exceptIdx) return;
        const v = document.getElementById('crumboReelVideo' + i);
        const b = document.getElementById('reelMuteBtn' + i);
        if (v) {
            v.muted = true;
            v.defaultMuted = true;
            v.volume = 0;
        }
        if (b) {
            b.innerHTML = '<i class="bi bi-volume-mute-fill"></i>';
            b.setAttribute('aria-pressed', 'false');
        }
    });
}

function toggleReelMute(idx, btn) {
    const vid = document.getElementById('crumboReelVideo' + idx);
    if (!vid) return;
    const isCurrentlyMuted = vid.muted || vid.volume === 0;
    if (isCurrentlyMuted) {
        muteAllCardReels(idx);
        vid.muted = false;
        vid.defaultMuted = false;
        vid.removeAttribute('muted');
        vid.volume = 1;
        vid.play().catch(() => {});
        btn.innerHTML = '<i class="bi bi-volume-up-fill text-warning"></i>';
        btn.setAttribute('aria-pressed', 'true');
        btn.title = 'Nhấn để tắt tiếng';
    } else {
        vid.muted = true;
        vid.defaultMuted = true;
        vid.setAttribute('muted', '');
        vid.volume = 0;
        btn.innerHTML = '<i class="bi bi-volume-mute-fill"></i>';
        btn.setAttribute('aria-pressed', 'false');
        btn.title = 'Nhấn để bật tiếng';
    }
}

function renderModalReel(idx) {
    currentModalReelIdx = (idx + crumboReelsData.length) % crumboReelsData.length;
    const item = crumboReelsData[currentModalReelIdx];
    const player = document.getElementById('modalReelVideoPlayer');
    if (player) {
        player.src = "{{ asset('') }}" + item.video;
        player.muted = false;
        player.volume = 1;
        player.play().catch(() => {
            player.muted = true;
            player.play().catch(() => {});
        });
    }
    const tagEl = document.getElementById('modalReelTag');
    const titleEl = document.getElementById('modalReelTitle');
    const priceEl = document.getElementById('modalReelPrice');
    const orderBtn = document.getElementById('modalReelOrderBtn');
    if (tagEl) tagEl.innerText = item.tag;
    if (titleEl) titleEl.innerText = item.title;
    if (priceEl) priceEl.innerText = item.cake_name + ' • ' + item.cake_price;
    if (orderBtn) orderBtn.href = item.cake_url;
}

function closeReelCinemaModalFallback() {
    const modalEl = document.getElementById('crumboReelCinemaModal');
    const player = document.getElementById('modalReelVideoPlayer');
    if (player) {
        player.pause();
        player.muted = true;
    }
    if (modalEl && !window.bootstrap) {
        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        document.body.classList.remove('modal-open');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const reelModal = document.getElementById('crumboReelCinemaModal');
    if (reelModal && reelModal.parentElement !== document.body) {
        document.body.appendChild(reelModal);
    }
});

function openReelCinemaModal(idx) {
    muteAllCardReels(-1);
    renderModalReel(idx);
    const modalEl = document.getElementById('crumboReelCinemaModal');
    if (!modalEl) return;
    if (modalEl.parentElement !== document.body) {
        document.body.appendChild(modalEl);
    }
    if (window.bootstrap && window.bootstrap.Modal) {
        const m = window.bootstrap.Modal.getOrCreateInstance(modalEl);
        m.show();
        modalEl.style.zIndex = '2060';
        modalEl.addEventListener('hidden.bs.modal', () => {
            const player = document.getElementById('modalReelVideoPlayer');
            if (player) {
                player.pause();
                player.muted = true;
            }
        }, { once: true });
    } else {
        modalEl.style.display = 'block';
        modalEl.style.background = 'rgba(0,0,0,0.72)';
        modalEl.classList.add('show');
        document.body.classList.add('modal-open');
        const closeBtn = modalEl.querySelector('.btn-close');
        if (closeBtn) closeBtn.onclick = closeReelCinemaModalFallback;
        modalEl.onclick = (e) => { if (e.target === modalEl) closeReelCinemaModalFallback(); };
    }
}

function stepModalReel(dir) {
    renderModalReel(currentModalReelIdx + dir);
}

// Đồng hồ đếm ngược thực tế theo thời gian còn lại của mã giảm giá sắp hết hạn nhất
(function startPromoCountdown() {
    const box = document.getElementById('promoLiveCountdown');
    if (!box) return;
    const endIso = box.getAttribute('data-end-iso');
    if (!endIso) return;
    const endMs = Date.parse(endIso);
    if (isNaN(endMs)) return;

    const elDaysWrap = document.getElementById('cdDaysWrap');
    const elDaysSep = document.getElementById('cdDaysSep');
    const elD = document.getElementById('cdDays');
    const elH = document.getElementById('cdHours');
    const elM = document.getElementById('cdMins');
    const elS = document.getElementById('cdSecs');

    const renderTick = () => {
        const diffSec = Math.max(0, Math.floor((endMs - Date.now()) / 1000));
        const days = Math.floor(diffSec / 86400);
        const hours = Math.floor((diffSec % 86400) / 3600);
        const mins = Math.floor((diffSec % 3600) / 60);
        const secs = diffSec % 60;

        if (elDaysWrap && elDaysSep && elD) {
            if (days > 0) {
                elDaysWrap.classList.remove('d-none');
                elDaysSep.classList.remove('d-none');
                elD.innerText = String(days).padStart(2, '0');
            } else {
                elDaysWrap.classList.add('d-none');
                elDaysSep.classList.add('d-none');
            }
        }
        if (elH) elH.innerText = String(hours).padStart(2, '0');
        if (elM) elM.innerText = String(mins).padStart(2, '0');
        if (elS) elS.innerText = String(secs).padStart(2, '0');
    };

    renderTick();
    setInterval(renderTick, 1000);
})();
</script>
@endsection
