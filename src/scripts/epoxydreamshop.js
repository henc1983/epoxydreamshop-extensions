import EpoxyDreamShopForms from "./components/forms";


class LayoutForm extends EpoxyDreamShopForms {
    constructor(elem) {
        super(elem);

        if(!elem) return;
        
        
    }

    radioBtnChange(e) {
        this.radioBtns.forEach( (btn) => {
            btn.classList.remove('checked');
        });

        const newBtn = e.target.closest('.radio-btn');
        newBtn.classList.add('checked');

        this.form.submit();
    }
}

document.addEventListener('DOMContentLoaded', () => {

    const layout = document.querySelector('.mex-view-layout');
    const orderForm = document.querySelector('#woocommerce-ordering');

    if(layout) {
        new LayoutForm( layout );
    }
});


(($)=>{
    let resizeTimer = null;
    let searchTimeout = null;
    
    
    const $screenForm = $("form[id='epoxydreamshop-mediaquery-form']");
    
    const layout = document.querySelector('#epoxydreamshop-layout-form-wrapper');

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
    
    $( '[data-close="modal"]' ).on( 'click' , function(){
        
    });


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

    if(layout) {
        new LayoutForm( layout );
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


    // $('[href="#"], [href=""]').on('click' , function(event){
    //     event.stopImmediatePropagation();
    //     event.preventDefault();
    // } );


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


})(jQuery)