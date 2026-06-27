<a href="{{ $href }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 group border-l-2
          {{ trim($slot) === $page ? 'bg-[#37a000]/10 text-[#37a000] border-l-2 border-[#37a000] font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 border-l-2 border-transparent' }}">
    <i class="fas fa-{{ $icon }} w-5 text-center group-hover:scale-110 transition text-base"></i>
    <span class="text-sm">{{ $slot }}</span>
</a>
