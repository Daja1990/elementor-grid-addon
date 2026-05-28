<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Icebaker_Custom_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'icebaker_grid'; }
    public function get_title() { return 'Icebaker Product Grid'; }
    public function get_icon() { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'general' ]; }

    public function get_style_depends() { return [ 'grid-widget-style' ]; }
    public function get_script_depends() { return [ 'grid-widget-script' ]; }

    protected function register_controls() {
        // --- CONTENT SECTION ---
        $this->start_controls_section('section_content', ['label' => 'Products']);
        $repeater = new \Elementor\Repeater();

        $repeater->add_control('design_type', [
            'label' => 'Design Type',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'design-1',
            'options' => [
                'design-1' => 'Fancy Design',
                'design-2' => 'Simple Design',
            ],
        ]);

        // PROMO BOX CONTROLS
        $repeater->add_control('promo_text', [
            'label' => 'Promo Text (HTML allowed)',
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => '',
            'condition' => ['design_type' => 'design-2'],
        ]);

        // INDIVIDUAL COLOR CONTROL (Per Item)
        $repeater->add_control('promo_text_color', [
            'label' => 'Promo Text Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'condition' => ['design_type' => 'design-2'],
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}} h2' => 'color: {{VALUE}} !important;',
            ],
        ]);

        $repeater->add_control('promo_bg', [
            'label' => 'Promo Background Image',
            'type' => \Elementor\Controls_Manager::MEDIA,
            'condition' => ['design_type' => 'design-2'],
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}}.ice-promo-box' => 'background-image: url({{URL}});',
            ],
        ]);

        // PRODUCT CONTROLS
        $repeater->add_control('badge_text', [ 'label' => 'Badge Text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'condition' => ['design_type!' => 'design-2'] ]);
        $repeater->add_control('product_image', [ 'label' => 'Product Image', 'type' => \Elementor\Controls_Manager::MEDIA, 'condition' => ['design_type!' => 'design-2'] ]);
        $repeater->add_control('title_main', [ 'label' => 'Main Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'condition' => ['design_type!' => 'design-2'] ]);
        $repeater->add_control('title_sub', [ 'label' => 'Sub Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'condition' => ['design_type!' => 'design-2'] ]);
        $repeater->add_control('description', [ 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'condition' => ['design_type!' => 'design-2'] ]);
        
        $repeater->add_control('icon_type', [
            'label' => 'Icon for Subtitle',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'none',
            'options' => [
                'none'      => 'No Icon',
                'cow-icon'  => 'Cow Icon',
                'leaf-icon' => 'Leaf Icon',
            ],
            'condition' => ['design_type!' => 'design-2'],
        ]);

        $repeater->add_control('product_information', [
            'label' => 'Product Information',
            'type' => \Elementor\Controls_Manager::WYSIWYG,
            'condition' => ['design_type' => 'design-1'],
        ]);

        $repeater->add_control('nutrition_text', [
            'label' => 'Næringsindhold (Label | Value)',
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'condition' => ['design_type' => 'design-1'],
        ]);

        $repeater->add_control('barcode_image', [ 'label' => 'Barcode Image', 'type' => \Elementor\Controls_Manager::MEDIA, 'condition' => ['design_type' => 'design-1'] ]);

        $repeater->add_control('contact_name', [
            'label' => 'Contact Name',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Ismejeriet Thy',
            'condition' => ['design_type' => 'design-1'],
        ]);

        $repeater->add_control('contact_address', [
            'label' => 'Contact Address',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Hundborgvej 139 | 7700 Thisted | info@icebakers.dk',
            'condition' => ['design_type' => 'design-1'],
        ]);

        $repeater->add_control('div_item_style', [ 'type' => \Elementor\Controls_Manager::DIVIDER, 'condition' => ['design_type!' => 'design-2'] ]);
        
        // BOX BACKGROUND COLOR (For both Design Types)
        $repeater->add_control('item_bg_color', [
            'label' => 'Box Background Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}} !important;',
            ],
        ]);

        $this->add_control('product_list', [
            'label' => 'Product Items',
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'title_field' => '{{{ design_type === "design-2" ? promo_text.replace(/<br>/g, " ") : title_main + " " + title_sub }}}',
        ]);
        
        $this->end_controls_section();

        // --- STYLE TAB ---
        $this->start_controls_section('section_style_main_text', [ 'label' => 'Main Grid Text Styling', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ]);
        $this->add_control('heading_main_title', [ 'label' => 'Main Title', 'type' => \Elementor\Controls_Manager::HEADING ]);
        $this->add_control('color_main_title', [ 'label' => 'Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ice-box-title-main' => 'color: {{VALUE}};' ]]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'typo_main_title', 'selector' => '{{WRAPPER}} .ice-box-title-main' ]);
        $this->add_control('div_main_1', [ 'type' => \Elementor\Controls_Manager::DIVIDER ]);
        $this->add_control('heading_sub_title', [ 'label' => 'Sub Title', 'type' => \Elementor\Controls_Manager::HEADING ]);
        $this->add_control('color_sub_title', [ 'label' => 'Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ice-box-title-sub' => 'color: {{VALUE}};' ]]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'typo_sub_title', 'selector' => '{{WRAPPER}} .ice-box-title-sub' ]);
        $this->add_control('div_main_2', [ 'type' => \Elementor\Controls_Manager::DIVIDER ]);
        $this->add_control('heading_badge', [ 'label' => 'Badge', 'type' => \Elementor\Controls_Manager::HEADING ]);
        $this->add_control('color_badge', [ 'label' => 'Text Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ice-box-badge' => 'color: {{VALUE}};' ]]);
        $this->add_control('bg_color_badge', [ 'label' => 'Background Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ice-box-badge' => 'background-color: {{VALUE}};' ]]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'typo_badge', 'selector' => '{{WRAPPER}} .ice-box-badge' ]);
        $this->add_control('div_main_3', [ 'type' => \Elementor\Controls_Manager::DIVIDER ]);
        $this->add_control('heading_description', [ 'label' => 'Description', 'type' => \Elementor\Controls_Manager::HEADING ]);
        $this->add_control('color_description', [ 'label' => 'Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ice-box-description' => 'color: {{VALUE}};' ]]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'typo_description', 'selector' => '{{WRAPPER}} .ice-box-description' ]);
        $this->end_controls_section();

        // SIMPLE DESIGN STYLE SECTION (Typography preserved, Color control removed)
        $this->start_controls_section('section_style_promo', [ 'label' => 'Simple Design Text Styling', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 
            'name' => 'typo_promo_text', 
            'selector' => '{{WRAPPER}} .ice-promo-box h2' 
        ]);
        $this->end_controls_section();

        $this->start_controls_section('section_style_popup', [ 'label' => 'Popup Styling', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ]);
        $this->add_control('bg_color_popup', [ 'label' => 'Popup Background Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ice-modal-content' => 'background-color: {{VALUE}} !important;' ]]);
        $this->add_control('heading_pop_title', [ 'label' => 'Header Title', 'type' => \Elementor\Controls_Manager::HEADING ]);
        $this->add_control('color_pop_title', [ 'label' => 'Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .modal-product-title' => 'color: {{VALUE}};' ]]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'typo_pop_title', 'selector' => '{{WRAPPER}} .modal-product-title' ]);
        $this->add_control('div_pop_1', [ 'type' => \Elementor\Controls_Manager::DIVIDER ]);
        $this->add_control('heading_pop_content', [ 'label' => 'Normal Text & Nutrition Info', 'type' => \Elementor\Controls_Manager::HEADING ]);
        $this->add_control('color_pop_content', [ 'label' => 'Color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .modal-product-info-content, {{WRAPPER}} .modal-product-info-content *, {{WRAPPER}} .nutrition-table, {{WRAPPER}} .nutrition-table td, {{WRAPPER}} .nutrition-table th' => 'color: {{VALUE}} !important;' ]]);
        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [ 'name' => 'typo_pop_content', 'selector' => '{{WRAPPER}} .modal-product-info-content, {{WRAPPER}} .modal-product-info-content p, {{WRAPPER}} .nutrition-table td, {{WRAPPER}} .nutrition-table th' ]);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if ( empty( $settings['product_list'] ) ) return;
        ?>
        <div class="ice-grid-container">
            <?php foreach ( $settings['product_list'] as $index => $item ) : 
                $modal_id = 'modal-' . $this->get_id() . '-' . $index; 
                $repeater_item_key = 'elementor-repeater-item-' . $item['_id']; 
                ?>
                <div class="ice-item-wrapper">
                    <?php if ( $item['design_type'] === 'design-2' ) : ?>
                        <div class="ice-promo-box <?php echo esc_attr($repeater_item_key); ?>">
                             <h2><?php echo $item['promo_text']; ?></h2>
                        </div>
                    <?php else : ?>
                        <div class="custom-ice-box <?php echo esc_attr($repeater_item_key); ?>" <?php if($item['design_type'] === 'design-1') echo 'onclick="toggleIceModal(\''.$modal_id.'\')"'; ?>>
                            <?php if(!empty($item['badge_text'])): ?><div class="ice-box-badge"><?php echo esc_html($item['badge_text']); ?></div><?php endif; ?>
                            <div class="ice-box-image"><?php if(!empty($item['product_image']['url'])): ?><img src="<?php echo esc_url($item['product_image']['url']); ?>" alt="Product"><?php endif; ?></div>
                            <div class="ice-box-content">
                                <div class="ice-box-subtitle-wrapper">
                                    <h2 class="ice-box-title-main"><?php echo esc_html($item['title_main']); ?></h2>
                                    <h2 class="ice-box-title-sub <?php echo esc_attr($item['icon_type']); ?>"><?php echo esc_html($item['title_sub']); ?></h2>
                                </div>
                                <p class="ice-box-description"><?php echo esc_html($item['description']); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $item['design_type'] === 'design-1' ) : ?>
                    <div id="<?php echo $modal_id; ?>" class="ice-modal-overlay">
                        <div class="ice-modal-content">
                            <button class="close-btn" onclick="toggleIceModal('<?php echo $modal_id; ?>')">&times;</button>
                            <div class="modal-flex">
                                <div class="modal-info">
                                    <h2 class="modal-product-title"><?php echo esc_html($item['title_main'] . ' ' . $item['title_sub']); ?></h2>
                                    <div class="modal-product-info-content"><?php echo wp_kses_post( $item['product_information'] ); ?></div>
                                </div>
                                <div class="modal-table">
                                    <table class="nutrition-table">
                                        <thead><tr><th>Næringsindhold</th><th>(pr 100 g)</th></tr></thead>
                                        <tbody>
                                            <?php 
                                            if (!empty($item['nutrition_text'])) {
                                                $lines = explode("\n", str_replace("\r", "", $item['nutrition_text']));
                                                foreach ($lines as $line) {
                                                    if (trim($line) === '') continue;
                                                    $parts = explode('|', $line);
                                                    echo '<tr><td>' . esc_html(trim($parts[0])) . '</td><td>' . esc_html(trim($parts[1] ?? '')) . '</td></tr>';
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="footer-item contact-info">
                                    <p><b><?php echo esc_html($item['contact_name']); ?></b></p>
                                    <p><?php echo esc_html($item['contact_address']); ?></p>
                                </div>
                                <div class="footer-item barcode-wrapper">
                                    <?php if(!empty($item['barcode_image']['url'])): ?><img src="<?php echo esc_url($item['barcode_image']['url']); ?>" class="barcode"><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}