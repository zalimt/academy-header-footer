<?php
// Check if we're viewing a specific page to set active states
$current_url = $_SERVER['REQUEST_URI'];
$targetUrl = trim($current_url, '/');

// Helper function to check if menu item is active
function is_menu_active($url, $targetUrl) {
    $normalizedTarget = strtolower(trim($targetUrl, '/'));
    $normalizedMenuUrl = strtolower(trim($url, '/'));
    
    return $normalizedTarget === $normalizedMenuUrl || 
           ($normalizedTarget === '' && $normalizedMenuUrl === '') ||
           ($normalizedTarget === 'index' && $normalizedMenuUrl === '');
}

// Helper function to create mobile menu items
function create_mobile_menu_item($url, $icon, $title, $isExternal = false) {
    global $targetUrl;
    
    $isActive = is_menu_active($url, $targetUrl);
    $classAttr = $isActive ? 'current mobile-submenu-item' : 'mobile-submenu-item';
    $href = $url;
    
    // Handle icon - check if it's an image path or CSS class
    if (strpos($icon, '/') !== false || strpos($icon, 'http') !== false) {
        $iconHtml = '<img src="' . get_stylesheet_directory_uri() . $icon . '" alt="' . $title . '" class="mobile-menu-icon">';
    } else {
        $iconHtml = '<div class="header-icon ' . $icon . '"></div>';
    }
    
    return '
        <a href="' . $href . '" class="' . $classAttr . '">
            ' . $iconHtml . '
            <span>' . $title . '</span>
        </a>';
}
?>

<!-- Mobile Menu Toggle Button -->
<button class="mobile-menu-toggle" type="button" aria-label="Toggle navigation menu">
    <span class="hamburger-line"></span>
    <span class="hamburger-line"></span>
    <span class="hamburger-line"></span>
</button>

<!-- Mobile Navigation -->
<nav class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-overlay"></div>
    <div class="mobile-nav-content">
        <div class="mobile-nav-header">
            <a href="<?php echo home_url('/'); ?>" class="mobile-logo">
                <div class="oneroyal-logo"></div>
            </a>
            <button class="mobile-nav-close" type="button" aria-label="Close navigation menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="mobile-nav-body">
            <!-- Trading Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>Trade</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item(localePath('/gold-silver-trading'), '/images/icons/header-icons/trade-icon-01.svg', 'Gold'); ?>
					<?php echo create_mobile_menu_item(localePath('/forex-trading'), '/images/icons/header-icons/trade-icon-02.svg', 'Forex'); ?>
					<?php echo create_mobile_menu_item(localePath('/oil-trading'), '/images/icons/header-icons/trade-icon-03.svg', 'Oil Trading'); ?>
					<?php echo create_mobile_menu_item(localePath('/indices-trading'), '/images/icons/header-icons/trade-icon-04.svg', 'Indices'); ?>
					<?php echo create_mobile_menu_item(localePath('/crypto-trading'), '/images/icons/header-icons/trade-icon-05.svg', 'Cryptocurrency'); ?>
					<?php echo create_mobile_menu_item(localePath('/shares-trading'), '/images/icons/header-icons/trade-icon-06.svg', 'Shares'); ?>
					<?php echo create_mobile_menu_item(localePath('/etfs-trading'), '/images/icons/header-icons/trade-icon-07.svg', 'ETFs'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading'), '/images/icons/header-icons/trade-icon-08.svg', 'Acuity AI'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/technical-analysis'), '/images/icons/header-icons/trade-icon-09.svg', 'Autochartist'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/signals'), '/images/icons/header-icons/trade-icon-10.svg', 'SignalX'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/assets'), '/images/icons/header-icons/trade-icon-11.svg', 'AssetIQ'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/action-news'), '/images/icons/header-icons/trade-icon-12.svg', 'Action News'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/calendar'), '/images/icons/header-icons/trade-icon-13.svg', 'Economic Calendar'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/market-scanner'), '/images/icons/header-icons/trade-icon-14.svg', 'Market Scanner'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading/daily-intel'), '/images/icons/header-icons/trade-icon-15.svg', 'Daily Intel'); ?>
                </div>
            </div>

            <!-- Accounts Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>Accounts</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item(localePath('/accounts'), '/images/icons/header-icons/accounts-icon-01.svg', 'Compare Accounts'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/classic'), '/images/icons/header-icons/accounts-icon-02.svg', 'Classic Accounts'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/ecn'), '/images/icons/header-icons/accounts-icon-03.svg', 'ECN Accounts'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/social-copy-trading'), '/images/icons/header-icons/accounts-icon-04.svg', 'Social & Copy Trading'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/prime'), '/images/icons/header-icons/accounts-icon-05.svg', 'Prime Accounts'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/swap-free'), '/images/icons/header-icons/accounts-icon-06.svg', 'Swap-Free Account'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/funding'), '/images/icons/header-icons/accounts-icon-07.svg', 'Funding Options'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/pamm-investing'), '/images/icons/header-icons/accounts-icon-08.svg', 'PAMM Investing'); ?>
					<?php echo create_mobile_menu_item(localePath('/accounts/risk-management'), '/images/icons/header-icons/accounts-icon-09.svg', 'Risk Management'); ?>
                </div>
            </div>

            <!-- Platforms Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>Platforms</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item(localePath('/compare-platforms'), '/images/icons/header-icons/platforms-icon-01.svg', 'Compare Platforms'); ?>
					<?php echo create_mobile_menu_item(localePath('/mt5-platform'), '/images/icons/header-icons/platforms-icon-02.png', 'MT5 Platform'); ?>
					<?php echo create_mobile_menu_item(localePath('/mt4-platform'), '/images/icons/header-icons/platforms-icon-03.png', 'MT4 Platform'); ?>
					<?php echo create_mobile_menu_item(localePath('/webtrader'), '/images/icons/header-icons/platforms-icon-04.png', 'orTrader'); ?>
