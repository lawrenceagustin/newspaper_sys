<header class="w-full border-b border-gray-300 bg-white text-gray-900">
  <div class="max-w-5xl mx-auto px-4">
    <div class="flex items-center justify-between h-20">
      <input id="menu-toggle" type="checkbox" class="hidden peer">
      <label for="menu-toggle" class="md:hidden inline-flex items-center justify-center p-2 text-gray-600 hover:text-black rounded transition">
        <svg class="h-6 w-6" fill="none" viewBox="0 24 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </label>
      <a href="index.php" class="mx-auto text-3xl font-bold italic tracking-tight font-serif">
        Admin Panel
      </a>
    </div>
    
    <nav class="hidden md:flex justify-center gap-8 text-sm font-medium tracking-wide uppercase border-t border-gray-300 py-3">
      <a href="../index.php" class="hover:underline">Main</a>
      <a href="articles_submitted.php" class="hover:underline">Articles Submitted</a>
      <a href="articles_from_students.php" class="hover:underline">Articles from Students</a>
      <a href="categories.php" class="hover:underline">Categories</a>
      <a href="notifications.php" class="hidden hover:underline">Notifications</a>
      <a href="core/handleForms.php?logoutUserBtn=1" class="hover:underline">Logout</a>
    </nav>
    
    <nav class="peer-checked:flex hidden flex-col md:hidden py-4 space-y-2 text-sm font-medium border-t border-gray-300">
      <a href="index.php" class="hover:underline">Home</a>
      <a href="articles_submitted.php" class="hover:underline">Articles Submitted</a>
      <a href="notifications.php" class="hidden hover:underline">Notifications</a>
      <a href="core/handleForms.php?logoutUserBtn=1" class="hover:underline">Logout</a>
    </nav>
  </div>
</header>
