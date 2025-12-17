<header>
    <article>
        <section>
            <nav class="megamenu">
                <a href="<?php echo localePath('/'); ?>" class="oneroyal-logo"></a>
				
				 <!-- Include Mobile Header -->
                <?php get_template_part('template-parts/mobile-header'); ?>
				
                <ul class="menu desktop-menu">
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">Trade</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
									<a href="<?php echo localePath('/gold-silver-trading'); ?>" class="<?php echo ($targetUrl === 'gold-silver-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-01.svg" alt="Gold" class="menu-icon">
                                            Gold
                                        </h3>
                                        <p class="t-14 fw-400">Trade gold CFDs with low spreads, high liquidity, and trusted expertise.</p>
                                    </a>
                                    <a href="<?php echo localePath('/forex-trading'); ?>" class="<?php echo ($targetUrl === 'forex-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-02.svg" alt="Forex" class="menu-icon">
                                            Forex
                                            <span class="badge-new br-xxxl">New</span>
                                        </h3>
                                        <p class="t-14 fw-400">Trade 60+ currency pairs with competitive spreads and MT4/MT5 access.</p>
                                    </a>
                                    <a href="<?php echo localePath('/oil-trading'); ?>" class="<?php echo ($targetUrl === 'oil-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-03.svg" alt="Oil Trading" class="menu-icon">
                                            Oil Trading
                                        </h3>
                                        <p class="t-14 fw-400">Access global oil markets with competitive spreads and advanced trading tools.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/indices-trading'); ?>" class="<?php echo ($targetUrl === 'indices-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-04.svg" alt="Indices" class="menu-icon">
                                            Indices
                                        </h3>
                                        <p class="t-14 fw-400">Trade top indices like NASDAQ, Dow Jones, and DAX with OneRoyal.</p>
                                    </a>
                                    <a href="<?php echo localePath('/crypto-trading'); ?>" class="<?php echo ($targetUrl === 'crypto-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-05.svg" alt="Crypto" class="menu-icon">
                                            Cryptocurrency
                                        </h3>
                                        <p class="t-14 fw-400">Trade Bitcoin and top cryptocurrencies 24/7 on a secure, regulated platform.</p>
                                    </a>
                                    <a href="<?php echo localePath('/shares-trading'); ?>" class="<?php echo ($targetUrl === 'shares-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-06.svg" alt="Shares" class="menu-icon">
                                            Shares
                                        </h3>
                                        <p class="t-14 fw-400">Access global equity markets with competitive spreads and MT4/MT5 platforms.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/etfs-trading'); ?>" class="<?php echo ($targetUrl === 'etfs-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                             <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-07.svg" alt="ETFs" class="menu-icon">
                                            ETFs
                                        </h3>
                                        <p class="t-14 fw-400">Diversify your portfolio by trading ETFs on trusted MT4 and MT5 platforms.</p>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading'); ?>" class="<?php echo ($targetUrl === 'ai-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-08.svg" alt="AI Tools" class="menu-icon">
                                            Acuity AI
                                        </h3>
                                        <p class="t-14 fw-400">Enhance your trading strategies with cutting-edge AI tools from OneRoyal.</p>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading/technical-analysis'); ?>" class="<?php echo ($targetUrl === 'ai-trading/technical-analysis') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-09.svg" alt="Technical Analysis" class="menu-icon">
                                            Autochartist
                                        </h3>
                                        <p class="t-14 fw-400">Leverage Autochartist's automated technical analysis tools for real-time market insights and trends.</p>
                                    </a>
                                </div>
                                <div class="submenu-column last-column">
                                    <a href="<?php echo localePath('/ai-trading/signalx'); ?>" class="<?php echo ($targetUrl === 'ai-trading/signalx') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-10.svg" alt="SignalX" class="menu-icon">
                                            SignalX
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading/assets'); ?>" class="<?php echo ($targetUrl === 'ai-trading/assets') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-11.svg" alt="AssetIQ" class="menu-icon">
                                            AssetIQ
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading/action-news'); ?>" class="<?php echo ($targetUrl === 'ai-trading/action-news') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-12.svg" alt="Action News" class="menu-icon">
                                            Action News
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading/calendar'); ?>" class="<?php echo ($targetUrl === 'ai-trading/calendar') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-13.svg" alt="Economic Calendar" class="menu-icon">
                                            Economic Calendar
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading/market-scanner'); ?>" class="<?php echo ($targetUrl === 'ai-trading/market-scanner') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-14.svg" alt="Market Scanner" class="menu-icon">
                                            Market Scanner
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/ai-trading/daily-intel'); ?>" class="<?php echo ($targetUrl === 'ai-trading/daily-intel') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/trade-icon-15.svg" alt="Daily Intel" class="menu-icon">
                                            Daily Intel
                                        </h3>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">Accounts</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/accounts'); ?>" class="<?php echo ($targetUrl === 'accounts') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-01.svg" alt="Compare Accounts" class="menu-icon">
                                            Compare Accounts
                                        </h3>
                                        <p class="t-14 fw-400">Compare OneRoyal's trading accounts and find the perfect fit for your style.</p>
                                    </a>
                                    <a href="<?php echo localePath('/accounts/classic'); ?>" class="<?php echo ($targetUrl === 'accounts/classic') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-02.svg" alt="Classic Accounts" class="menu-icon">
                                            Classic Accounts
                                        </h3>
                                        <p class="t-14 fw-400">Start easily with low spreads and MT4/MT5 access on our Zero commission account.</p>
                                    </a>
                                    <a href="<?php echo localePath('/accounts/ecn'); ?>" class="<?php echo ($targetUrl === 'accounts/ecn') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-03.svg" alt="ECN Accounts" class="menu-icon">
                                            ECN Accounts
                                        </h3>
                                        <p class="t-14 fw-400">Trade currency pairs on the global forex market with competitive conditions.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/accounts/social-copy-trading'); ?>" class="<?php echo ($targetUrl === 'accounts/social-copy-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-04.svg" alt="Social & Copy Trading" class="menu-icon">
                                            Social & Copy Trading
                                        </h3>
                                        <p class="t-14 fw-400">Easily copy top traders' strategies and trade smarter with OneRoyal's platform.</p>
                                    </a>
									<a href="<?php echo localePath('/accounts/prime'); ?>" class="<?php echo ($targetUrl === 'accounts/ecn') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-05.svg" alt="Prime Accounts" class="menu-icon">
                                            Prime Accounts
                                        </h3>
                                        <p class="t-14 fw-400">Professional-grade trading with best pricing and execution. VIP performance.</p>
                                    </a>
                                    <a href="<?php echo localePath('/accounts/swap-free'); ?>" class="<?php echo ($targetUrl === 'accounts/swap-free') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-06.svg" alt="Swap-Free Account" class="menu-icon">
                                            Swap-Free Account
                                        </h3>
                                        <p class="t-14 fw-400">Trade forex and CFDs without overnight interest charges, for Muslim traders.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/accounts/funding'); ?>" class="<?php echo ($targetUrl === 'accounts/funding') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-07.svg" alt="Funding Options" class="menu-icon">
                                            Funding Options
                                        </h3>
                                        <p class="t-14 fw-400">Manage deposits, withdrawals, and wallets easily with secure payment options.</p>
                                    </a>
                                    <a href="<?php echo localePath('/accounts/pamm-investing'); ?>" class="<?php echo ($targetUrl === 'accounts/pamm-investing') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-08.svg" alt="PAMM Investing" class="menu-icon">
                                            PAMM Investing
                                        </h3>
                                        <p class="t-14 fw-400">Invest with skilled PAMM leaders and track real-time performance transparently.</p>
                                    </a>
                                    <a href="<?php echo localePath('/accounts/risk-management'); ?>" class="<?php echo ($targetUrl === 'accounts/risk-management') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/accounts-icon-09.svg" alt="Risk Management" class="menu-icon">
                                            Risk Management
                                        </h3>
                                        <p class="t-14 fw-400">Monitor exposure and volatility with real-time alerts and peace of mind.</p>
                                    </a>
                                </div>
                                <div class="submenu-column media-column">
									<a href="/faqs/how-does-dynamic-leverage-work" class="<?php echo ( is_single(493) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/header-card-dynamic.webp" alt="Accounts" class="menu-icon">
										<div class="media-column-content">
											<h3 class="t-18 fw-600">Dynamic Leverage</h3>
											<p class="t-16 fw-400">OneRoyal uses dynamic leverage for various financial instruments to maximise your trading potential.</p>
										</div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">Platforms</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/compare-platforms'); ?>" class="<?php echo ($targetUrl === 'compare-platforms') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-01.svg" alt="Compare Platforms" class="menu-icon">
                                            Compare Platforms
                                        </h3>
                                        <p class="t-14 fw-400">Compare MT4, MT5, orTrader and more to find your ideal trading platform.</p>
                                    </a>
                                    <a href="<?php echo localePath('/platforms/mt5-platform'); ?>" class="<?php echo ($targetUrl === 'platforms/mt5-platform') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-02.png" alt="MT5" class="menu-icon">
                                            MT5
                                        </h3>
                                        <p class="t-14 fw-400">Trade forex, indices, and commodities on MT5 with powerful tools and fast execution.</p>
                                    </a>
                                    <a href="<?php echo localePath('/mt4-platform'); ?>" class="<?php echo ($targetUrl === 'mt4-platform') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-03.png" alt="MT4" class="menu-icon">
                                            MT4
                                        </h3>
                                        <p class="t-14 fw-400">Access MT4 on web, mobile, and desktop for flexible and powerful trading anywhere.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/webtrader'); ?>" class="<?php echo ($targetUrl === 'webtrader') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-04.png" alt="orTrader" class="menu-icon">
                                            orTrader
                                        </h3>
                                        <p class="t-14 fw-400">Trade currency pairs on the global forex market with competitive conditions.</p>
                                    </a>
