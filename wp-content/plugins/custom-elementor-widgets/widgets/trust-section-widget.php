<?php
/**
 * Widget: Trust Section
 * Displays trust section with statistics counters
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Trust_Section_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'trust_section_widget';
    }

    public function get_title() {
        return esc_html__( 'Trust Section', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-star';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {
        // ========== CONTENT SECTION ==========
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Trusted by CS2 Players Worldwide',
                'description' => esc_html__( 'Use <br> for line break', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'Fast delivery. Real skins. No risks.<br>Players choose us when they want results — not promises.',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => esc_html__( 'Button Text', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Shop now',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_link',
            [
                'label'       => esc_html__( 'Button Link', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => [ 'url' => '#shop' ],
                'placeholder' => '#shop',
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // ========== STATISTICS SECTION ==========
        $this->start_controls_section(
            'statistics_section',
            [
                'label' => esc_html__( 'Statistics', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'stat_1_value',
            [
                'label'       => esc_html__( 'Stat 1 Value', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 48500,
                'description' => esc_html__( 'Number value (without suffix)', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'stat_1_suffix',
            [
                'label'       => esc_html__( 'Stat 1 Suffix', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '+',
                'description' => esc_html__( 'e.g., +, %, k', 'custom-elementor-widgets' ),
            ]
        );

        $this->add_control(
            'stat_1_label',
            [
                'label'       => esc_html__( 'Stat 1 Label', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Skins Sold',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'stat_2_value',
            [
                'label'       => esc_html__( 'Stat 2 Value', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 99,
            ]
        );

        $this->add_control(
            'stat_2_suffix',
            [
                'label'       => esc_html__( 'Stat 2 Suffix', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '%',
            ]
        );

        $this->add_control(
            'stat_2_label',
            [
                'label'       => esc_html__( 'Stat 2 Label', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Satisfied Players',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'stat_3_value',
            [
                'label'       => esc_html__( 'Stat 3 Value', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'default'     => 3200,
            ]
        );

        $this->add_control(
            'stat_3_suffix',
            [
                'label'       => esc_html__( 'Stat 3 Suffix', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '+',
            ]
        );

        $this->add_control(
            'stat_3_label',
            [
                'label'       => esc_html__( 'Stat 3 Label', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Active Deals',
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // ========== VISUAL SECTION ==========
        $this->start_controls_section(
            'visual_section',
            [
                'label' => esc_html__( 'Visual', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'bg_shapes_image',
            [
                'label'   => esc_html__( 'Background Shapes Image', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/wp-content/uploads/2026/04/img/trust-bg-shapes.png',
                ],
            ]
        );

        $this->add_control(
            'player_image',
            [
                'label'   => esc_html__( 'Player Image', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/wp-content/uploads/2026/04/img/pro-player.png',
                ],
            ]
        );

        $this->end_controls_section();

        // ========== STYLE SECTION ==========
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Style', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__( 'Title Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .trust__title' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .trust__title',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__( 'Description Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.55)',
                'selectors' => [ '{{WRAPPER}} .trust__text' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'text_typography',
                'selector' => '{{WRAPPER}} .trust__text',
            ]
        );

        $this->add_control(
            'stat_value_color',
            [
                'label'     => esc_html__( 'Stat Value Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#bef970',
                'selectors' => [ '{{WRAPPER}} .trust__stat-value' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'stat_value_typography',
                'selector' => '{{WRAPPER}} .trust__stat-value',
            ]
        );

        $this->add_control(
            'stat_label_color',
            [
                'label'     => esc_html__( 'Stat Label Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.4)',
                'selectors' => [ '{{WRAPPER}} .trust__stat-label' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $title = ! empty( $settings['title'] ) ? $settings['title'] : 'Trusted by CS2 Players Worldwide';
        $description = ! empty( $settings['description'] ) ? $settings['description'] : 'Fast delivery. Real skins. No risks.<br>Players choose us when they want results — not promises.';
        $button_text = ! empty( $settings['button_text'] ) ? $settings['button_text'] : 'Shop now';
        
        $button_url = '#shop';
        if ( ! empty( $settings['button_link']['url'] ) ) {
            $button_url = $settings['button_link']['url'];
        }
        $button_target = $settings['button_link']['is_external'] ? '_blank' : '_self';
        
        $bg_shapes = ! empty( $settings['bg_shapes_image']['url'] ) ? $settings['bg_shapes_image']['url'] : get_template_directory_uri() . '/wp-content/uploads/2026/04/img/trust-bg-shapes.png';
        $player_image = ! empty( $settings['player_image']['url'] ) ? $settings['player_image']['url'] : get_template_directory_uri() . '/wp-content/uploads/2026/04/img/pro-player.png';
        
        // Статистика
        $stats = [
            [
                'value'  => $settings['stat_1_value'],
                'suffix' => $settings['stat_1_suffix'],
                'label'  => $settings['stat_1_label'],
            ],
            [
                'value'  => $settings['stat_2_value'],
                'suffix' => $settings['stat_2_suffix'],
                'label'  => $settings['stat_2_label'],
            ],
            [
                'value'  => $settings['stat_3_value'],
                'suffix' => $settings['stat_3_suffix'],
                'label'  => $settings['stat_3_label'],
            ],
        ];
        ?>
        
        <section class="trust" id="about" aria-labelledby="trust-title">
            <div class="trust__visual" aria-hidden="true">
                <img class="trust__bg-shapes" src="<?php echo esc_url( $bg_shapes ); ?>" alt="" loading="lazy">
                <img class="trust__player" src="<?php echo esc_url( $player_image ); ?>" alt="CS2 player" loading="lazy">
            </div>

            <div class="trust__content">
                <h2 class="trust__title" id="trust-title"><?php echo wp_kses_post( $title ); ?></h2>
                <p class="trust__text"><?php echo wp_kses_post( $description ); ?></p>
                
                <div class="trust__stats-row" aria-label="Statistics">
                    <?php foreach ( $stats as $stat ) : ?>
                        <div class="trust__stat">
                            <span class="trust__stat-value" 
                                  data-target="<?php echo esc_attr( $stat['value'] ); ?>" 
                                  data-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>">
                                0<?php echo esc_html( $stat['suffix'] ); ?>
                            </span>
                            <span class="trust__stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <a href="<?php echo esc_url( $button_url ); ?>" class="btn btn--green" target="<?php echo esc_attr( $button_target ); ?>">
                    <span class="btn__text"><?php echo esc_html( $button_text ); ?></span>
                    <svg class="btn__arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </section>

        <style>
.trust {
    margin-top: clamp(60px, 8.2vw, 120px);
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 420px;  /* увеличено с 314px */
    overflow: hidden;
}
.elementor img{
    height:100% !important;
}
/* Left visual */
.trust__visual {
    position: relative;
    overflow: hidden;
    min-height: 420px;  /* увеличено */
}

