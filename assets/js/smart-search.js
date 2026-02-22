/**
 * Custom Woo Search – Frontend JS
 */
(function ($) {
    'use strict';

    var DEBOUNCE_MS = 280;

    function debounce(fn, delay) {
        var timer;
        return function () {
            var args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () { fn.apply(null, args); }, delay);
        };
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    /**
     * Evidenzia il termine cercato nel testo
     */
    function highlight(text, term) {
        if (!term) return escapeHtml(text);
        var escaped = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        var regex = new RegExp('(' + escaped + ')', 'gi');
        return escapeHtml(text).replace(regex, '<mark style="background:transparent;font-weight:700;">$1</mark>');
    }

    /**
     * Costruisce l'HTML di un singolo risultato
     */
    function buildResultHTML(item, settings, term) {
        var target  = settings.target || '_self';
        var badgeMap = {
            product:  'Prodotto',
            category: 'Categoria',
            tag:      'Tag'
        };

        var thumbHTML = '';
        if (settings.show_thumbnail === 'yes' && item.type === 'product' && item.thumb) {
            thumbHTML = '<img class="bws-result-thumb" src="' + escapeHtml(item.thumb) + '" alt="" loading="lazy">';
        }

        var badgeHTML = '';
        if (settings.show_type_badge === 'yes') {
            badgeHTML = '<span class="bws-badge bws-badge--' + escapeHtml(item.type) + '">' +
                (badgeMap[item.type] || item.type) + '</span>';
        }

        var priceHTML = '';
        if (settings.show_price === 'yes' && item.type === 'product' && item.price) {
            priceHTML = '<span class="bws-result-price">' + item.price + '</span>';
        }

        return '<a class="bws-result-item" href="' + escapeHtml(item.url) + '" target="' + escapeHtml(target) + '" role="option">' +
            thumbHTML +
            '<span class="bws-result-body">' +
                '<span class="bws-result-name">' + highlight(item.label, term) + '</span>' +
                '<span class="bws-result-meta">' + badgeHTML + priceHTML + '</span>' +
            '</span>' +
        '</a>';
    }

    /**
     * Inizializza un singolo widget
     */
    function initWidget(wrap) {
        var $wrap     = $(wrap);
        var settings  = $wrap.data('settings');
        var $input    = $wrap.find('.bws-search-input');
        var $dropdown = $wrap.find('.bws-dropdown');
        var $btn      = $wrap.find('.bws-search-btn');
        var minChars  = parseInt(settings.min_chars, 10) || 3;
        var activeIdx = -1;
        var lastTerm  = '';
        var xhr       = null;

        function openDropdown() { $dropdown.addClass('bws-open'); }
        function closeDropdown() { $dropdown.removeClass('bws-open'); activeIdx = -1; }

        function getItems() { return $dropdown.find('.bws-result-item'); }

        function highlightItem(idx) {
            var $items = getItems();
            $items.removeClass('bws-active');
            if (idx >= 0 && idx < $items.length) {
                $items.eq(idx).addClass('bws-active').focus();
            }
        }

        var doSearch = debounce(function (term) {
            if (term === lastTerm) return;
            lastTerm = term;

            if (term.length < minChars) {
                closeDropdown();
                $dropdown.html('');
                return;
            }

            if (xhr) xhr.abort();

            $dropdown.html('<div class="bws-dropdown-loading">Ricerca in corso…</div>');
            openDropdown();

            xhr = $.ajax({
                url:    BWS_Ajax.ajaxurl,
                method: 'POST',
                data:   {
                    action:   'bws_live_search',
                    nonce:    BWS_Ajax.nonce,
                    term:     term,
                    settings: settings
                },
                success: function (response) {
                    if (!response.success || !response.data || response.data.length === 0) {
                        $dropdown.html('<div class="bws-no-results">Nessun risultato per "<strong>' + escapeHtml(term) + '</strong>"</div>');
                        openDropdown();
                        return;
                    }
                    var html = '';
                    $.each(response.data, function (i, item) {
                        html += buildResultHTML(item, settings, term);
                    });
                    $dropdown.html(html);
                    openDropdown();
                    activeIdx = -1;
                },
                error: function (jqXHR, status) {
                    if (status === 'abort') return;
                    $dropdown.html('<div class="bws-no-results">Errore durante la ricerca.</div>');
                }
            });
        }, DEBOUNCE_MS);

        // Input event
        $input.on('input', function () {
            doSearch($(this).val().trim());
        });

        // Tasto invio sul bottone → redirect pagina ricerca WooCommerce
        $btn.on('click', function () {
            var val = $input.val().trim();
            if (val.length >= minChars) {
                var shopUrl = typeof wc_add_to_cart_params !== 'undefined'
                    ? wc_add_to_cart_params.wc_ajax_url
                    : '';
                window.location.href = '/?s=' + encodeURIComponent(val) + '&post_type=product';
            }
        });

        // Invio dall'input
        $input.on('keydown', function (e) {
            var $items = getItems();
            var len = $items.length;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIdx = Math.min(activeIdx + 1, len - 1);
                highlightItem(activeIdx);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIdx = Math.max(activeIdx - 1, -1);
                if (activeIdx === -1) $input.focus();
                else highlightItem(activeIdx);
            } else if (e.key === 'Enter') {
                if (activeIdx >= 0 && activeIdx < len) {
                    e.preventDefault();
                    $items.eq(activeIdx)[0].click();
                } else if ($input.val().trim().length >= minChars) {
                    window.location.href = '/?s=' + encodeURIComponent($input.val().trim()) + '&post_type=product';
                }
            } else if (e.key === 'Escape') {
                closeDropdown();
                $input.focus();
            }
        });

        // Click fuori → chiudi
        $(document).on('click.bws', function (e) {
            if (!$(e.target).closest($wrap).length) {
                closeDropdown();
            }
        });

        // Click su un risultato con link esterno (target blank)
        $dropdown.on('click', '.bws-result-item', function () {
            closeDropdown();
        });

        // Focus torna sull'input da tastiera
        $dropdown.on('keydown', '.bws-result-item', function (e) {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIdx = Math.min(activeIdx + 1, getItems().length - 1);
                highlightItem(activeIdx);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIdx--;
                if (activeIdx < 0) { activeIdx = -1; $input.focus(); }
                else highlightItem(activeIdx);
            } else if (e.key === 'Escape') {
                closeDropdown();
                $input.focus();
            }
        });
    }

    // ── Init ──────────────────────────────────────────────────────
    function init() {
        $('.bws-smart-search').each(function () {
            if (!$(this).data('bws-init')) {
                $(this).data('bws-init', true);
                initWidget(this);
            }
        });
    }

    $(document).ready(init);

    // Supporto Elementor editor
    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/bws_smart_search.default', function ($scope) {
                initWidget($scope.find('.bws-smart-search')[0]);
            });
        });
    }

}(jQuery));