<!--                                     <a href="<?php echo localePath('/accelerator'); ?>" class="<?php echo ($targetUrl === 'accelerator') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-05.png" alt="MT4 Accelerator" class="menu-icon">
                                            MT4 Accelerator
                                        </h3>
                                        <p class="t-14 fw-400">Boost your MT4 performance with trade management tools, analysis, and custom indicators.</p>
                                    </a> -->
                                    <a href="<?php echo localePath('/multiterminal'); ?>" class="<?php echo ($targetUrl === 'multiterminal') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-06.svg" alt="Multiterminal" class="menu-icon">
                                            MultiTerminal
                                        </h3>
                                        <p class="t-14 fw-400">Money Managers: trade multiple accounts simultaneously.</p>
                                    </a>
									<a href="<?php echo localePath('/trading-app'); ?>" class="<?php echo ($targetUrl === 'trading-app') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-06.svg" alt="Trading App" class="menu-icon">
                                            Trading App
                                        </h3>
                                        <p class="t-14 fw-400">Use our promotions on the go! Dedicated mobile device trading application.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/demo-account'); ?>" class="<?php echo ($targetUrl === 'demo-account') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-07.svg" alt="Demo Account" class="menu-icon">
                                            Demo Account
                                        </h3>
                                        <p class="t-14 fw-400">Practice forex trading risk-free with a real-market demo account experience.</p>
                                    </a>
                                    <a href="<?php echo localePath('/metafx'); ?>" class="<?php echo ($targetUrl === 'metafx') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-08.svg" alt="MetaFX" class="menu-icon">
                                            MetaFX
                                        </h3>
                                        <p class="t-14 fw-400">Manage client accounts easily with MetaFX's multi-account trading and allocation tools.</p>
                                    </a>
                                    <a href="<?php echo localePath('/vps-hosting'); ?>" class="<?php echo ($targetUrl === 'vps-hosting') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/platforms-icon-09.svg" alt="VPS Hosting" class="menu-icon">
                                            VPS Hosting
                                        </h3>
                                        <p class="t-14 fw-400">Secure uninterrupted trading with professional grade low-latency VPS hosting.</p>
                                    </a>
                                </div>
                                <div class="submenu-column media-column">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/header-card-platforms.webp" alt="Platforms" class="menu-icon">
                                    <div class="media-column-content">
                                        <h3 class="t-18 fw-600">VPS Hosting</h3>
                                        <p class="t-16 fw-400">Our product is the ultimate tool for simplifying your work life and increasing efficiency.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
					<li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">Partners</a>
                        <div class="submenu">
                            <div class="submenu-columns flex-column">
                                <div class="submenu-column last-column single-column">
                                    <a href="<?php echo localePath('/partners'); ?>" class="<?php echo ($targetUrl === 'partners') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/partners-icon-01.svg" alt="Partner with OneRoyal" class="menu-icon">
                                            Partner with OneRoyal
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/partners/introducing-broker'); ?>" class="<?php echo ($targetUrl === 'introducing-broker') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                             <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/partners-icon-02.svg" alt="Introducing Brokers" class="menu-icon">
                                            Introducing Brokers
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/partners/refer-a-friend'); ?>" class="<?php echo ($targetUrl === 'refer-a-friend') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/partners-icon-03.svg" alt="Refer a Friend" class="menu-icon">
                                            Refer a Friend
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/partners/money-managers'); ?>" class="<?php echo ($targetUrl === 'money-makers') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/partners-icon-04.svg" alt="Money Managers" class="menu-icon">
                                            Money Managers
                                        </h3>
                                    </a>
                                    <a href="<?php echo localePath('/partners/oneprime'); ?>" class="<?php echo ($targetUrl === 'oneprime') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/partners-icon-05.svg" alt="Partner with OnePrime" class="menu-icon">
                                            Partner with OnePrime
                                        </h3>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">Promotions</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
