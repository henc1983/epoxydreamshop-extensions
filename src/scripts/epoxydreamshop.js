(($)=>{
    let resizeTimer = null;
    let searchTimeout = null;
    var fragmentRefreshTimer;
    var isUpdatingFromMinicart = false;
    
    
    const $screenForm = $("form[id='epoxydreamshop-mediaquery-form']");

    $.fn.onScrollContent = function(scroll, scrollDownOffset = 500, scrollUpOffset = 300) {
        return this.each(function(){
            if(scroll >= scrollDownOffset) {
                if(!$(this).hasClass('scrolled')) {
                    $(this).addClass('scrolled');
                }
            } 
            else if(scroll <= scrollUpOffset){
                $(this).removeClass('scrolled');
            } 
            else {
                $(this).removeClass('scrolled');
            }
        });
    }

    $( window ).on( 'scroll' , function(){
        let scroll = $( window ).scrollTop();
        let height = $('#main-header').height();
        $('#main-header, #main-header .main-header__megamenu-container').onScrollContent(scroll, height, height);     
    });



    function triggerDebouncedFragmentRefresh() {
        // Ha épp a mini-cartból történt a törlés, nem kell újra frissíteni a fragmenteket
        if ( isUpdatingFromMinicart ) {
            isUpdatingFromMinicart = false;
            return;
        }

        clearTimeout(fragmentRefreshTimer);
        fragmentRefreshTimer = setTimeout(function() {
            $(document.body).trigger('wc_fragment_refresh');
        }, 500);
    }
    
    
    function executeAjaxSearch(term, $container) {
        $.ajax({
            url: wp_ajax_obj.ajax_url, // A WordPress AJAX elérési útja (lentebb írom, hogyan kell beállítani)
            type: 'POST',
            data: {
                nonce: wp_ajax_obj.nonce, // PHP oldali függvény neve
                action: 'epoxydream_ajax_search', // PHP oldali függvény neve
                keyword: term
            },
            success: function(response) {
                // Ha van találat, beillesztjük, ha nincs, üresen hagyjuk vagy hibaüzenet
                if (response.success && response.data) {
                    $container.html(response.data);
                } else {
                    $container.html('<div class="no-results">Nincs találat.</div>');
                }
            },
            error: function() {
                $container.html('<div class="search-error">Hiba történt a keresés során.</div>');
            }
        });
    }

    $( window ).on( 'resize' , function() {

        if (!$screenForm.length) return;
    
        clearTimeout(resizeTimer);
    
        resizeTimer = setTimeout(function() {
            
            let screen = $(window).width() >= 1119 ? 'desktop' : 'mobile';
            let $formInput = $screenForm.find('input[type="hidden"]');
    
            if ($formInput.val() !== screen) {
                $formInput.val(screen);
                $screenForm.trigger('submit');
            }
    
        }, 200);
    });

    $(document).keyup(function(e) {
      if (e.keyCode == 27) $('.open').removeClass('open');
    });


    $('.ajax-searchbar').on('input', '.search-field', function() {
        const $input = $(this);
        const $searchBar = $input.closest('.ajax-searchbar');
        const $resultContainer = $searchBar.find('.result-container');
        const searchTerm = $.trim($input.val());

        // Időzítő alaphelyzetbe állítása minden gépelésnél
        clearTimeout(searchTimeout);

        if (searchTerm.length >= 3) {
            $resultContainer.addClass('open');
            
            // Animáció vagy "Betöltés..." szöveg megjelenítése, amíg vár a szerverre
            $resultContainer.html('<div class="search-loading">Keresés...</div>');

            // 300 ms várakozás, mielőtt elküldjük a kérést (Debounce)
            searchTimeout = setTimeout(function() {
                executeAjaxSearch(searchTerm, $resultContainer);
            }, 300);

        } else {
            $resultContainer.removeClass('open').html('');
        }
    });

    $(document).on('click', function(event) {
        // Ha nem a keresőre vagy annak belsejére kattintott a felhasználó
        if (!$(event.target).closest('.ajax-searchbar').length) {
            $('.result-container').removeClass('open');
        }
    });

    // Ha újra belekattint a mezőbe és van benne elég karakter, nyíljon meg újra
    $('.ajax-searchbar').on('click', '.search-field', function() {
        if ($.trim($(this).val()).length >= 3) {
            $(this).closest('.ajax-searchbar').find('.result-container').addClass('open');
        }
    });

    // 1. IRÁNY: Cart/Checkout -> Mini-cart frissítése (debounce-szal)
    $(document.body).on('updated_cart_totals updated_checkout', function() {
        triggerDebouncedFragmentRefresh();
    });

    // 2. IRÁNY: Mini-cart törlés -> Cart/Checkout oldal frissítése
    $(document.body).on('removed_from_cart', function() {
        isUpdatingFromMinicart = true;

        // Ha a Kosár (Cart) oldalon vagyunk:
        if ( $('form.woocommerce-cart-form').length > 0 ) {
            // Ez a hivatalos WooCommerce esemény a kosár táblázat AJAX újratöltéséhez
            $(document.body).trigger('wc_update_cart');
        }

        // Ha a Pénztár (Checkout) oldalon vagyunk:
        if ( $('form.checkout').length > 0 ) {
            // Ez frissíti a pénztár összesítő táblázatát és szállítási módjait
            $(document.body).trigger('update_checkout');
        }
    });

})(jQuery)