.trust__bg-shapes {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.8;
}

.trust__player {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 75%;  /* немного уменьшено, чтобы лучше вписывалось */
    max-height: 100%;
    object-fit: contain;
    object-position: bottom right;
    z-index: 1;
}

/* Right content */
.trust__content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 50px clamp(24px, 4.1vw, 60px);  /* вертикальный отступ уменьшен */
}

.trust__title {
    font-family: var(--font-display, 'Bebas Neue', sans-serif);
    font-size: clamp(36px, 4.38vw, 64px);
    line-height: 1;
    color: var(--c-white, #ffffff);
    margin-bottom: 20px;
}

.trust__text {
    font-family: 'Outfit', system-ui, -apple-system, sans-serif;
    font-weight: 300;
    font-size: 18px;
    line-height: 1.5;
    color: #ffffff !important;
    margin-bottom: 28px;
    max-width: 392px;
}

.trust__stats-row {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    margin: 20px 0 28px;
}

.trust__stat {
    text-align: center;
}

.trust__stat-value {
    font-family: var(--font-display, 'Bebas Neue', sans-serif);
    font-size: clamp(36px, 4vw, 52px);
    color: var(--c-green-light, #bef970);
    line-height: 1;
    display: block;
}

.trust__stat-label {
    font-family: var(--font-body, 'Outfit', sans-serif);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.4);
    margin-top: 6px;
    display: block;
}

.trust__content .btn {
    align-self: flex-start;
    margin-top: 0;
}

@media (max-width: 1024px) {
    .trust {
        grid-template-columns: 1fr;
        min-height: auto;
    }
    .trust__visual {
        min-height: 320px;
    }
    .trust__content {
        padding: 40px var(--container-px, 20px);
    }
}

@media (max-width: 768px) {
    .trust__stats-row {
        gap: 24px;
        justify-content: center;
    }
    .trust__stat-value {
        font-size: 32px;
    }
}
</style>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Анимация счетчиков
            var statsRow = document.querySelector('.trust__stats-row');
            if (statsRow && !statsRow.hasAttribute('data-animated')) {
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting && !statsRow.hasAttribute('data-animated')) {
                            statsRow.setAttribute('data-animated', 'true');
                            
                            var statValues = statsRow.querySelectorAll('.trust__stat-value');
                            var DURATION = 1800;
                            
                            statValues.forEach(function(el, index) {
                                var target = parseInt(el.dataset.target);
                                var suffix = el.dataset.suffix || '';
                                var startTime = performance.now();
                                
                                function updateCounter(now) {
                                    var elapsed = now - startTime;
                                    var progress = Math.min(elapsed / DURATION, 1);
                                    var easeProgress = 1 - Math.pow(1 - progress, 3);
                                    var currentValue = Math.floor(easeProgress * target);
                                    
                                    el.textContent = currentValue.toLocaleString() + suffix;
                                    
                                    if (progress < 1) {
                                        requestAnimationFrame(updateCounter);
                                    }
                                }
                                
                                setTimeout(function() {
                                    requestAnimationFrame(updateCounter);
                                }, index * 220);
                            });
                        }
                    });
                }, { threshold: 0.45 });
                
                observer.observe(statsRow);
            }
        });
        </script>
        
        <?php
    }

    protected function content_template() {
        ?>
        <section class="trust">
            <div class="trust__visual" aria-hidden="true">
                <img class="trust__bg-shapes" src="https://www.figma.com/api/mcp/asset/91410cba-830e-4729-b6fd-a6aaf2486057" alt="" loading="lazy">
                <img class="trust__player" src="<?php echo get_template_directory_uri(); ?>/wp-content/uploads/2026/04/img/pro-player.png" alt="CS2 player" loading="lazy">
            </div>
            <div class="trust__content">
                <h2 class="trust__title">Trusted by CS2<br>Players Worldwide</h2>
                <p class="trust__text">Fast delivery. Real skins. No risks.<br>Players choose us when they want results — not promises.</p>
                <div class="trust__stats-row">
                    <div class="trust__stat">
                        <span class="trust__stat-value">48,500+</span>
                        <span class="trust__stat-label">Skins Sold</span>
                    </div>
                    <div class="trust__stat">
                        <span class="trust__stat-value">99%</span>
                        <span class="trust__stat-label">Satisfied Players</span>
                    </div>
                    <div class="trust__stat">
                        <span class="trust__stat-value">3,200+</span>
                        <span class="trust__stat-label">Active Deals</span>
                    </div>
                </div>
                <a href="#" class="btn btn--green">
                    <span class="btn__text">Shop now</span>
                    <svg class="btn__arrow" viewBox="0 0 24 24" fill="none">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </section>
        <?php
    }
}