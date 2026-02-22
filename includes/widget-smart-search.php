<?php
namespace Boreale\WooSearch;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if (!defined('ABSPATH'))
    exit;

class Widget_Smart_Search extends Widget_Base
{

    public function get_name()
    {
        return 'bws_smart_search';
    }
    public function get_title()
    {
        return __('Smart Search WooCommerce', 'custom-woo-search');
    }
    public function get_icon()
    {
        return 'eicon-search';
    }
    public function get_categories()
    {
        return ['woocommerce-elements', 'general'];
    }
    public function get_keywords()
    {
        return ['search', 'woocommerce', 'prodotti', 'ricerca', 'boreale'];
    }

    protected function register_controls()
    {

        /* ═══════════════════════════════════════════════
           SEZIONE: IMPOSTAZIONI RICERCA
        ═══════════════════════════════════════════════ */
        $this->start_controls_section('section_search_settings', [
            'label' => __('Impostazioni Ricerca', 'custom-woo-search'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('placeholder_text', [
            'label' => __('Testo Placeholder', 'custom-woo-search'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Cerca prodotti…', 'custom-woo-search'),
            'placeholder' => __('Cerca prodotti…', 'custom-woo-search'),
        ]);

        $this->add_control('min_chars', [
            'label' => __('Caratteri minimi per la ricerca', 'custom-woo-search'),
            'type' => Controls_Manager::NUMBER,
            'default' => 3,
            'min' => 1,
            'max' => 5,
        ]);

        $this->add_control('max_results', [
            'label' => __('Max risultati nel dropdown', 'custom-woo-search'),
            'type' => Controls_Manager::NUMBER,
            'default' => 4,
            'min' => 1,
            'max' => 10,
        ]);

        $this->add_control('show_thumbnail', [
            'label' => __('Mostra thumbnail prodotto', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Sì', 'custom-woo-search'),
            'label_off' => __('No', 'custom-woo-search'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('show_price', [
            'label' => __('Mostra prezzo prodotto', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Sì', 'custom-woo-search'),
            'label_off' => __('No', 'custom-woo-search'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('open_in_new_tab', [
            'label' => __('Apri link in nuova scheda', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════
           SEZIONE: FILTRI
        ═══════════════════════════════════════════════ */
        $this->start_controls_section('section_filters', [
            'label' => __('Filtri di Ricerca', 'custom-woo-search'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('search_products', [
            'label' => __('Cerca per Nome Prodotto', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Sì', 'custom-woo-search'),
            'label_off' => __('No', 'custom-woo-search'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('search_categories', [
            'label' => __('Cerca per Categoria', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Sì', 'custom-woo-search'),
            'label_off' => __('No', 'custom-woo-search'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('search_tags', [
            'label' => __('Cerca per Tag', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Sì', 'custom-woo-search'),
            'label_off' => __('No', 'custom-woo-search'),
            'return_value' => 'yes',
            'default' => '',
        ]);

        $this->add_control('show_type_badge', [
            'label' => __('Mostra badge tipo (Prodotto / Categoria / Tag)', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════
           SEZIONE: STILE – BARRA
        ═══════════════════════════════════════════════ */
        $this->start_controls_section('section_style_input', [
            'label' => __('Stile Barra di Ricerca', 'custom-woo-search'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('input_width', [
            'label' => __('Larghezza', 'custom-woo-search'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['%', 'px'],
            'default' => ['unit' => '%', 'size' => 100],
            'selectors' => ['{{WRAPPER}} .bws-search-wrap' => 'width: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('input_height', [
            'label' => __('Altezza input', 'custom-woo-search'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => ['px' => ['min' => 30, 'max' => 100]],
            'default' => ['unit' => 'px', 'size' => 50],
            'selectors' => [
                '{{WRAPPER}} .bws-search-input' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .bws-search-btn' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('input_padding', [
            'label' => __('Padding input', 'custom-woo-search'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => ['{{WRAPPER}} .bws-search-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_control('input_bg_color', [
            'label' => __('Colore sfondo', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .bws-search-input' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('input_text_color', [
            'label' => __('Colore testo', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .bws-search-input' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('input_placeholder_color', [
            'label' => __('Colore placeholder', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#aaaaaa',
            'selectors' => ['{{WRAPPER}} .bws-search-input::placeholder' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'input_typography',
            'selector' => '{{WRAPPER}} .bws-search-input',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'input_border',
            'selector' => '{{WRAPPER}} .bws-search-input',
        ]);

        $this->add_responsive_control('input_border_radius', [
            'label' => __('Border Radius', 'custom-woo-search'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .bws-search-input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .bws-search-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'input_box_shadow',
            'selector' => '{{WRAPPER}} .bws-search-wrap',
        ]);

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════
           SEZIONE: STILE – BOTTONE
        ═══════════════════════════════════════════════ */
        $this->start_controls_section('section_style_button', [
            'label' => __('Stile Bottone Ricerca', 'custom-woo-search'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('show_button', [
            'label' => __('Mostra bottone', 'custom-woo-search'),
            'type' => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('button_icon_color', [
            'label' => __('Colore icona', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .bws-search-btn svg' => 'fill: {{VALUE}}; stroke: {{VALUE}};'],
            'condition' => ['show_button' => 'yes'],
        ]);

        $this->add_control('button_bg_color', [
            'label' => __('Colore sfondo bottone', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2271b1',
            'selectors' => ['{{WRAPPER}} .bws-search-btn' => 'background-color: {{VALUE}};'],
            'condition' => ['show_button' => 'yes'],
        ]);

        $this->add_control('button_hover_bg_color', [
            'label' => __('Colore sfondo hover', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .bws-search-btn:hover' => 'background-color: {{VALUE}};'],
            'condition' => ['show_button' => 'yes'],
        ]);

        $this->add_responsive_control('button_border_radius', [
            'label' => __('Border Radius Bottone', 'custom-woo-search'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .bws-search-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
            'condition' => ['show_button' => 'yes'],
        ]);

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════
           SEZIONE: STILE – DROPDOWN
        ═══════════════════════════════════════════════ */
        $this->start_controls_section('section_style_dropdown', [
            'label' => __('Stile Dropdown Risultati', 'custom-woo-search'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('dropdown_bg_color', [
            'label' => __('Sfondo dropdown', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .bws-dropdown' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'dropdown_border',
            'selector' => '{{WRAPPER}} .bws-dropdown',
        ]);

        $this->add_responsive_control('dropdown_border_radius', [
            'label' => __('Border Radius Dropdown', 'custom-woo-search'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .bws-dropdown' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'dropdown_box_shadow',
            'selector' => '{{WRAPPER}} .bws-dropdown',
        ]);

        $this->add_control('result_text_color', [
            'label' => __('Colore testo risultati', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .bws-result-name' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'result_typography',
            'label' => __('Tipografia risultati', 'custom-woo-search'),
            'selector' => '{{WRAPPER}} .bws-result-name',
        ]);

        $this->add_control('result_hover_bg', [
            'label' => __('Sfondo hover singolo risultato', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#f5f5f5',
            'selectors' => ['{{WRAPPER}} .bws-result-item:hover' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('result_divider_color', [
            'label' => __('Colore divisore', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#eeeeee',
            'selectors' => ['{{WRAPPER}} .bws-result-item + .bws-result-item' => 'border-top: 1px solid {{VALUE}};'],
        ]);

        $this->add_control('price_color', [
            'label' => __('Colore prezzo', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .bws-result-price' => 'color: {{VALUE}};'],
        ]);

        // Badge colors
        $this->add_control('badge_product_color', [
            'label' => __('Colore badge Prodotto', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2271b1',
            'selectors' => ['{{WRAPPER}} .bws-badge--product' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('badge_category_color', [
            'label' => __('Colore badge Categoria', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#46b450',
            'selectors' => ['{{WRAPPER}} .bws-badge--category' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('badge_tag_color', [
            'label' => __('Colore badge Tag', 'custom-woo-search'),
            'type' => Controls_Manager::COLOR,
            'default' => '#f0ad4e',
            'selectors' => ['{{WRAPPER}} .bws-badge--tag' => 'background-color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $target = $settings['open_in_new_tab'] === 'yes' ? '_blank' : '_self';
        $min_chars = absint($settings['min_chars'] ?? 3);

        // Passa le impostazioni al JS via data attributes
        $data_settings = esc_attr(wp_json_encode([
            'search_products' => $settings['search_products'],
            'search_categories' => $settings['search_categories'],
            'search_tags' => $settings['search_tags'],
            'max_results' => $settings['max_results'],
            'show_thumbnail' => $settings['show_thumbnail'],
            'show_price' => $settings['show_price'],
            'show_type_badge' => $settings['show_type_badge'],
            'target' => $target,
            'min_chars' => $min_chars,
        ]));

        $show_btn = $settings['show_button'] === 'yes';
        $btn_class = $show_btn ? '' : ' bws-no-button';
        ?>
        <div class="bws-smart-search<?php echo esc_attr($btn_class); ?>" data-settings="<?php echo $data_settings; ?>">
            <div class="bws-search-wrap">
                <input type="search" class="bws-search-input"
                    placeholder="<?php echo esc_attr($settings['placeholder_text']); ?>" autocomplete="off"
                    aria-label="<?php esc_attr_e('Cerca prodotti', 'custom-woo-search'); ?>">
                <?php if ($show_btn): ?>
                    <button class="bws-search-btn" aria-label="<?php esc_attr_e('Cerca', 'custom-woo-search'); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                <?php endif; ?>
            </div>
            <div class="bws-dropdown" role="listbox"
                aria-label="<?php esc_attr_e('Risultati ricerca', 'custom-woo-search'); ?>"></div>
        </div>
        <?php
    }
}
