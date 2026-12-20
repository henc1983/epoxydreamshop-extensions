(($)=>{
let searchTimeout;

// 1. Gépelés figyelése és Debounce (késleltetés)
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

// 2. AJAX kérés végrehajtása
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

// 3. Click Outside (Mellékattintás kezelése)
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
})(jQuery);