<!-- 									<a href="<?php echo localePath('/promotions'); ?>" class="<?php echo ($targetUrl === 'promotions') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-01.svg" alt="OneRoyal Promotions" class="menu-icon">
                                            OneRoyal Promotions
                                        </h3>
                                        <p class="t-14 fw-400">Access bonuses, trading contests, and exclusive rewards to boost your trading journey.</p>
                                    </a> -->
<!--                                     <a href="<?php echo localePath('/promotions/welcome-bonus'); ?>" class="<?php echo ($targetUrl === 'promotions/welcome-bonus') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                           <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-02.svg" alt="Welcome Bonus" class="menu-icon">
                                            Welcome Bonus
                                        </h3>
                                        <p class="t-14 fw-400">Start trading risk-free with OneRoyal’s $50 no deposit bonus for new clients.</p>
                                    </a> -->
                                    <a href="<?php echo localePath('/promotions/100-bonus'); ?>" class="<?php echo ($targetUrl === 'promotions/100-bonus') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                           <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-03.svg" alt="100% Deposit Bonus" class="menu-icon">
                                            100% Deposit Bonus
                                        </h3>
                                        <p class="t-14 fw-400">Double your deposit up to $5,000 to expand your trading potential with our 100% bonus offer.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/ai-trading'); ?>" class="<?php echo ($targetUrl === 'ai-trading') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                           <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-04.svg" alt="AI Tools" class="menu-icon">
                                            AI Tools
                                        </h3>
                                        <p class="t-14 fw-400">Enhance your trading strategies with cutting-edge AI tools from OneRoyal.</p>
                                    </a>
