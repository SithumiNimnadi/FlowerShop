<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2 bg-gradient-to-r from-pink-500 to-purple-600 border border-transparent rounded-full font-semibold text-sm text-white tracking-wide hover:scale-105 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 focus:ring-offset-transparent transition ease-in-out duration-200']) }}>
    {{ $slot }}
</button>
