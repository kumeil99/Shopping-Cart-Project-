<?php include('includes/header.php'); ?>

<div class="max-w-lg mx-auto mt-10 p-8 bg-white shadow-lg rounded-2xl dark:bg-gray-900 dark:text-gray-100">
    <h2 class="text-3xl font-bold mb-4 text-center">Contact Us</h2>
    <p class="text-gray-600 dark:text-gray-300 text-center mb-6">
        We’d love to hear from you! Please fill out the form below:
    </p>

    <form action="contact_process.php" method="POST" class="space-y-4">

        <div>
            <label class="block font-semibold mb-1">Your Name</label>
            <input type="text" name="name"
                class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300 dark:bg-gray-800 dark:border-gray-700"
                required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Your Email</label>
            <input type="email" name="email"
                class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300 dark:bg-gray-800 dark:border-gray-700"
                required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Your Message</label>
            <textarea name="message" rows="5"
                class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300 dark:bg-gray-800 dark:border-gray-700"
                required></textarea>
        </div>

        <button type="submit" name="submit"
            class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition">
            Send Message
        </button>

    </form>

    <?php if (isset($_POST['submit'])): ?>
        <p class="mt-4 text-green-600 font-semibold">
            Thank you, <?= htmlspecialchars($_POST['name']) ?>. We’ll get back to you soon!
        </p>
    <?php endif; ?>
</div>


<?php include('includes/footer.php'); ?>