<!-- 									 <a href="<?php echo localePath('/promotions/trading-contests'); ?>" class="<?php echo ($targetUrl === 'promotions/trading-contests') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-05.svg" alt="Trading Contests" class="menu-icon">
                                            Trading Contests
                                        </h3>
                                        <p class="t-14 fw-400">Compete for prizes in OneRoyal's trading contests and climb the leaderboard.</p>
                                    </a> -->
										<a href="/faqs/how-does-dynamic-leverage-work" class="<?php echo ( is_single(493) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-02.svg" alt="Dynamic Leverage" class="menu-icon">
                                            Dynamic Leverage
                                        </h3>
                                        <p class="t-14 fw-400">OneRoyal uses dynamic leverage for various financial instruments to maximise your trading potential.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="/" class="<?php echo ( is_page(16) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-07.svg" alt="Academy" class="menu-icon">
                                            Academy
                                        </h3>
                                        <p class="t-14 fw-400">Learn to trade with OneRoyal. Our Academy is packed with tips, guides and courses to get your started.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/events?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(321) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-08.svg" alt="OneRoyal Events" class="menu-icon">
                                            OneRoyal Events
                                        </h3>
                                        <p class="t-14 fw-400">Visit OneRoyal at Expos, seminars and other events to unlock special offers.</p>
                                    </a>