<!-- 					<?php echo create_mobile_menu_item(localePath('/accelerator'), '/images/icons/header-icons/platforms-icon-05.png', 'Accelerator'); ?> -->
					<?php echo create_mobile_menu_item(localePath('/multiterminal'), '/images/icons/header-icons/platforms-icon-06.svg', 'MultiTerminal'); ?>
					<?php echo create_mobile_menu_item(localePath('/trading-app'), '/images/icons/header-icons/promotions-icon-06.svg', 'Trading App'); ?>
					<?php echo create_mobile_menu_item(localePath('/demo-account'), '/images/icons/header-icons/platforms-icon-07.svg', 'Demo Account'); ?>
					<?php echo create_mobile_menu_item(localePath('/metafx'), '/images/icons/header-icons/platforms-icon-08.svg', 'MetaFX'); ?>
					<?php echo create_mobile_menu_item(localePath('/vps-hosting'), '/images/icons/header-icons/platforms-icon-09.svg', 'VPS Hosting'); ?>
                </div>
            </div>
			
			 <!-- Partners Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>Partners</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item(localePath('/partners'), '/images/icons/header-icons/partners-icon-01.svg', 'Partner with OneRoyal'); ?>
					<?php echo create_mobile_menu_item(localePath('/partners/introducing-broker'), '/images/icons/header-icons/partners-icon-02.svg', 'Introducing Brokers'); ?>
					<?php echo create_mobile_menu_item(localePath('/partners/refer-a-friend'), '/images/icons/header-icons/partners-icon-03.svg', 'Refer a Friend'); ?>
					<?php echo create_mobile_menu_item(localePath('/partners/money-managers'), '/images/icons/header-icons/partners-icon-04.svg', 'Money Managers'); ?>
					<?php echo create_mobile_menu_item(localePath('/partners/oneprime'), '/images/icons/header-icons/partners-icon-05.svg', 'Partner with OnePrime'); ?>
                </div>
            </div>

            <!-- Promotions Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>Promotions</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
<!--                     <?php echo create_mobile_menu_item(localePath('/promotions'), '/images/icons/header-icons/promotions-icon-01.svg', 'OneRoyal Promotions'); ?> -->
<!-- 					<?php echo create_mobile_menu_item(localePath('/promotions/welcome-bonus'), '/images/icons/header-icons/promotions-icon-02.svg', 'Welcome Bonus'); ?> -->
					<?php echo create_mobile_menu_item(localePath('/promotions/100-bonus'), '/images/icons/header-icons/promotions-icon-03.svg', '100% Bonus'); ?>
					<?php echo create_mobile_menu_item(localePath('/ai-trading'), '/images/icons/header-icons/promotions-icon-04.svg', 'AI Tools'); ?>
