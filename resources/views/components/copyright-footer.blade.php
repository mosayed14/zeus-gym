<footer class="text-center py-6 mt-8 border-t border-gray-700 border-opacity-30">
    <div class="mb-3">
        <a href="{{ route('language.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-gray-400 hover:text-white border border-gray-700 hover:border-blue-500 transition-colors text-sm">
            <i class="fas fa-globe"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</span>
        </a>
    </div>
    <p class="text-gray-400 text-sm">&copy; 2026 ENG MOHAMED SAYED. جميع الحقوق محفوظة</p>
</footer>