<!--                                     <a href="<?php echo localePath('/accounts/loyalty-programme'); ?>" class="<?php echo ($targetUrl === 'accounts/loyalty-programme') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/promotions-icon-09.svg" alt="Loyalty Programme" class="menu-icon">
                                            Loyalty Programme
                                        </h3>
                                        <p class="t-14 fw-400">Build your points as an active member of the OneRoyal trading community. Points mean prizes!</p>
                                    </a> -->
                                </div>
                                <div class="submenu-column media-column">
									<a href="<?php echo localePath('/ai-trading/signals'); ?>" class="<?php echo ($targetUrl === 'promotions') ? 'current submenu-item' : 'submenu-item'; ?>">
                                     	<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/header-card-promotions.webp" alt="Promotions" class="menu-icon">
										<div class="media-column-content">
											<h3 class="t-18 fw-600">FREE Acces to AI Signals</h3>
											<p class="t-16 fw-400">Access AI driven signals across a range of instruments. Easy to apply and execute the trade ideas.</p>
										</div>
									</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">Academy</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
									<a href="/" class="<?php echo ( is_page(16) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-01.svg" alt="OneRoyal Academy" class="menu-icon">
                                            OneRoyal Academy
                                        </h3>
                                        <p class="t-14 fw-400">Explore trading courses, tutorials, and educational resources.</p>
                                    </a>
									<a href="/getting-started" class="<?php echo ( is_page(20) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-02.svg" alt="Getting Started" class="menu-icon">
                                            Getting Started
                                        </h3>
                                        <p class="t-14 fw-400">Learn how to open your account, fund and begin your trading and investment journey.</p>
                                    </a>
									<a href="/platforms" class="<?php echo ( is_page(22) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-03.svg" alt="Platform Guides" class="menu-icon">
                                            Platform Guides
                                        </h3>
                                        <p class="t-14 fw-400">Master MT4, MT5, and advanced trading tools.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
									<a href="/trading-accounts" class="<?php echo ( is_page(24) ) ? 'current submenu-item' : 'submenu-item'; ?>">	
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-04.svg" alt="Learn About Accounts" class="menu-icon">
                                            Learn About Accounts
                                        </h3>
                                        <p class="t-14 fw-400">Understand the account types, leverage and margin, to passwords and settings.</p>
                                    </a>
									<a href="/learn-the-markets" class="<?php echo ( is_page(26) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-05.svg" alt="Learn the Markets" class="menu-icon">
                                            Learn the Markets
                                        </h3>
                                        <p class="t-14 fw-400">Grasp how to trade Forex, Stocks, Indices, and Crypto.</p>
                                    </a>
									<a href="/webinars" class="<?php echo ( is_page(18) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-06.svg" alt="Webinars" class="menu-icon">
                                            Webinars
                                        </h3>
                                        <p class="t-14 fw-400">Join expert-led webinars and watch recordings.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
									<a href="/building-strategies" class="<?php echo ( is_page(30) ) ? 'current submenu-item' : 'submenu-item'; ?>">	
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-07.svg" alt="Build Strategies" class="menu-icon">
                                            Build Strategies
                                        </h3>
                                        <p class="t-14 fw-400">Start with basic strategies and indicators.</p>
                                    </a>
									<a href="/understanding-indicators" class="<?php echo ( is_page(32) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-08.svg" alt="Understanding Indicators" class="menu-icon">
                                            Understanding Indicators
                                        </h3>
                                        <p class="t-14 fw-400">Master MACD, RSI, moving averages, and much more.</p>
                                    </a>
									<a href="/trading-eas" class="<?php echo ( is_page(34) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/academy-icon-09.svg" alt="Trading with EAs" class="menu-icon">
                                            Trading with EAs
                                        </h3>
                                        <p class="t-14 fw-400">Automate your trades with custom strategies.</p>
                                    </a>
                                </div>
                                <div class="submenu-column media-column">
                                    <a href="<?php echo localePath('/accounts/pamm-investing'); ?>" class="<?php echo ($targetUrl === 'accounts/pamm-investing') ? 'current submenu-item' : 'submenu-item'; ?>">
                                    	<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/header-card-academy.webp" alt="Academy" class="menu-icon">
										<div class="media-column-content">
											<h3 class="t-18 fw-600">How to Invest with PAMM</h3>
											<p class="t-16 fw-400">Use forex PAMM investing to allow an expert to trade on your behalf. Learn how to set this up.</p>
										</div>
									</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">News</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(22247) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-01.svg" alt="OneRoyal News" class="menu-icon">
                                            OneRoyal News
                                        </h3>
                                        <p class="t-14 fw-400">Company news and announcments, trade ideas, daily reports, and expert insights.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/live-stream?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(22694) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                             <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-02.svg" alt="OneRoyal Live" class="menu-icon">
                                            OneRoyal Live
                                        </h3>
                                        <p class="t-14 fw-400">Catch our market analysts live, with daily market news and updates on your preferred social channel.</p>
                                    </a>
									<a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/press-media?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(57) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-03.svg" alt="Press and Media" class="menu-icon">
                                            Press and Media
                                        </h3>
                                        <p class="t-14 fw-400">Read all official communications related to OneRoyal.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/trade-ideas?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(329) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-04.svg" alt="Trade Ideas" class="menu-icon">
                                            Trade Ideas
                                        </h3>
                                        <p class="t-14 fw-400">Explore expert strategies and market trend analysis.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/daily-analysis?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(304) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                           <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-05.svg" alt="Daily Analysis" class="menu-icon">
                                            Daily Analysis
                                        </h3>
                                        <p class="t-14 fw-400">Get chart patterns, signals, and market insights.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/market-analysis?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(337) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-06.svg" alt="Market Analysis" class="menu-icon">
                                            Market Analysis
                                        </h3>
                                        <p class="t-14 fw-400">Review key events and plan your trading strategy.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/economic-events?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ($targetUrl === 'economic-events') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-07.svg" alt="Fundamental Events" class="menu-icon">
                                            Fundamental Events
                                        </h3>
                                        <p class="t-14 fw-400">Track market-moving events with expert commentary.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/markets-to-watch?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(359) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-08.svg" alt="Markets to Watch" class="menu-icon">
                                            Markets to Watch
                                        </h3>
                                        <p class="t-14 fw-400">Understand key events like NFP, FOMC, and inflation.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/special-reports?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(367) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-09.svg" alt="Special Reports" class="menu-icon">
                                            Special Reports
                                        </h3>
                                        <p class="t-14 fw-400">Dive deeper into stocks, markets, and trends.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/trading-conditions?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(345) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-10.svg" alt="Trading Conditions" class="menu-icon">
                                            Trading Conditions
                                        </h3>
                                        <p class="t-14 fw-400">Stay informed on holidays, expiries, and changes.</p>
                                    </a>
                                    <a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/market-holidays?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(312) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-11.svg" alt="Market Holidays" class="menu-icon">
                                            Market Holidays
                                        </h3>
                                        <p class="t-14 fw-400">Check trading hours during global public holidays.</p>
                                    </a>
									<a href="//oneroyal.news/<?php echo getCurrentLocale(); ?>/cfd-expiry-dates?set_lang=<?php echo getCurrentLocale(); ?>" class="<?php echo ( is_page(248) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/news-icon-12.svg" alt="CFD Expirations" class="menu-icon">
                                            CFD Expirations
                                        </h3>
                                        <p class="t-14 fw-400">Track expiry schedules for commodities and indices.</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-item-title t-16 fw-500">About Us</a>
                        <div class="submenu">
                            <div class="submenu-columns">
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/why-us'); ?>" class="<?php echo ($targetUrl === 'why-us') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-01.svg" alt="Why OneRoyal" class="menu-icon">
                                            Why OneRoyal
                                        </h3>
                                        <p class="t-14 fw-400">Learn about the OneRoyal 20+ years story, journey and mission.</p>
                                    </a>
                                    <a href="<?php echo localePath('/awards-honours'); ?>" class="<?php echo ($targetUrl === 'awards-honours') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-02.svg" alt="Awards & Honours" class="menu-icon">
                                            Awards & Honours
                                        </h3>
                                        <p class="t-14 fw-400">Explore the awards that highlight our commitment to excellence in trading</p>
                                    </a>
                                    <a href="<?php echo localePath('/licences'); ?>" class="<?php echo ($targetUrl === 'licences') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-03.svg" alt="Group Licenses" class="menu-icon">
                                            Group Licenses
                                        </h3>
                                        <p class="t-14 fw-400">Learn about our regulatory compliance and licenses in key global markets.</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="<?php echo localePath('/documents'); ?>" class="<?php echo ($targetUrl === 'documents') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-04.svg" alt="Legal Documents" class="menu-icon">
                                            Legal Documents
                                        </h3>
                                        <p class="t-14 fw-400">Access all legal and regulatory documents for full transparency and compliance.</p>
                                    </a>
                                    <a href="<?php echo localePath('/csr'); ?>" class="<?php echo ($targetUrl === 'csr') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-05.svg" alt="CSR Activities" class="menu-icon">
                                            CSR Activities
                                        </h3>
                                        <p class="t-14 fw-400">Learn how OneRoyal is making a positive impact on communities worldwide.</p>
                                    </a>
                                    <a href="//oneroyal.news/careers" class="<?php echo ( is_page(22698) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                             <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-06.svg" alt="Careers Board" class="menu-icon">
                                            Careers Board
                                        </h3>
                                        <p class="t-14 fw-400">Join our innovative team and shape the future of forex trading with us</p>
                                    </a>
                                </div>
                                <div class="submenu-column">
                                    <a href="/" class="<?php echo ( is_page(16) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-07.svg" alt="Education and Learning" class="menu-icon">
                                            Education and Learning
                                        </h3>
                                        <p class="t-14 fw-400">OneRoyal is dedicated to developing better traders. Learn the markets with our Academy.</p>
                                    </a>
                                    <a href="//oneroyal.news/" class="<?php echo ( is_page(22247) ) ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-08.svg" alt="News and Updates" class="menu-icon">
                                            News and Updates
                                        </h3>
                                        <p class="t-14 fw-400">Trade currency pairs on the global forex market with competitive conditions.</p>
                                    </a>
                                    <a href="<?php echo localePath('/contact-us'); ?>" class="<?php echo ($targetUrl === 'contact-us') ? 'current submenu-item' : 'submenu-item'; ?>">
                                        <h3 class="t-16 fw-500">
                                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/about-icon-09.svg" alt="Contact Us" class="menu-icon">
                                            Contact Us
                                        </h3>
                                        <p class="t-14 fw-400">Get round-the-clock assistance for any inquiries or account-related questions.</p>
                                    </a>
                                </div>
                                <div class="submenu-column media-column">
									<a href="<?php echo localePath('/diego-forlan'); ?>" class="<?php echo ($targetUrl === 'diego-forlan') ? 'current submenu-item' : 'submenu-item'; ?>">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/header-icons/header-card-about.webp" alt="About" class="menu-icon">
										<div class="media-column-content">
											<h3 class="t-18 fw-600">Brand Ambassador Diego Forlan</h3>
											<p class="t-16 fw-400">Our product is the ultimate tool for simplifying your work life and increasing efficiency.</p>
										</div>
									</a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <div class="btns">
                    <a href="https://vc.cabinet.oneroyal.com/login?sl=1" class="btn btn-tertiary btn-sm btn-plain no-icon">Log in</a>
                    <a href="<?php echo localePath('/open-account/sign-up'); ?>" class="btn btn-primary btn-sm btn-plain no-icon">Sign up</a>
                    <a href="#" id="lang-switcher-toggle" class="df"></a>
					<?php echo do_shortcode(' [language-switcher]'); ?>
                    <a href="/faqs" class="header-btn-faq"></a>
					<a id="theme-toggle" href=""></a>
                </div>
            </nav>
        </section>
    </article>
</header>