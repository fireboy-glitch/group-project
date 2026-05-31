<?php
// admin/includes/sidebar.php
?>
<div class="w-64 bg-gray-900 text-white fixed h-full">
    <div class="p-4 border-b border-gray-700">
        <div class="text-lg font-bold">Admin Panel</div>
        <div class="text-xs text-gray-400">Access the Himalayas</div>
    </div>
    <nav class="mt-4">
        <a href="dashboard.php" class="flex items-center px-4 py-2 hover:bg-gray-800">
            <i class="fas fa-tachometer-alt w-5 mr-3"></i> Dashboard
        </a>
        <a href="bookings.php" class="flex items-center px-4 py-2 hover:bg-gray-800">
            <i class="fas fa-calendar-check w-5 mr-3"></i> Bookings
        </a>
        <a href="contacts.php" class="flex items-center px-4 py-2 hover:bg-gray-800">
            <i class="fas fa-envelope w-5 mr-3"></i> Contacts
        </a>
        <div class="px-4 py-2 text-xs text-gray-500 uppercase mt-2">Packages</div>
        <a href="trekking-packages.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-hiking w-5 mr-3"></i> Trekking
        </a>
        <a href="tours.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-umbrella-beach w-5 mr-3"></i> Tours
        </a>
        <a href="adventures.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-parachute-box w-5 mr-3"></i> Adventures
        </a>
        <div class="px-4 py-2 text-xs text-gray-500 uppercase mt-2">Content</div>
        <a href="team.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-users w-5 mr-3"></i> Team Members
        </a>
        <a href="testimonials.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-star w-5 mr-3"></i> Testimonials
        </a>
        <a href="gallery.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-images w-5 mr-3"></i> Gallery
        </a>
        <a href="blog-posts.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-newspaper w-5 mr-3"></i> Blog Posts
        </a>
        <div class="px-4 py-2 text-xs text-gray-500 uppercase mt-2">System</div>
        <a href="settings.php" class="flex items-center px-4 py-2 hover:bg-gray-800 pl-8">
            <i class="fas fa-cog w-5 mr-3"></i> Settings
        </a>
        <a href="logout.php" class="flex items-center px-4 py-2 hover:bg-gray-800 mt-4">
            <i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout
        </a>
    </nav>
</div>