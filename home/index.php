<?php include '../db/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BettingOdds Revolution</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

  <!-- Hero Section -->
  <section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center py-20">
    <h1 class="text-4xl md:text-6xl font-bold">Welcome to BettingOdds Revolution</h1>
    <p class="mt-4 text-lg md:text-xl">Redefining the betting experience with real-time odds & booking codes marketplace</p>
    <a href="#plans" class="mt-6 inline-block bg-yellow-400 text-gray-900 px-6 py-3 rounded-xl text-lg font-semibold hover:bg-yellow-300 transition">Get Started</a>
  </section>

  <!-- Subscription Plans -->
  <section id="plans" class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto text-center">
      <h2 class="text-3xl font-bold mb-10">Choose Your Plan</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Free Plan -->
        <div class="bg-white rounded-2xl shadow-lg p-8 border hover:shadow-2xl transition">
          <h3 class="text-xl font-semibold mb-4">Free</h3>
          <p class="text-gray-600 mb-6">Basic access with limited betting markets</p>
          <p class="text-3xl font-bold mb-6">$0 <span class="text-sm">/ month</span></p>
          <a href="register.php" class="block bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-500">Get Started</a>
        </div>

        <!-- Standard Plan -->
        <div class="bg-white rounded-2xl shadow-lg p-8 border-2 border-indigo-600 hover:shadow-2xl transition scale-105">
          <h3 class="text-xl font-semibold mb-4">Standard</h3>
          <p class="text-gray-600 mb-6">Access to more markets & real-time odds updates</p>
          <p class="text-3xl font-bold mb-6">$19 <span class="text-sm">/ month</span></p>
          <a href="subscribe.php" class="block bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-500">Subscribe</a>
        </div>

        <!-- Premium Plan -->
        <div class="bg-white rounded-2xl shadow-lg p-8 border hover:shadow-2xl transition">
          <h3 class="text-xl font-semibold mb-4">Premium</h3>
          <p class="text-gray-600 mb-6">All features unlocked + booking codes marketplace</p>
          <p class="text-3xl font-bold mb-6">$49 <span class="text-sm">/ month</span></p>
          <a href="register.php" class="block bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-500">Go Premium</a>
        </div>

      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto text-center">
      <h2 class="text-3xl font-bold mb-10">What Our Users Say</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Testimonial 1 -->
        <div class="bg-gray-50 p-6 rounded-xl shadow-md">
          <p class="text-gray-700 italic">“BettingOdds Revolution changed the way I bet! The real-time odds are a game-changer.”</p>
          <div class="mt-4 font-semibold">– James, Football Enthusiast</div>
        </div>

        <!-- Testimonial 2 -->
        <div class="bg-gray-50 p-6 rounded-xl shadow-md">
          <p class="text-gray-700 italic">“I love how easy it is to book codes and explore different markets. Totally worth it!”</p>
          <div class="mt-4 font-semibold">– Sarah, Pro Bettor</div>
        </div>

        <!-- Testimonial 3 -->
        <div class="bg-gray-50 p-6 rounded-xl shadow-md">
          <p class="text-gray-700 italic">“The Premium plan is amazing. Secure payments, fast odds updates, and smooth betting experience.”</p>
          <div class="mt-4 font-semibold">– Ahmed, Premium User</div>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-center py-12">
    <h2 class="text-2xl md:text-4xl font-bold">Join the Betting Revolution Today!</h2>
    <p class="mt-4 text-lg">Subscribe now and unlock unlimited access to betting odds and booking codes</p>
    <a href="register.php" class="mt-6 inline-block bg-yellow-400 text-gray-900 px-8 py-3 rounded-xl text-lg font-semibold hover:bg-yellow-300 transition">Sign Up Now</a>
  </section>

</body>
</html>
