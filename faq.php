<?php
include('header.php');
?>

<style>
    .faq-section {
        background-color: #f8f9fa;
        padding: 50px 20px;
        border-radius: 10px;
    }

    .faq-heading {
        color: #0A1F44;
        font-weight: 700;
        margin-bottom: 40px;
    }

    .faq-item {
        margin-bottom: 20px;
        border: 1px solid #0A1F44;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .faq-header {
        background-color: #0A1F44;
        color: #fff;
        padding: 15px 20px;
        cursor: pointer;
        font-weight: 600;
        margin: 0;
    }

    .faq-body {
        display: none;
        padding: 20px;
        background-color: #fff;
        color: #333;
        line-height: 1.6;
    }

    .faq-header:hover {
        background-color: #0c2b60;
    }
</style>

<div class="container faq-section">
    <h1 class="text-center faq-heading">Frequently Asked Questions</h1>

    <div class="faq-item">
        <h5 class="faq-header">What is your return policy?</h5>
        <div class="faq-body">
            <p>We offer a 30-day return policy. Please make sure the product is in its original condition.</p>
        </div>
    </div>

    <div class="faq-item">
        <h5 class="faq-header">How can I track my order?</h5>
        <div class="faq-body">
            <p>You can track your order using the tracking number provided in the confirmation email.</p>
        </div>
    </div>

    <div class="faq-item">
        <h5 class="faq-header">Do you offer international shipping?</h5>
        <div class="faq-body">
            <p>Yes, we ship to most countries worldwide. Shipping rates and delivery times vary depending on the destination.</p>
        </div>
    </div>
</div>

<script>
    // FAQ accordion logic
    document.querySelectorAll('.faq-header').forEach(header => {
        header.addEventListener('click', () => {
            const body = header.nextElementSibling;
            const isOpen = body.style.display === 'block';

            // Close all open answers
            document.querySelectorAll('.faq-body').forEach(b => b.style.display = 'none');

            // Toggle clicked one
            body.style.display = isOpen ? 'none' : 'block';
        });
    });
</script>

<?php
include('footer.php');
?>
