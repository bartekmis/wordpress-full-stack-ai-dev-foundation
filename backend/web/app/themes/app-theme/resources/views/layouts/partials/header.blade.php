<header class="border-b border-lightGrey">
    <div class="container flex items-center justify-between py-4">
        <a href="{{ home_url('/') }}" class="text-xl font-bold">
            {{ get_bloginfo('name') }}
        </a>

        <nav class="hidden md:flex gap-6">
            {!! wp_nav_menu([
                'theme_location' => 'primary_navigation',
                'container' => false,
                'menu_class' => 'flex gap-6',
                'echo' => false,
            ]) !!}
        </nav>
    </div>
</header>
