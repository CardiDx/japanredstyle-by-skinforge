<?php
/**
 * Widget: Reviews Marquee
 * Displays customer reviews in a marquee slider
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Reviews_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'reviews_widget';
    }

    public function get_title() {
        return esc_html__( 'Reviews Marquee', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-review';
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
                'label'       => esc_html__( 'Section Title', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Latest Customer Reviews',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'animation_speed',
            [
                'label'   => esc_html__( 'Marquee Speed (seconds)', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::SLIDER,
                'range'   => [ 'px' => [ 'min' => 10, 'max' => 120, 'step' => 5 ] ],
                'default' => [ 'size' => 40 ],
            ]
        );

        $this->end_controls_section();

        // ========== REVIEWS REPEATER ==========
        $this->start_controls_section(
            'reviews_section',
            [
                'label' => esc_html__( 'Reviews', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'review_text',
            [
                'label'       => esc_html__( 'Review Text', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'Everything\'s great! True, you\'ll have to wait until the 25 daily requests limit is restored to use it. But that\'s already stated on the official website.',
                'label_block' => true,
                'rows'        => 4,
            ]
        );

        $repeater->add_control(
            'review_author',
            [
                'label'       => esc_html__( 'Review Author', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'John Doe',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'review_date',
            [
                'label'       => esc_html__( 'Review Date', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '4 May 2022, 15:24',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'rating',
            [
                'label'   => esc_html__( 'Rating (1-5)', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 5,
                'step'    => 0.5,
                'default' => 5,
            ]
        );

        $this->add_control(
            'reviews_list',
            [
                'label'       => esc_html__( 'Reviews', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'review_text'   => 'Everything\'s great! True, you\'ll have to wait until the 25 daily requests limit is restored to use it. But that\'s already stated on the official website.',
                        'review_author' => 'Alex Johnson',
                        'review_date'   => '4 May 2022, 15:24',
                        'rating'        => 3.5,
                    ],
                    [
                        'review_text'   => 'Everything\'s great! True, you\'ll have to wait until the 25 daily requests limit is restored to use it. But that\'s already stated on the official website.',
                        'review_author' => 'Maria Smith',
                        'review_date'   => '4 May 2022, 15:24',
                        'rating'        => 5,
                    ],
                    [
                        'review_text'   => 'All good, danke, thanks, spasibo. Answers to questions were also provided.',
                        'review_author' => 'Dmitri Volkov',
                        'review_date'   => '4 May 2022, 15:24',
                        'rating'        => 5,
                    ],
                    [
                        'review_text'   => 'The seller sent the account quickly, but I had to fiddle with cookies to log into the account.',
                        'review_author' => 'Sarah Chen',
                        'review_date'   => '4 May 2022, 15:24',
                        'rating'        => 4,
                    ],
                    [
                        'review_text'   => 'The seller sent the account quickly, but I had to fiddle with cookies to log into the account.',
                        'review_author' => 'Mike Ross',
                        'review_date'   => '4 May 2022, 15:24',
                        'rating'        => 5,
                    ],
                    [
                        'review_text'   => 'Instant delivery, clean transaction. Exactly as described. Will definitely buy again from SkinForge.',
                        'review_author' => 'Emma Watson',
                        'review_date'   => '12 June 2022, 09:11',
                        'rating'        => 5,
                    ],
                    [
                        'review_text'   => 'Very good service! The knife arrived within 2 minutes of payment. Support is also responsive.',
                        'review_author' => 'Thomas Anderson',
                        'review_date'   => '3 March 2023, 17:44',
                        'rating'        => 4,
                    ],
                ],
                'title_field' => '{{{ review_author }}} - ★{{{ rating }}}',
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
                'selectors' => [ '{{WRAPPER}} .reviews__title' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .reviews__title',
            ]
        );

        $this->add_control(
            'card_bg_color',
            [
                'label'     => esc_html__( 'Card Background Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#1a1a1a',
                'selectors' => [ '{{WRAPPER}} .reviews__card' => 'background: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__( 'Review Text Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.72)',
                'selectors' => [ '{{WRAPPER}} .reviews__text' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'author_color',
            [
                'label'     => esc_html__( 'Author Name Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [ '{{WRAPPER}} .reviews__author' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'date_color',
            [
                'label'     => esc_html__( 'Date Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.35)',
                'selectors' => [ '{{WRAPPER}} .reviews__date' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'star_color',
            [
                'label'     => esc_html__( 'Star Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#F4A623',
                'selectors' => [ '{{WRAPPER}} .reviews__star--full, {{WRAPPER}} .reviews__star--half' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'star_empty_color',
            [
                'label'     => esc_html__( 'Empty Star Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => 'rgba(255, 255, 255, 0.18)',
                'selectors' => [ '{{WRAPPER}} .reviews__star--empty' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();
    }

    private function render_stars( $rating ) {
        $full_stars = floor( $rating );
        $half_star = ( $rating - $full_stars ) >= 0.5;
        $empty_stars = 5 - $full_stars - ( $half_star ? 1 : 0 );
        
        $stars_html = '';
        
        for ( $i = 0; $i < $full_stars; $i++ ) {
            $stars_html .= '<span class="reviews__star reviews__star--full">★</span>';
        }
        
        if ( $half_star ) {
            $stars_html .= '<span class="reviews__star reviews__star--half">★</span>';
        }
        
        for ( $i = 0; $i < $empty_stars; $i++ ) {
            $stars_html .= '<span class="reviews__star reviews__star--empty">★</span>';
        }
        
        return $stars_html;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $title = ! empty( $settings['title'] ) ? $settings['title'] : 'Latest Customer Reviews';
        $reviews = ! empty( $settings['reviews_list'] ) ? $settings['reviews_list'] : [];
        $animation_speed = ! empty( $settings['animation_speed']['size'] ) ? $settings['animation_speed']['size'] : 40;
        
        if ( empty( $reviews ) ) {
            echo '<p>' . esc_html__( 'No reviews added. Please add reviews in the widget settings.', 'custom-elementor-widgets' ) . '</p>';
            return;
        }
        
        // Дублируем отзывы для бесшовной анимации
        $reviews_duplicated = array_merge( $reviews, $reviews );
        ?>
        
        <section class="reviews" aria-labelledby="reviews-title">
            <div class="container reviews__header reveal">
                <h2 class="reviews__title" id="reviews-title"><?php echo esc_html( $title ); ?></h2>
            </div>

            <div class="reviews__track-wrap" aria-label="Customer reviews carousel">
                <div class="reviews__track" style="animation-duration: <?php echo intval( $animation_speed ); ?>s;">
                    <?php foreach ( $reviews_duplicated as $review ) : 
                        $rating = floatval( $review['rating'] );
                        $stars_html = $this->render_stars( $rating );
                        $rating_label = $rating . ' out of 5 stars';
                    ?>
                        <div class="reviews__card">
                            <div class="reviews__stars" aria-label="<?php echo esc_attr( $rating_label ); ?>">
                                <?php echo $stars_html; ?>
                            </div>
                            <p class="reviews__text"><?php echo esc_html( $review['review_text'] ); ?></p>
                            <div class="reviews__meta">
                                <span class="reviews__author"><?php echo esc_html( $review['review_author'] ); ?></span>
                                <span class="reviews__date"><?php echo esc_html( $review['review_date'] ); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <style>
            .reviews {
                padding: 80px 0;
                overflow: hidden;
                background-color: var(--c-bg, #111111);
            }
            .reviews__header {
                margin-bottom: 48px;
            }
            .reviews__title {
                font-family: var(--font-display, 'Bebas Neue', sans-serif);
                font-size: clamp(28px, 4vw, 52px);
                text-transform: uppercase;
                color: var(--c-white, #ffffff);
                line-height: 1;
                margin: 0;
            }
            .reviews__track-wrap {
                position: relative;
                overflow: hidden;
                -webkit-mask-image: linear-gradient(90deg, transparent 0%, black 8%, black 92%, transparent 100%);
                mask-image: linear-gradient(90deg, transparent 0%, black 8%, black 92%, transparent 100%);
            }
            .reviews__track {
                display: flex;
                gap: 20px;
                width: max-content;
                animation: reviewsMarquee <?php echo intval( $animation_speed ); ?>s linear infinite;
            }
            .reviews__track:hover {
                animation-play-state: paused;
            }
            @keyframes reviewsMarquee {
                0% {
                    transform: translateX(0);
                }
                100% {
                    transform: translateX(-50%);
                }
            }
            .reviews__card {
                width: 280px;
                flex-shrink: 0;
                background: #1a1a1a;
                padding: 24px 20px 20px;
                display: flex;
                flex-direction: column;
                gap: 12px;
                cursor: default;
                border-bottom: 4px solid var(--c-green, #99ee2d);
                transition: border-color .25s ease;
            }
            .reviews__card:hover {
                border-color: rgba(157, 255, 0, .3);
            }
            .reviews__stars {
                display: flex;
                gap: 3px;
                margin-bottom: 2px;
            }
            .reviews__star {
                font-size: 20px;
                line-height: 1;
            }
            .reviews__star--full,
            .reviews__star--half {
                color: #F4A623;
            }
            .reviews__star--half {
                opacity: 0.7;
            }
            .reviews__star--empty {
                color: rgba(255, 255, 255, 0.18);
            }
            .reviews__text {
                font-family: var(--font-body, 'Outfit', sans-serif);
                font-size: 13px;
                line-height: 1.65;
                color: rgba(255, 255, 255, 0.72);
                flex: 1;
                margin: 0;
            }
            .reviews__meta {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 8px;
                padding-top: 12px;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
            }
            .reviews__author {
                font-family: var(--font-body, 'Outfit', sans-serif);
                font-size: 12px;
                font-weight: 600;
                color: #ffffff;
            }
            .reviews__date {
                font-family: var(--font-body, 'Outfit', sans-serif);
                font-size: 11px;
                color: rgba(255, 255, 255, 0.35);
            }
            .reveal {
                opacity: 0;
                transform: translateY(32px);
                transition: opacity 0.75s ease, transform 0.75s ease;
            }
            .reveal.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
            @media (max-width: 768px) {
                .reviews {
                    padding: 60px 0;
                }
                .reviews__card {
                    width: 260px;
                    padding: 20px 16px 16px;
                }
            }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll reveal animation
            var revealEls = document.querySelectorAll('.reveal');
            if (revealEls.length) {
                var io = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                revealEls.forEach(function(el) { io.observe(el); });
            }
        });
        </script>
        
        <?php
    }

    protected function content_template() {
        ?>
        <section class="reviews">
            <div class="container reviews__header">
                <h2 class="reviews__title">Latest Customer Reviews</h2>
            </div>
            <div class="reviews__track-wrap">
                <div class="reviews__track" style="animation-duration: 40s;">
                    <div class="reviews__card">
                        <div class="reviews__stars">
                            <span class="reviews__star reviews__star--full">★</span>
                            <span class="reviews__star reviews__star--full">★</span>
                            <span class="reviews__star reviews__star--full">★</span>
                            <span class="reviews__star reviews__star--half">★</span>
                            <span class="reviews__star reviews__star--empty">★</span>
                        </div>
                        <p class="reviews__text">Sample review text will appear here. Add your reviews in the widget settings.</p>
                        <div class="reviews__meta">
                            <span class="reviews__author">John Doe</span>
                            <span class="reviews__date">4 May 2022</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}