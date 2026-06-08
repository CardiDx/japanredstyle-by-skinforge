<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'hero_widget'; }
    public function get_title() { return 'Hero: Video Background'; }
    public function get_icon() { return 'eicon-video-playlist'; }
    public function get_categories() { return [ 'skinforge', 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section('content_section', [
            'label' => 'Hero Content',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('title_line1', [
            'label' => 'Title Line 1',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Get your cs2',
        ]);

        $this->add_control('title_line2', [
            'label' => 'Title Line 2',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'skins instantly',
        ]);

        $this->add_control('subtitle', [
            'label' => 'Subtitle',
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => 'Skip the grind. Buy knives, rifles and rare skins in seconds via Steam.',
        ]);

        $this->add_control('video_url', [
            'label' => 'Video URL (MP4)',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'http://mysite.local/wp-content/uploads/2026/04/hero-video.mp4',
            'placeholder' => 'https://...',
        ]);

        $this->add_control('image_url', [
            'label' => 'Overlay Image URL (PNG)',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'http://mysite.local/wp-content/uploads/2026/04/Bgimage.png',
            'placeholder' => 'https://...',
        ]);

        // ========== НАСТРОЙКИ ВИДЕО ==========
        $this->add_control('video_width', [
            'label' => 'Video Width (%)',
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%'],
            'range' => [
                '%' => ['min' => 20, 'max' => 100, 'step' => 5],
            ],
            'default' => ['unit' => '%', 'size' => 50],
            'description' => 'Ширина видео в процентах от родительского блока',
        ]);

        $this->add_control('video_bottom_offset', [
            'label' => 'Video Bottom Offset (px)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'min' => 0,
            'max' => 200,
            'description' => 'Отступ видео от нижнего края (пиксели)',
        ]);

        $this->add_control('video_max_height', [
            'label' => 'Video Max Height (%)',
            'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%'],
            'range' => [
                '%' => ['min' => 30, 'max' => 90, 'step' => 5],
            ],
            'default' => ['unit' => '%', 'size' => 70],
            'description' => 'Максимальная высота видео в процентах',
        ]);

        // ========== НАСТРОЙКИ КАРТОЧКИ ТОВАРА ==========
        $this->add_control('product_id', [
            'label' => 'Product ID (from WooCommerce)',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0,
            'description' => 'Введите ID товара или оставьте 0 для автоматического определения',
        ]);

        $this->add_control('use_current_product', [
            'label' => 'Use current product page',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => 'Yes',
            'label_off' => 'No',
            'return_value' => 'yes',
            'default' => 'yes',
            'description' => 'Автоматически брать товар с текущей страницы',
        ]);

        $this->add_control('button_text', [
            'label' => 'Button Text',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Buy Now',
        ]);

        $this->add_control('hide_card_if_no_product', [
            'label' => 'Hide card if no product found',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => 'Yes',
            'label_off' => 'No',
            'return_value' => 'yes',
            'default' => 'yes',
            'description' => 'Скрыть карточку товара, если товар не найден',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $title_line1 = esc_html($settings['title_line1']);
        $title_line2 = esc_html($settings['title_line2']);
        $subtitle = esc_html($settings['subtitle']);
        $video_url = esc_url($settings['video_url']);
        $image_url = esc_url($settings['image_url']);
        $button_text = esc_html($settings['button_text']);
        
        // Настройки видео
        $video_width = $settings['video_width']['size'] ?? 50;
        $video_bottom = intval($settings['video_bottom_offset']) ?? 0;
        $video_max_height = $settings['video_max_height']['size'] ?? 70;
        
        // ========== ПОЛУЧАЕМ ТОВАР ==========
        $product = null;
        $product_id = 0;
        
        // 1. Сначала проверяем, нужно ли использовать текущий товар
        if ($settings['use_current_product'] === 'yes') {
            // Получаем товар со страницы продукта WooCommerce
            global $wp_query, $post;
            
            // Проверяем, находимся ли мы на странице товара
            if (is_singular('product')) {
                $product_id = get_the_ID();
                $product = wc_get_product($product_id);
            } 
            // Проверяем глобальный объект $product
            elseif (isset($GLOBALS['product']) && $GLOBALS['product'] instanceof WC_Product) {
                $product = $GLOBALS['product'];
                $product_id = $product->get_id();
            }
            // Проверяем через wp_query
            elseif (isset($wp_query->queried_object) && $wp_query->queried_object instanceof WP_Post && $wp_query->queried_object->post_type === 'product') {
                $product_id = $wp_query->queried_object->ID;
                $product = wc_get_product($product_id);
            }
            // Проверяем через глобальный пост
            elseif ($post && $post->post_type === 'product') {
                $product_id = $post->ID;
                $product = wc_get_product($product_id);
            }
        }
        
        // 2. Если не нашли через "use_current_product", используем указанный ID
        if (!$product && !empty($settings['product_id']) && intval($settings['product_id']) > 0) {
            $product_id = intval($settings['product_id']);
            $product = wc_get_product($product_id);
        }
        
        // 3. Дефолтные значения, если товар не найден
        $product_name = 'Karambit | Fade';
        $product_price = '399';
        $product_img = '';
        $product_url = '#';
        $product_exists = false;
        
        if ($product && $product instanceof WC_Product) {
            $product_exists = true;
            $product_name = $product->get_name();
            $product_price = $product->get_price();
            
            // Получаем изображение товара
            $image_id = $product->get_image_id();
            if ($image_id) {
                $product_img = wp_get_attachment_image_url($image_id, 'woocommerce_single');
            } else {
                // Изображение-заглушка, если нет своего
                $product_img = wc_placeholder_img_src('woocommerce_single');
            }
            
            $product_url = get_permalink($product_id);
        }
        
        // Решаем, показывать ли карточку товара
        $show_card = $product_exists;
        if ($settings['hide_card_if_no_product'] === 'yes' && !$product_exists) {
            $show_card = false;
        }
        
        // CSS стили с динамическими значениями
        ?>
        
        <style>
.hero-widget {
    position: relative;
    min-height: 648px;
    padding-top: 80px;
    overflow: hidden;
    background: linear-gradient(255deg, #090B0D 10.31%, #010101 100.34%);
}
.hero-widget__bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
}
.hero-widget__video {
    position: absolute;
    bottom: <?php echo $video_bottom; ?>px;
    left: 50%;
    transform: translateX(-50%);
    width: <?php echo $video_width; ?>%;
    height: auto;
    max-height: <?php echo $video_max_height; ?>%;
    object-fit: contain;
    z-index: 0;
}
.hero-widget__image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: 1;
    opacity: 0.55;
}
.hero-widget__gradient {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 320px;
    background: linear-gradient(180deg, rgba(17, 17, 17, 0) 0%, #111111 100%);
    z-index: 2;
}
.hero-widget__inner {
    position: relative;
    z-index: 3;
    display: grid;
    grid-template-columns: minmax(auto, 460px) 1fr;
    align-items: center;
    min-height: 568px;
    max-width: 1380px;
    margin: 0 auto;
    padding: 0 20px;
}
.hero-widget__content {
    position: relative;
    z-index: 3;
    padding-top: 60px;
    padding-bottom: 80px;
}
.hero-widget__title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(64px, 8.75vw, 128px);
    line-height: 0.93;
    color: #ffffff;
    text-transform: uppercase;
    margin-bottom: 40px;
}
.hero-widget__subtitle {
    font-family: 'Outfit', sans-serif;
    font-weight: 100;
    font-size: 18px;
    line-height: 1.5;
    color: #ffffff;
    max-width: 392px;
    margin-bottom: 40px;
}
.hero-widget__visual {
    position: relative;
    align-self: stretch;
}
.hero__card {
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-45%);
    z-index: 3;
    width: 252px;
    height: 178px;
    filter: drop-shadow(-8px 8px 17px rgba(0, 0, 0, 0.28));
}
.hero__card-bg {
    position: absolute;
    inset: 0;
    background-color: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(17.5px);
    -webkit-backdrop-filter: blur(17.5px);
    clip-path: polygon(0 0, 100% 0, 100% 67.4%, 39.3% 67.4%, 39.3% 100%, 0 100%);
}
.hero__card-border {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: visible;
    pointer-events: none;
}
.hero__card-weapon {
    position: absolute;
    right: -60px;
    top: 50%;
    transform: translateY(-60%);
    width: 220px;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 8px 32px rgba(200, 80, 80, 0.5));
    pointer-events: none;
    z-index: 4;
    animation: floatKnife 4s ease-in-out infinite;
}
@keyframes floatKnife {
    0%, 100% { transform: translateY(-60%) rotate(-8deg); }
    50% { transform: translateY(-65%) rotate(-5deg); }
}
.hero__card-info {
    position: absolute;
    left: 24px;
    top: 24px;
}
.hero__card-name {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 30px;
    line-height: 1;
    color: #ffffff;
    margin-bottom: 8px;
}
.hero__card-delivery {
    font-family: 'Outfit', sans-serif;
    font-weight: 300;
    font-size: 12px;
    line-height: 1.3;
    color: #ffffff;
    opacity: 0.6;
    margin-bottom: 40px;
}
.hero__card-price {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 20px;
    line-height: 1.1;
    color: #bef970;
}
.hero__card-cta {
    position: absolute;
    left: 107px;
    right: 0;
    bottom: 0;
    height: 50px;
    font-size: 15px;
    padding: 0 20px 0 16px;
    clip-path: var(--clip-lg);
    width: auto;
}
.hero__card-cta:hover {
    background-color: #7bc81d;
    color: #000;
}
@media (max-width: 1024px) {
    .hero-widget__inner { grid-template-columns: 1fr; }
    .hero-widget__content { padding-top: 48px; padding-bottom: 24px; }
    .hero-widget__title { width: auto; }
    .hero-widget__visual { height: 380px; position: relative; }
    .hero__card { right: 16px; top: 16px; transform: none; width: 200px; height: 148px; }
    .hero__card-bg { clip-path: polygon(0 0, 100% 0, 100% 64%, 38% 64%, 38% 100%, 0 100%); }
    .hero__card-name { font-size: 22px; }
    .hero__card-price { font-size: 16px; }
    .hero__card-cta { left: 76px; height: 40px; font-size: 13px; padding: 0 12px 0 10px; }
    .hero__card-weapon { width: 180px; right: -40px; }
    .hero-widget__video {
        width: min(<?php echo $video_width; ?>%, 70%);
    }
}
@media (max-width: 640px) {
    .hero-widget { min-height: auto; }
    .hero-widget__visual { height: 280px; }
    .hero__card { right: 16px; top: 50%; transform: translateY(-50%); width: 160px; height: 160px; }
    .hero__card-bg { clip-path: none; background: linear-gradient(180deg, rgba(0, 0, 0, 0.40) 0%, rgba(0, 0, 0, 0.82) 100%); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.08); }
    .hero__card-info { top: 12px; left: 10px; }
    .hero__card-name { font-size: 16px; }
    .hero__card-price { font-size: 13px; }
    .hero__card-cta { bottom: 0; left: 0; right: 0; width: 100%; height: 36px; padding: 0 8px; clip-path: polygon(0 0, calc(100% - 11px) 0, 100% 11px, 100% 100%, 0 100%); }
    .hero__card-delivery { margin-bottom: 24px; }
    .hero__card-weapon { width: 140px; right: -30px; top: 45%; }
    .hero-widget__subtitle { font-size: 16px; }
    .hero-widget__video {
        width: min(<?php echo $video_width; ?>%, 85%);
    }
}
</style>

        <div class="hero-widget">
            <!-- Layer 1: Video -->
            <?php if($video_url): ?>
            <video class="hero-widget__video" autoplay loop muted playsinline>
                <source src="<?php echo $video_url; ?>" type="video/mp4">
            </video>
            <?php endif; ?>
            
            <!-- Layer 2: PNG Overlay -->
            <?php if($image_url): ?>
            <div class="hero-widget__image" style="background-image: url('<?php echo $image_url; ?>');"></div>
            <?php endif; ?>
            
            <!-- Layer 3: Gradient -->
            <div class="hero-widget__gradient"></div>
            
            <!-- Content -->
            <div class="hero-widget__inner">
                <div class="hero-widget__content">
                    <h1 class="hero-widget__title hero__title"><?php echo $title_line1; ?><br><?php echo $title_line2; ?></h1>
                    <p class="hero-widget__subtitle"><?php echo $subtitle; ?></p>
                </div>
                
                <?php if ($show_card) : ?>
                <div class="hero-widget__visual">
                    <div class="hero__card">
                        <div class="hero__card-bg">
                            <svg class="hero__card-border" viewBox="0 0 252 178" fill="none" preserveAspectRatio="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M251 1V119H98V177H1V1H251Z" stroke="white" stroke-opacity="0.07" stroke-width="1.5" />
                            </svg>
                        </div>

                        <?php if ($product_img) : ?>
                        <img class="hero__card-weapon" src="<?php echo esc_url($product_img); ?>" alt="<?php echo esc_attr($product_name); ?>">
                        <?php endif; ?>

                        <div class="hero__card-info">
                            <h3 class="hero__card-name"><?php echo esc_html($product_name); ?></h3>
                            <p class="hero__card-delivery">Delivery time: instantly</p>
                            <p class="hero__card-price">from<br>$<?php echo esc_html($product_price); ?></p>
                        </div>

                        <a href="<?php echo esc_url($product_url); ?>" class="btn btn--green hero__card-cta">
                            <span><?php echo $button_text; ?></span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}