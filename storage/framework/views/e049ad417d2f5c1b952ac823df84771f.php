<?php $__env->startSection('content'); ?>
<div x-data="chatbotData()" x-init="init()">
    <div class="flex items-center justify-between mb-5">
        <div>
            <p class="text-sm text-gray-500 mt-0.5">Configure and manage the AI-powered chatbot assistant</p>
        </div>
        <button @click="saveAll()" :disabled="saving"
                class="px-5 py-2.5 bg-[#37a000] text-white rounded-lg text-sm font-semibold hover:bg-[#2d8500] transition shadow-sm flex items-center gap-2 disabled:opacity-50">
            <i class="fas" :class="saving ? 'fa-spinner fa-spin' : 'fa-save'"></i>
            <span x-text="saving ? 'Saving...' : 'Save All'"></span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-power-off text-green-500"></i> Status
                </h3>
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Enable AI Chatbot</p>
                        <p class="text-xs text-gray-400 mt-0.5">Toggle the chatbot widget on your public site</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" x-model="settings.ai_chatbot_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#37a000]/30 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#37a000]"></div>
                    </label>
                </div>
            </div>

            
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-cog text-blue-500"></i> General Configuration
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Chatbot Name</label>
                        <input type="text" x-model="settings.ai_chatbot_name" placeholder="e.g. BusBot" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Welcome Message</label>
                        <textarea x-model="settings.ai_chatbot_welcome_message" rows="3" placeholder="e.g. Hello! How can I help you today?" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Theme Color</label>
                        <input type="color" x-model="settings.ai_chatbot_theme_color" class="w-full h-10 border border-gray-200 rounded-lg cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Position</label>
                        <select x-model="settings.ai_chatbot_position" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                            <option value="right">Bottom Right</option>
                            <option value="left">Bottom Left</option>
                        </select>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-brain text-purple-500"></i> AI Model Settings
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">API Key</label>
                        <div class="relative">
                            <input :type="showKey ? 'text' : 'password'" x-model="settings.ai_chatbot_api_key" placeholder="sk-..." class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] pr-10">
                            <button @click="showKey = !showKey" type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas" :class="showKey ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Your OpenAI API key or compatible endpoint key</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Model</label>
                        <select x-model="settings.ai_chatbot_model" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                            <option value="gpt-4o">GPT-4o</option>
                            <option value="gpt-4o-mini">GPT-4o Mini</option>
                            <option value="gpt-4-turbo">GPT-4 Turbo</option>
                            <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Max Tokens</label>
                        <input type="number" x-model="settings.ai_chatbot_max_tokens" min="100" max="4096" step="100" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Temperature</label>
                        <div class="flex items-center gap-3">
                            <input type="range" x-model="settings.ai_chatbot_temperature" min="0" max="2" step="0.1" class="flex-1 accent-[#37a000]">
                            <span class="text-sm font-medium text-gray-700 w-8 text-right" x-text="settings.ai_chatbot_temperature"></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Max Context Messages</label>
                        <input type="number" x-model="settings.ai_chatbot_max_context" min="1" max="50" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                        <p class="text-xs text-gray-400 mt-1">Number of previous messages to include as context</p>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-database text-indigo-500"></i> Knowledge Base
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">System Prompt / Instructions</label>
                        <textarea x-model="settings.ai_chatbot_system_prompt" rows="5" placeholder="You are a helpful bus ticket booking assistant..." class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] resize-none"></textarea>
                        <p class="text-xs text-gray-400 mt-1">Instructions that define the chatbot's behavior and knowledge</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Suggested Replies</label>
                        <div class="space-y-2">
                            <template x-for="(reply, i) in suggestedReplies" :key="i">
                                <div class="flex items-center gap-2">
                                    <input type="text" x-model="suggestedReplies[i]" placeholder="e.g. How do I book a ticket?" class="flex-1 border border-gray-200 rounded-lg px-3.5 py-2 text-sm focus:ring-2 focus:ring-[#37a000]">
                                    <button @click="suggestedReplies.splice(i, 1)" class="p-2 text-red-400 hover:text-red-600 transition"><i class="fas fa-times"></i></button>
                                </div>
                            </template>
                            <button @click="suggestedReplies.push('')" class="text-sm text-[#37a000] hover:text-[#2d8500] transition flex items-center gap-1">
                                <i class="fas fa-plus-circle"></i> Add suggested reply
                            </button>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Quick reply buttons shown to users when the chat starts</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sticky top-[85px]">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-eye text-gray-500"></i> Preview
                </h3>
                <div class="bg-gray-100 rounded-xl p-4">
                    <div class="max-w-xs mx-auto">
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                            <div class="px-4 py-3 flex items-center gap-2.5" :style="'background:' + (settings.ai_chatbot_theme_color || '#37a000')">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-robot text-white text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-white" x-text="settings.ai_chatbot_name || 'Chatbot'"></p>
                                    <p class="text-[10px] text-white/70">Online</p>
                                </div>
                            </div>
                            <div class="p-4 space-y-3 min-h-[200px]">
                                <div class="flex items-start gap-2">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" :style="'background:' + (settings.ai_chatbot_theme_color || '#37a000')">
                                        <i class="fas fa-robot text-white text-[10px]"></i>
                                    </div>
                                    <div class="bg-gray-100 rounded-xl rounded-tl-none px-3 py-2 text-xs text-gray-700 max-w-[80%]" x-text="settings.ai_chatbot_welcome_message || 'Hello! How can I help you today?'"></div>
                                </div>
                                <div class="flex justify-end">
                                    <div class="bg-blue-500 rounded-xl rounded-tr-none px-3 py-2 text-xs text-white max-w-[80%]">I'd like to book a ticket</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" :style="'background:' + (settings.ai_chatbot_theme_color || '#37a000')">
                                        <i class="fas fa-robot text-white text-[10px]"></i>
                                    </div>
                                    <div class="bg-gray-100 rounded-xl rounded-tl-none px-3 py-2 text-xs text-gray-700 max-w-[80%]">Sure! Where would you like to go?</div>
                                </div>
                            </div>
                            <div class="border-t border-gray-100 px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <input type="text" placeholder="Type a message..." disabled class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-400">
                                    <button class="w-8 h-8 rounded-lg flex items-center justify-center text-white" :style="'background:' + (settings.ai_chatbot_theme_color || '#37a000')"><i class="fas fa-paper-plane text-xs"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div x-show="toast.show" x-transition.opacity.duration.300ms
         class="fixed bottom-6 right-6 px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium z-50 flex items-center gap-2.5"
         :class="toast.type === 'success' ? 'bg-green-600' : 'bg-red-600'">
        <i :class="toast.type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
        <span x-text="toast.message"></span>
        <button @click="toast.show = false" class="ml-3 opacity-70 hover:opacity-100">&times;</button>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function chatbotData() {
    return {
        settings: {
            ai_chatbot_enabled: false,
            ai_chatbot_name: 'BusBot',
            ai_chatbot_welcome_message: 'Hello! How can I help you today?',
            ai_chatbot_theme_color: '#37a000',
            ai_chatbot_position: 'right',
            ai_chatbot_api_key: '',
            ai_chatbot_model: 'gpt-4o-mini',
            ai_chatbot_max_tokens: 500,
            ai_chatbot_temperature: 0.7,
            ai_chatbot_max_context: 10,
            ai_chatbot_system_prompt: '',
        },
        suggestedReplies: [],
        saving: false,
        showKey: false,
        toast: { show: false, message: '', type: 'success' },

        async init() {
            const d = await apiFetch('/settings/preferences');
            if (d?.success) {
                d.data.forEach(s => {
                    if (s.key.startsWith('ai_chatbot_') || s.key === 'suggested_replies') {
                        let val = s.value;
                        if (s.type === 'json' && val) {
                            try { val = JSON.parse(val); } catch(e) {}
                        }
                        if (s.key === 'suggested_replies') {
                            this.suggestedReplies = Array.isArray(val) ? val : [];
                        } else {
                            this.settings[s.key] = val;
                        }
                    }
                });
            }
        },

        async saveAll() {
            this.saving = true;
            const payload = { settings: [] };
            for (const [key, val] of Object.entries(this.settings)) {
                payload.settings.push({ key, value: val === true ? '1' : val === false ? '0' : val === 0 ? '0' : String(val ?? '') });
            }
            payload.settings.push({ key: 'suggested_replies', value: JSON.stringify(this.suggestedReplies) });
            const d = await apiFetch('/settings/preferences', {
                method: 'PUT',
                body: JSON.stringify(payload),
            });
            this.saving = false;
            if (d?.success) {
                this.showToast('AI Chatbot settings saved', 'success');
            } else {
                this.showToast(d?.message || 'Error saving settings', 'error');
            }
        },

        showToast(message, type) {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 4000);
        }
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lupu\Desktop\laravel\busticketreserve\resources\views/settings/ai-chatbot.blade.php ENDPATH**/ ?>