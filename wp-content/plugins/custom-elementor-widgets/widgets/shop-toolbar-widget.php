<?php
/**
 * Widget: Shop Toolbar — SkinForge v9
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Shop_Toolbar_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'shop_toolbar_widget'; }
    public function get_title()      { return 'Shop: Toolbar'; }
    public function get_icon()       { return 'eicon-search'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', [
            'label' => 'Toolbar Settings',
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'show_search',        [ 'label' => 'Show Search',                   'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ]);
        $this->add_control( 'search_placeholder', [ 'label' => 'Search placeholder',             'type' => \Elementor\Controls_Manager::TEXT,     'default' => 'Search skins, weapons…', 'condition' => ['show_search'=>'yes'] ]);
        $this->add_control( 'show_sort',          [ 'label' => 'Show Sort dropdown',             'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ]);
        $this->add_control( 'show_count',         [ 'label' => 'Show Results count',             'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ]);
        $this->add_control( 'show_filter_btn',    [ 'label' => 'Show Filters button (mobile)',   'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ]);
        $this->add_control( 'show_chips',         [ 'label' => 'Show Quick Filter Chips',        'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ]);

        $this->add_control( 'grid_id', [
            'label'       => 'Grid ID',
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'sfShopGrid',
            'description' => 'Должен совпадать с Grid ID виджета Shop Grid',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $s            = $this->get_settings_for_display();
        $show_search  = 'yes' === $s['show_search'];
        $show_sort    = 'yes' === $s['show_sort'];
        $show_count   = 'yes' === $s['show_count'];
        $show_filter  = 'yes' === $s['show_filter_btn'];
        $show_chips   = 'yes' === $s['show_chips'];
        $grid_id      = esc_js( $s['grid_id'] ?: 'sfShopGrid' );
        $widget_id    = esc_attr( $this->get_id() );
        $placeholder  = esc_attr( $s['search_placeholder'] ?: 'Search skins, weapons…' );
        $total        = (int) ( wp_count_posts('product')->publish ?? 0 );
        ?>

        <div class="shop-toolbar" id="sfToolbar-<?php echo $widget_id; ?>">

            <?php if ( $show_search ) : ?>
            <div class="shop-search">
                <input class="shop-search__input" type="text" id="sfSearchInput-<?php echo $widget_id; ?>" placeholder="<?php echo $placeholder; ?>" autocomplete="off">
                <svg class="shop-search__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <div class="shop-search__suggestions" id="sfSuggestions-<?php echo $widget_id; ?>"></div>
            </div>
            <?php endif; ?>

            <?php if ( $show_filter ) : ?>
            <button class="shop-filter-toggle" id="sfFilterToggle-<?php echo $widget_id; ?>" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="20" y2="12"/><line x1="12" y1="18" x2="20" y2="18"/></svg>
                Filters
                <span class="shop-filter-toggle__badge" id="sfFilterBadge-<?php echo $widget_id; ?>">0</span>
            </button>
            <?php endif; ?>

            <?php if ( $show_count ) : ?>
            <span class="shop-toolbar__count" id="sfCount-<?php echo $widget_id; ?>"><?php echo $total; ?> items</span>
            <?php endif; ?>

            <?php if ( $show_sort ) : ?>
            <div class="shop-sort">
                <label class="shop-sort__label" for="sfSort-<?php echo $widget_id; ?>">Sort:</label>
                <select class="shop-sort__select" id="sfSort-<?php echo $widget_id; ?>">
                    <option value="popular">Most Popular</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="new">Newest First</option>
                    <option value="discount">Biggest Discount</option>
                </select>
            </div>
            <?php endif; ?>

        </div>

        <?php if ( $show_chips ) : ?>
        <div class="shop-quick-filters" id="sfChips-<?php echo $widget_id; ?>" role="group">
            <button class="shop-chip" type="button" data-quick="trending"><span class="shop-chip__dot" style="background:#f59e0b"></span>Trending</button>
            <button class="shop-chip" type="button" data-quick="sale"><span class="shop-chip__dot" style="background:#f15d09"></span>Best Deals</button>
            <button class="shop-chip" type="button" data-quick="under100"><span class="shop-chip__dot" style="background:#5E98D9"></span>Under $100</button>
            <button class="shop-chip" type="button" data-quick="rare"><span class="shop-chip__dot" style="background:#8847FF"></span>Rare &amp; Above</button>
        </div>
        <?php endif; ?>

        <style>
        .shop-chip--active {
            background: rgba(153, 238, 45, 0.1);
            border-color: rgba(153, 238, 45, 0.32);
            color: var(--c-green);
        }
        </style>

        <script>
(function() {
    var wid     = '<?php echo esc_js($widget_id); ?>';
    var gridId  = '<?php echo esc_js($grid_id); ?>';

    // ── Защита от двойной инициализации ──────────────────────
    var toolbarKey = 'sfToolbarInit_' + wid;
    if (window[toolbarKey]) return;
    window[toolbarKey] = true;

    var searchEl  = document.getElementById('sfSearchInput-'  + wid);
    var sortEl    = document.getElementById('sfSort-'         + wid);
    var chipsWrap = document.getElementById('sfChips-'        + wid);
    var badgeEl   = document.getElementById('sfFilterBadge-'  + wid);
    var countEl   = document.getElementById('sfCount-'        + wid);

    window.SFShop = window.SFShop || {};
    if (!window.SFShop.quickFilters) window.SFShop.quickFilters = {};
    if (!window.SFShop.search)       window.SFShop.search = '';
    if (!window.SFShop.sort)         window.SFShop.sort   = 'popular';

    // ── Отправка события на grid ──────────────────────────────
    function sendFilter() {
        document.dispatchEvent(new CustomEvent('sf:filter', {
            detail: {
                source:  'toolbar',
                gridId:  gridId,
                filters: {
                    search:       window.SFShop.search,
                    sort:         window.SFShop.sort,
                    quickFilters: window.SFShop.quickFilters
                }
            }
        }));
    }

    // ── Поиск ─────────────────────────────────────────────────
    if (searchEl) {
        searchEl.addEventListener('input', function() {
            clearTimeout(window._sfSearchTimer);
            window._sfSearchTimer = setTimeout(function() {
                window.SFShop.search = searchEl.value.trim();
                sendFilter();
            }, 350);
        });
    }

    // ── Сортировка ────────────────────────────────────────────
    if (sortEl) {
        sortEl.value = window.SFShop.sort;
        sortEl.addEventListener('change', function() {
            window.SFShop.sort = this.value;
            sendFilter();
        });
    }

    // ── Чипсы ─────────────────────────────────────────────────
    if (chipsWrap) {

        // Синхронизируем внешний вид с текущим состоянием
        function syncChipsUI() {
            chipsWrap.querySelectorAll('.shop-chip').forEach(function(chip) {
                var key      = chip.dataset.quick;
                var isActive = !!window.SFShop.quickFilters[key];
                chip.classList.toggle('shop-chip--active', isActive);
                chip.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        // Навешиваем обработчики ОДИН раз через делегирование на обёртку
        chipsWrap.addEventListener('click', function(e) {
            var chip = e.target.closest('.shop-chip');
            if (!chip) return;
            e.preventDefault();

            var key      = chip.dataset.quick;
            var isActive = !!window.SFShop.quickFilters[key];

            if (isActive) {
                delete window.SFShop.quickFilters[key];
            } else {
                window.SFShop.quickFilters[key] = true;
            }

            // Сразу обновляем UI (не ждём ответа сервера)
            syncChipsUI();
            updateBadge();
            sendFilter();
        });

        syncChipsUI();

        // Фильтр из URL
        var urlFilter = new URLSearchParams(window.location.search).get('filter');
        if (urlFilter) {
            var targetChip = chipsWrap.querySelector('.shop-chip[data-quick="' + urlFilter + '"]');
            if (targetChip) {
                setTimeout(function() { targetChip.click(); }, 300);
            }
        }
    }

    // ── Счётчик результатов ───────────────────────────────────
    document.addEventListener('sf:count-updated', function(e) {
        if (e.detail && e.detail.gridId === gridId && countEl) {
            countEl.textContent = e.detail.count + ' items';
        }
    });

    // ── Бейдж активных фильтров ───────────────────────────────
    function updateBadge() {
        if (!badgeEl) return;
        var count = Object.keys(window.SFShop.quickFilters).filter(function(k) {
            return window.SFShop.quickFilters[k] === true;
        }).length;
        if (window.SFShop.search) count++;
        badgeEl.textContent = count;
        badgeEl.style.display = count > 0 ? 'inline-flex' : 'none';
        badgeEl.classList.toggle('has-filters', count > 0);
    }

    document.addEventListener('sf:filter', function() { setTimeout(updateBadge, 50); });
    updateBadge();

    // Категория из URL
    var urlCat = new URLSearchParams(window.location.search).get('cat');
    if (urlCat) {
        setTimeout(function() {
            document.dispatchEvent(new CustomEvent('sf:filter', {
                detail: { source: 'url', gridId: gridId, category: urlCat }
            }));
        }, 400);
    }
})();
</script>
        <?php
    }
}