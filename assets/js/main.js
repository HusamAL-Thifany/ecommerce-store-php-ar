// assets/js/main.js

// assets/js/main.js

$(document).ready(function() {
    // معالجة النقر على زر "أضف إلى السلة"
    $('.add-to-cart-btn').on('click', function() {
        var productId = $(this).data('product-id');
        var quantity = $(this).closest('.product-details').find('#quantity').val(); // لصفحة المنتج
        if (!quantity) { // للشبكات أو القوائم، حيث قد لا يوجد حقل كمية
            quantity = 1; // الافتراضي هو 1 إذا لم يتم تحديد الكمية
        }


        console.log("Adding Product ID:", productId, "Quantity:", quantity); // للتحقق في الكونسول

        if (productId) {
            $.ajax({
                url: 'add_to_cart.php', // ملف PHP الذي سيقوم بإضافة المنتج للسلة
                method: 'POST',
                data: {
                    product_id: productId,
                    quantity: quantity
                },
                dataType: 'json', // نتوقع استجابة JSON
                success: function(response) {
                    if (response.status === 'success') {
                        $('#cart-count').text(response.cart_item_count); // تحديث عداد السلة
                        alert(response.message);
                    } else {
                        alert('خطأ: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    console.log("Response Text:", xhr.responseText);
                    alert('حدث خطأ أثناء إضافة المنتج إلى السلة. يرجى المحاولة لاحقاً.');
                }
            });
        } else {
            alert('عذراً، لم يتم العثور على معرف المنتج.');
        }
    });


    // Example: Product quantity change in cart (AJAX placeholder)
    $('.cart-quantity-input').on('change', function() {
        var productId = $(this).data('product-id');
        var newQuantity = $(this).val();

        if (newQuantity < 1) {
            newQuantity = 1;
            $(this).val(1);
        }

        $.ajax({
            url: 'update_cart.php', // This PHP file will handle quantity update
            method: 'POST',
            data: {
                product_id: productId,
                quantity: newQuantity
            },
            success: function(response) {
                if (response.success) {
                    // Update total price dynamically (requires calculating in JS or getting from PHP)
                    $('#cart-total-amount').text(response.new_total + ' ر.س');
                    // Optionally, update individual product price if response includes it
                } else {
                    alert('حدث خطأ أثناء تحديث الكمية: ' + response.message);
                }
            },
            error: function() {
                alert('حدث خطأ في الاتصال بالخادم.');
            }
        });
    });

    // Basic slider functionality (placeholder for a real slider like Slick Carousel)
    // For a real project, consider libraries like Slick Carousel, Owl Carousel, etc.
    // This is just a conceptual placeholder.
    var currentSlide = 0;
    var slides = $('.hero-slider .slide'); // Assuming .hero-slider contains .slide elements
    if (slides.length > 0) {
        slides.hide().first().show();

        setInterval(function() {
            slides.eq(currentSlide).fadeOut(500);
            currentSlide = (currentSlide + 1) % slides.length;
            slides.eq(currentSlide).fadeIn(500);
        }, 5000); // Change slide every 5 seconds
    }
});