<!-- 					<?php echo create_mobile_menu_item(localePath('/promotions/trading-contests'), '/images/icons/header-icons/promotions-icon-05.svg', 'Trading Contests'); ?> -->
					<?php echo create_mobile_menu_item(localePath('/trading-app'), '/images/icons/header-icons/promotions-icon-06.svg', 'Trading App'); ?>
					<?php echo create_mobile_menu_item('/faqs/how-does-dynamic-leverage-work', '/images/icons/header-icons/academy-icon-02.svg', 'Dynamic Leverage', true); ?>
					<?php echo create_mobile_menu_item('/', '/images/icons/header-icons/promotions-icon-07.svg', 'Academy'); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/events?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/promotions-icon-08.svg', 'OneRoyal Events', true); ?>
<!-- 					<?php echo create_mobile_menu_item(localePath('/accounts/loyalty-programme'), '/images/icons/header-icons/promotions-icon-09.svg', 'Loyalty Programme'); ?> -->
                </div>
            </div>

            <!-- Education Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>Academy</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item('/', '/images/icons/header-icons/academy-icon-01.svg', 'OneRoyal Academy', true); ?>
                    <?php echo create_mobile_menu_item('/getting-started', '/images/icons/header-icons/academy-icon-02.svg', 'Getting Started', true); ?>
                    <?php echo create_mobile_menu_item('/platforms', '/images/icons/header-icons/academy-icon-03.svg', 'Platform Guides', true); ?>
                    <?php echo create_mobile_menu_item('/trading-accounts', '/images/icons/header-icons/academy-icon-04.svg', 'Learn About Accounts', true); ?>
                    <?php echo create_mobile_menu_item('/learn-the-markets', '/images/icons/header-icons/academy-icon-05.svg', 'Learn the Markets', true); ?>
                    <?php echo create_mobile_menu_item('/webinars', '/images/icons/header-icons/academy-icon-06.svg', 'Webinars', true); ?>
                    <?php echo create_mobile_menu_item('/building-strategies', '/images/icons/header-icons/academy-icon-07.svg', 'Building Strategies', true); ?>
                    <?php echo create_mobile_menu_item('/understanding-indicators', '/images/icons/header-icons/academy-icon-08.svg', 'Understanding Indicators', true); ?>
                    <?php echo create_mobile_menu_item('/trading-eas', '/images/icons/header-icons/academy-icon-09.svg', 'Trading with EAs', true); ?>
                </div>
            </div>

            <!-- News Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>News</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-01.svg', 'OneRoyal News', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/live-stream?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-02.svg', 'OneRoyal Live', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/press-media?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-03.svg', 'Press & Media', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/trade-ideas?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-04.svg', 'Trade Ideas', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/daily-analysis?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-05.svg', 'Daily Analysis', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/market-analysis?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-06.svg', 'Market Analysis', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/economic-events?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-07.svg', 'Fundamental Events', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/markets-to-watch?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-08.svg', 'Markets to Watch', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/special-reports?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-09.svg', 'Special Reports', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/trading-conditions?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-10.svg', 'Trading Conditions', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/market-holidays?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-11.svg', 'Market Holidays', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/cfd-expiry-dates?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/news-icon-12.svg', 'CFD Expirations', true); ?>
                </div>
            </div>

            <!-- About Section -->
            <div class="mobile-menu-section">
                <button class="mobile-section-header" type="button">
                    <span>About</span>
                    <svg class="chevron" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="mobile-submenu">
                    <?php echo create_mobile_menu_item(localePath('/why-us'), '/images/icons/header-icons/about-icon-01.svg', 'Why OneRoyal'); ?>
                    <?php echo create_mobile_menu_item(localePath('/awards-honours'), '/images/icons/header-icons/about-icon-02.svg', 'Awards & Honours'); ?>
                    <?php echo create_mobile_menu_item(localePath('/licences'), '/images/icons/header-icons/about-icon-03.svg', 'Group Licences'); ?>
                    <?php echo create_mobile_menu_item(localePath('/documents'), '/images/icons/header-icons/about-icon-04.svg', 'Legal Documents'); ?>
                    <?php echo create_mobile_menu_item(localePath('/csr'), '/images/icons/header-icons/about-icon-05.svg', 'CSR Activities'); ?>
                    <?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '/careers?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/about-icon-06.svg', 'Careers Board'); ?>
					<?php echo create_mobile_menu_item('/', '/images/icons/header-icons/about-icon-07.svg', 'Education and Learning', true); ?>
					<?php echo create_mobile_menu_item('//oneroyal.news/' . getCurrentLocale() . '?set_lang=' . getCurrentLocale(), '/images/icons/header-icons/about-icon-08.svg', 'News and Updates', true); ?>
                    <?php echo create_mobile_menu_item(localePath('/contact-us'), '/images/icons/header-icons/about-icon-09.svg', 'Contact Us'); ?>
                </div>
            </div>

        </div>

        <!-- Mobile Navigation Footer -->
        <div class="mobile-nav-footer">
            <div class="mobile-footer-buttons">
               <a href="https://vc.cabinet.oneroyal.com/login?sl=1" class="btn btn-tertiary btn-sm btn-plain no-icon">Log In</a>
                <a href="<?php echo localePath('/open-account/sign-up'); ?>" class="btn btn-primary btn-sm btn-plain no-icon">Sign Up</a>
                <a href="/faqs" class="header-btn-faq mobile-faq-btn"></a>
            </div>
        </div>
    </div>
