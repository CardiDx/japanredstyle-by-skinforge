<?php
/**
 * Widget: Subscribe Form
 * Displays a newsletter subscription form
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Subscribe_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'subscribe_widget';
    }

    public function get_title() {
        return esc_html__( 'Subscribe Form', 'custom-elementor-widgets' );
    }

    public function get_icon() {
        return 'eicon-mail';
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
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'Subscribe and receive our newsletter<br>to follow the news',
                'description' => esc_html__( 'Use &lt;br&gt; for line break', 'custom-elementor-widgets' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'placeholder_text',
            [
                'label'       => esc_html__( 'Email Placeholder', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Enter Email Address',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => esc_html__( 'Button Text', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Send',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'success_message',
            [
                'label'       => esc_html__( 'Success Message', 'custom-elementor-widgets' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'You\'re subscribed! Check your inbox soon.',
                'label_block' => true,
            ]
        );

        $this->end_controls_section();

        // ========== BACKGROUND SECTION ==========
        $this->start_controls_section(
            'background_section',
            [
                'label' => esc_html__( 'Background', 'custom-elementor-widgets' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'background_image',
            [
                'label'   => esc_html__( 'Background Image', 'custom-elementor-widgets' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/wp-content/uploads/2026/04/img/subscribe-bg.png',
                ],
            ]
        );

        $this->add_control(
            'enable_shines',
            [
                'label'        => esc_html__( 'Enable Glowing Orbs', 'custom-elementor-widgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'default'      => 'yes',
                'return_value' => 'yes',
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
                'selectors' => [ '{{WRAPPER}} .subscribe__title' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .subscribe__title',
            ]
        );

        $this->add_control(
            'input_text_color',
            [
                'label'     => esc_html__( 'Input Text Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#eafec9',
                'selectors' => [ '{{WRAPPER}} .subscribe__input' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'input_border_color',
            [
                'label'     => esc_html__( 'Input Border Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#eafec9',
                'selectors' => [ '{{WRAPPER}} .subscribe__input' => 'border-bottom-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'input_focus_border_color',
            [
                'label'     => esc_html__( 'Input Focus Border Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#bef970',
                'selectors' => [ '{{WRAPPER}} .subscribe__input:focus' => 'border-bottom-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label'     => esc_html__( 'Button Text Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#111111',
                'selectors' => [ '{{WRAPPER}} .subscribe__btn' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label'     => esc_html__( 'Button Background Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#99ee2d',
                'selectors' => [ '{{WRAPPER}} .subscribe__btn' => 'background-color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'error_color',
            [
                'label'     => esc_html__( 'Error Message Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ff6b6b',
                'selectors' => [ '{{WRAPPER}} .subscribe__msg.error' => 'color: {{VALUE}};' ],
            ]
        );

        $this->add_control(
            'success_color',
            [
                'label'     => esc_html__( 'Success Message Color', 'custom-elementor-widgets' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#99ee2d',
                'selectors' => [ '{{WRAPPER}} .subscribe__msg.success' => 'color: {{VALUE}};' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $title = ! empty( $settings['title'] ) ? $settings['title'] : 'Subscribe and receive our newsletter<br>to follow the news';
        $placeholder = ! empty( $settings['placeholder_text'] ) ? $settings['placeholder_text'] : 'Enter Email Address';
        $button_text = ! empty( $settings['button_text'] ) ? $settings['button_text'] : 'Send';
        $success_message = ! empty( $settings['success_message'] ) ? $settings['success_message'] : 'You\'re subscribed! Check your inbox soon.';
        $background_image = ! empty( $settings['background_image']['url'] ) ? $settings['background_image']['url'] : get_template_directory_uri() . '/wp-content/uploads/2026/04/img/subscribe-bg.png';
        $enable_shines = $settings['enable_shines'] === 'yes';
        
        $form_id = 'subscribe-form-' . $this->get_id();
        ?>
        
        <section class="subscribe" aria-labelledby="subscribe-title-<?php echo esc_attr( $this->get_id() ); ?>">
            <div class="subscribe__bg" aria-hidden="true">
                <img class="subscribe__bg-img" src="<?php echo esc_url( $background_image ); ?>" alt="" loading="lazy">
                
                <?php if ( $enable_shines ) : ?>
                    <div class="subscribe__shine subscribe__shine--left" aria-hidden="true"></div>
                    <div class="subscribe__shine subscribe__shine--right" aria-hidden="true"></div>
                <?php endif; ?>
                
                <div class="subscribe__gradient subscribe__gradient--top"></div>
                <div class="subscribe__gradient subscribe__gradient--bottom"></div>
            </div>

            <div class="subscribe__content">
                <h2 class="subscribe__title" id="subscribe-title-<?php echo esc_attr( $this->get_id() ); ?>">
                    <?php echo wp_kses_post( $title ); ?>
                </h2>
                
                <form class="subscribe__form" id="<?php echo esc_attr( $form_id ); ?>" novalidate aria-label="Newsletter subscription">
                    <div class="subscribe__field">
                        <label for="emailInput-<?php echo esc_attr( $this->get_id() ); ?>" class="sr-only">Email address</label>
                        <input class="subscribe__input" type="email" id="emailInput-<?php echo esc_attr( $this->get_id() ); ?>" name="email" placeholder="<?php echo esc_attr( $placeholder ); ?>" autocomplete="email" required aria-required="true">
                    </div>
                    <button class="btn btn--green btn--sm subscribe__btn" type="submit">
                        <span class="btn__text"><?php echo esc_html( $button_text ); ?></span>
                    </button>
                </form>
                
                <p class="subscribe__msg" id="subscribeMsg-<?php echo esc_attr( $this->get_id() ); ?>" role="status" aria-live="polite"></p>
            </div>
        </section>

        <style>
            .subscribe {
                position: relative;
                margin-top: clamp(60px, 8.2vw, 120px);
                min-height: 517px;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: var(--c-bg, #111111);
            }
            .subscribe__bg {
                position: absolute;
                inset: 0;
                pointer-events: none;
                z-index: 0;
            }
            .subscribe__bg-img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                opacity: 0.25;
            }
            .subscribe__shine {
                position: absolute;
                border-radius: 50%;
                mix-blend-mode: soft-light;
                filter: blur(150px);
                pointer-events: none;
            }
            .subscribe__shine--left {
                width: 523px;
                height: 523px;
                left: -102px;
                top: 79px;
                background: rgba(190, 249, 112, 0.65);
            }
            .subscribe__shine--right {
                width: 663px;
                height: 663px;
                right: -100px;
                top: -146px;
                background: rgba(190, 249, 112, 0.5);
            }
            .subscribe__gradient--top {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 160px;
                background: linear-gradient(to bottom, var(--c-bg, #111111), transparent);
            }
            .subscribe__gradient--bottom {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 160px;
                background: linear-gradient(to top, var(--c-bg, #111111), transparent);
            }
            .subscribe__content {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 48px;
                padding: 80px var(--container-px, 20px);
                text-align: center;
                max-width: 860px;
            }
            .subscribe__title {
                font-family: var(--font-display, 'Bebas Neue', sans-serif);
                font-size: clamp(28px, 3.28vw, 48px);
                line-height: 1.05;
                color: var(--c-white, #ffffff);
                text-transform: uppercase;
                margin: 0;
            }
            .subscribe__form {
                display: flex;
                align-items: flex-end;
                gap: 0;
            }
            .subscribe__field {
                flex: 0 0 288px;
            }
            .subscribe__input {
                width: 100%;
                height: 40px;
                background: transparent;
                border-bottom: 1px solid var(--c-green-pale, #eafec9);
                color: var(--c-green-pale, #eafec9);
                font-family: var(--font-body, 'Outfit', sans-serif);
                font-weight: 400;
                font-size: 16px;
                line-height: 1;
                padding: 0 0 10px 0;
                outline: none;
                transition: border-color .2s ease;
            }
            .subscribe__input::placeholder {
                color: rgba(245, 255, 230, 0.55);
            }
            .subscribe__input:focus {
                border-color: var(--c-green-light, #bef970);
            }
            .subscribe__btn {
                height: 40px;
                font-size: 18px;
                clip-path: polygon(0 0, calc(100% - 11px) 0, 100% 11px, 100% 100%, 0 100%);
                background-color: var(--c-green, #99ee2d);
                color: #111111;
                border: none;
                cursor: pointer;
                transition: filter .2s ease, transform .15s ease;
            }
            .subscribe__btn:hover {
                filter: drop-shadow(0 0 26px rgba(153, 238, 45, 0.6)) brightness(1.07);
            }
            .subscribe__msg {
                font-family: var(--font-body, 'Outfit', sans-serif);
                font-size: 14px;
                margin-top: -24px;
                min-height: 20px;
            }
            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }
            @media (max-width: 640px) {
                .subscribe__form {
                    flex-direction: column;
                    align-items: center;
                    gap: 24px;
                }
                .subscribe__field {
                    flex: none;
                    width: 100%;
                    max-width: 320px;
                }
            }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('<?php echo esc_js( $form_id ); ?>');
            var msg = document.getElementById('subscribeMsg-<?php echo esc_js( $this->get_id() ); ?>');
            var successMsg = '<?php echo esc_js( $success_message ); ?>';
            
            if (!form) return;
            
            var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                var input = form.querySelector('.subscribe__input');
                var email = input.value.trim();
                
                // Очищаем предыдущее сообщение
                msg.textContent = '';
                msg.classList.remove('error', 'success');
                
                // Валидация email
                if (!email) {
                    msg.textContent = 'Please enter your email address.';
                    msg.classList.add('error');
                    input.focus();
                    return;
                }
                
                if (!EMAIL_RE.test(email)) {
                    msg.textContent = 'Please enter a valid email address.';
                    msg.classList.add('error');
                    input.focus();
                    return;
                }
                
                // Отправка AJAX запроса
                var submitBtn = form.querySelector('.subscribe__btn');
                var originalText = submitBtn.querySelector('.btn__text').textContent;
                submitBtn.querySelector('.btn__text').textContent = '...';
                submitBtn.disabled = true;
                
                var formData = new FormData();
                formData.append('action', 'subscribe_newsletter');
                formData.append('email', email);
                formData.append('nonce', '<?php echo wp_create_nonce( 'subscribe_nonce' ); ?>');
                
                fetch('<?php echo admin_url( 'admin-ajax.php' ); ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.success) {
                        msg.textContent = successMsg;
                        msg.classList.add('success');
                        input.value = '';
                    } else {
                        msg.textContent = data.data.message || 'Something went wrong. Please try again.';
                        msg.classList.add('error');
                    }
                    submitBtn.querySelector('.btn__text').textContent = originalText;
                    submitBtn.disabled = false;
                })
                .catch(function() {
                    msg.textContent = 'Network error. Please try again.';
                    msg.classList.add('error');
                    submitBtn.querySelector('.btn__text').textContent = originalText;
                    submitBtn.disabled = false;
                });
            });
        });
        </script>
        
        <?php
    }

    protected function content_template() {
        ?>
        <section class="subscribe">
            <div class="subscribe__bg">
                <img class="subscribe__bg-img" src="<?php echo get_template_directory_uri(); ?>/wp-content/uploads/2026/04/img/subscribe-bg.png" alt="">
                <div class="subscribe__shine subscribe__shine--left"></div>
                <div class="subscribe__shine subscribe__shine--right"></div>
                <div class="subscribe__gradient subscribe__gradient--top"></div>
                <div class="subscribe__gradient subscribe__gradient--bottom"></div>
            </div>
            <div class="subscribe__content">
                <h2 class="subscribe__title">Subscribe and receive our newsletter<br>to follow the news</h2>
                <form class="subscribe__form">
                    <div class="subscribe__field">
                        <input class="subscribe__input" type="email" placeholder="Enter Email Address">
                    </div>
                    <button class="btn btn--green btn--sm subscribe__btn" type="submit">
                        <span class="btn__text">Send</span>
                    </button>
                </form>
                <p class="subscribe__msg"></p>
            </div>
        </section>
        <?php
    }
}