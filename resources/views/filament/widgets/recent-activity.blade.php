<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col h-[380px]">
            <div class="mb-4 border-b border-gray-200 dark:border-white/10 pb-4">
                <h3 class="font-bold text-lg text-gray-900 dark:text-white">Recent Activity</h3>
            </div>
            <div class="flex-1 overflow-y-auto space-y-6 pr-2">
                <!-- Activity Item 1 -->
                <div class="flex gap-4">
                    <div class="w-2 h-2 mt-2 rounded-full bg-blue-500 shrink-0"></div>
                    <div>
                        <p class="text-sm text-gray-800 dark:text-gray-200"><span class="font-semibold">Sarah Jenkins</span> published a new article for <span class="text-blue-500">DevCon 2024</span>.</p>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">12 minutes ago</span>
                    </div>
                </div>
                <!-- Activity Item 2 -->
                <div class="flex gap-4">
                    <div class="w-2 h-2 mt-2 rounded-full bg-orange-500 shrink-0"></div>
                    <div>
                        <p class="text-sm text-gray-800 dark:text-gray-200">System Backup <span class="font-semibold text-blue-400">Successfully Completed</span> across nodes.</p>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">1 hour ago</span>
                    </div>
                </div>
                <!-- Activity Item 3 -->
                <div class="flex gap-4">
                    <div class="w-2 h-2 mt-2 rounded-full bg-indigo-500 shrink-0"></div>
                    <div>
                        <p class="text-sm text-gray-800 dark:text-gray-200"><span class="font-semibold">Mark Thompson</span> updated speaker list for main keynote.</p>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">3 hours ago</span>
                    </div>
                </div>
                <!-- Activity Item 4 -->
                <div class="flex gap-4 opacity-70">
                    <div class="w-2 h-2 mt-2 rounded-full bg-gray-400 shrink-0"></div>
                    <div>
                        <p class="text-sm text-gray-800 dark:text-gray-200">New developer team <span class="font-semibold">invited</span> to CMS workspace.</p>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Yesterday</span>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