</nav>

<script>
jQuery(document).ready(function($) {
    const $mobileMenuToggle = $('.mobile-menu-toggle');
    const $mobileNav = $('#mobileNav');
    const $mobileNavClose = $('.mobile-nav-close');
    const $mobileNavOverlay = $('.mobile-nav-overlay');
    const $body = $('body');

    function openMobileMenu() {
        $mobileNav.addClass('active');
        $body.addClass('mobile-menu-open');
        $mobileMenuToggle.addClass('active');
        
        setTimeout(() => {
            $mobileMenuToggle.find('.hamburger-line:nth-child(1)').css('transform', 'rotate(45deg) translate(5px, 5px)');
            $mobileMenuToggle.find('.hamburger-line:nth-child(2)').css('opacity', '0');
            $mobileMenuToggle.find('.hamburger-line:nth-child(3)').css('transform', 'rotate(-45deg) translate(7px, -6px)');
        }, 100);
    }

    function closeMobileMenu() {
        $mobileNav.removeClass('active');
        $body.removeClass('mobile-menu-open');
        $mobileMenuToggle.removeClass('active');
        
        $mobileMenuToggle.find('.hamburger-line').css({
            'transform': 'none',
            'opacity': '1'
        });
        
        $('.mobile-menu-section').removeClass('active');
        $('.mobile-submenu').slideUp(200);
    }

    $mobileMenuToggle.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if ($mobileNav.hasClass('active')) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    });

    $mobileNavClose.on('click', closeMobileMenu);
    $mobileNavOverlay.on('click', closeMobileMenu);

    $('.mobile-section-header').on('click', function() {
        const $section = $(this).closest('.mobile-menu-section');
        const $submenu = $section.find('.mobile-submenu');
        const $chevron = $(this).find('.chevron');
        
        if ($section.hasClass('active')) {
            $section.removeClass('active');
            $submenu.slideUp(200);
            $chevron.css('transform', 'rotate(0deg)');
        } else {
            $('.mobile-menu-section').removeClass('active');
            $('.mobile-submenu').slideUp(200);
            $('.mobile-section-header .chevron').css('transform', 'rotate(0deg)');
            
            $section.addClass('active');
            $submenu.slideDown(200);
            $chevron.css('transform', 'rotate(180deg)');
        }
    });

    $('.mobile-submenu-item').on('click', function() {
        setTimeout(closeMobileMenu, 100);
    });

    $(window).on('resize', function() {
        if ($(window).width() > 1200) {
            closeMobileMenu();
        }
    });

    $mobileNav.on('touchmove', function(e) {
		if ($body.hasClass('mobile-menu-open') && !$(e.target).closest('.mobile-nav-body').length) {
			e.preventDefault();
		}
	});
});
</script> 