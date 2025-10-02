// Wait for the document to be ready
$(document).ready(function () {
    // Initialize Isotope after the products are loaded
    $('#productGrid').isotope({
        itemSelector: '.isotope-item',
        layoutMode: 'fitRows'
    });
});

// Function to filter products by price
function filterProductsByPrice(min, max) {
    // Use Isotope's filter function to hide/show items
    $('#productGrid').isotope({
        filter: function () {
            var productPrice = parseFloat($(this).data('price'));
            return !isNaN(productPrice) && productPrice >= min && productPrice <= max;
        }
    });
}


$(document).ready(function () {
    // Initialize Isotope after the products are loaded
    $('#productGrid').isotope({
        itemSelector: '.isotope-item',
        layoutMode: 'fitRows'
    });

    // Show all products initially
    $('.isotope-item').show();

    // Add keyup event listener to the search input
    $('#searchInput').keyup(function () {
        // Get the search query
        var searchQuery = $(this).val().trim().toLowerCase();

        // Use Isotope's filter function to hide/show items based on search query
        $('#productGrid').isotope({
            filter: function () {
                var productName = $(this).find('.js-name-b2').text().toLowerCase();
                return productName.includes(searchQuery);
            }
        });
    });
});
$(document).ready(function () {
    // Show all products initially
    $('.isotope-item').show();

    // Category button click event
    $('.category-btn').click(function () {
        var categoryId = $(this).data('category');

        // Check if the button is for "All Products"
        if (categoryId === "all") {
            // Show all products
            $('.isotope-item').show();
        } else {
            // Hide all products
            $('.isotope-item').hide();

            // Show products belonging to the selected category
            $('.category-' + categoryId).show();
        }
    });

    // Additional handling for the "All Products" button
    $('.category-all').click(function () {
        // Show all products when "All Products" is clicked
        $('.isotope-item').show();
    });
});
// Wait for the document to be ready
$(document).ready(function () {
    // Initialize Isotope after the products are loaded
    $('#productGrid').isotope({
        itemSelector: '.isotope-item',
        layoutMode: 'fitRows'
    });
});

// Function to filter products by price
function filterProductsByPrice(min, max) {
    // Use Isotope's filter function to hide/show items
    $('#productGrid').isotope({
        filter: function () {
            var productPrice = parseFloat($(this).data('price'));
            return !isNaN(productPrice) && productPrice >= min && productPrice <= max;
        }
    });
}


$('.gallery-lb').each(function () { // the containers for all your galleries
    $(this).magnificPopup({
        delegate: 'a', // the selector for gallery item
        type: 'image',
        gallery: {
            enabled: true
        },
        mainClass: 'mfp-fade'
    });
});

$('.parallax100').parallax100();
	
$(".js-select2").each(function () {
    $(this).select2({
        minimumResultsForSearch: 20,
        dropdownParent: $(this).next('.dropDownSelect2')
    });
})
