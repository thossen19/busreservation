@extends('layouts.app')
@section('content')
<div x-data="preferencesData()" x-init="init()">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Site Preferences</h2>
            <p class="text-sm text-gray-500 mt-0.5">Manage site name, appearance, menus and contact info</p>
        </div>
        <button @click="saveSection('all')" :disabled="saving"
                class="px-5 py-2.5 bg-[#37a000] text-white rounded-lg text-sm font-semibold hover:bg-[#2d8500] transition shadow-sm flex items-center gap-2 disabled:opacity-50">
            <i class="fas" :class="saving ? 'fa-spinner fa-spin' : 'fa-save'"></i>
            <span x-text="saving ? 'Saving...' : 'Save All'"></span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- General --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-globe text-blue-500"></i> General
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Site Name</label>
                        <input type="text" x-model="settings.site_name" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Currency</label>
                        <input type="text" x-model="settings.currency" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Currency Symbol</label>
                        <input type="text" x-model="settings.currency_symbol" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Timezone</label>
                        <input type="text" x-model="settings.timezone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Date Format</label>
                        <input type="text" x-model="settings.date_format" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Time Format</label>
                        <input type="text" x-model="settings.time_format" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                    <button @click="saveSection('general')" :disabled="savingSection === 'general'"
                            class="px-4 py-2 text-xs font-semibold text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition disabled:opacity-50 flex items-center gap-1.5">
                        <i class="fas" :class="savingSection === 'general' ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                        <span x-text="savingSection === 'general' ? 'Saving...' : 'Save General'"></span>
                    </button>
                </div>
            </div>

            {{-- Appearance --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-palette text-purple-500"></i> Appearance
                </h3>

                {{-- Brand Colors --}}
                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-fill-drip text-xs"></i> Brand Colors
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Primary Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.primary_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.primary_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Secondary Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.secondary_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.secondary_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Accent Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.accent_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.accent_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Base Text Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.text_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.text_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Header & Navbar --}}
                <div class="mb-6 pt-5 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-window-maximize text-xs"></i> Header & Navbar
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Header Background</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.header_bg" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.header_bg" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Navbar Link Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.navbar_link_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.navbar_link_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Header Text Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.header_text_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.header_text_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Search Panel --}}
                <div class="mb-6 pt-5 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-search text-xs"></i> Search Panel
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Search Background</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.search_bg" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.search_bg" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Search Text Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.search_text_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.search_text_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mb-6 pt-5 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-square text-xs"></i> Buttons
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Button Background</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.button_bg" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.button_bg" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Button Text Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.button_text_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.button_text_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Button Hover Background</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.button_hover_bg" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.button_hover_bg" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cards / Widgets --}}
                <div class="mb-6 pt-5 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-credit-card text-xs"></i> Cards & Widgets
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Card Background</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.card_bg" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.card_bg" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Card Border Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.card_border_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.card_border_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Section Heading</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.section_heading_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.section_heading_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Links --}}
                <div class="mb-6 pt-5 border-t border-gray-100">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fas fa-link text-xs"></i> Links
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Link Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.link_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.link_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Link Hover Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" x-model="settings.link_hover_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                                <input type="text" x-model="settings.link_hover_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                    <button @click="saveSection('appearance')" :disabled="savingSection === 'appearance'"
                            class="px-4 py-2 text-xs font-semibold text-white bg-purple-500 rounded-lg hover:bg-purple-600 transition disabled:opacity-50 flex items-center gap-1.5">
                        <i class="fas" :class="savingSection === 'appearance' ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                        <span x-text="savingSection === 'appearance' ? 'Saving...' : 'Save Appearance'"></span>
                    </button>
                </div>
            </div>

            {{-- Logo & Favicon --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-image text-emerald-500"></i> Logo & Favicon
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Site Logo</label>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-[#37a000] transition cursor-pointer" @click="$refs.logoInput.click()">
                            <template x-if="settings.site_logo">
                                <img :src="settings.site_logo" class="max-h-16 mx-auto mb-2 object-contain">
                            </template>
                            <template x-if="!settings.site_logo">
                                <div class="py-4 text-gray-400">
                                    <i class="fas fa-cloud-upload-alt text-2xl mb-1 block"></i>
                                    <p class="text-xs">Click to upload logo</p>
                                </div>
                            </template>
                        </div>
                        <input type="file" x-ref="logoInput" @change="uploadImage('site_logo', $event)" accept="image/png,image/jpeg,image/svg+xml" class="hidden">
                        <button x-show="settings.site_logo" @click="removeImage('site_logo')" class="mt-2 text-xs text-red-500 hover:text-red-700 transition">
                            <i class="fas fa-trash-alt mr-1"></i> Remove logo
                        </button>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Favicon</label>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-[#37a000] transition cursor-pointer" @click="$refs.faviconInput.click()">
                            <template x-if="settings.site_favicon">
                                <img :src="settings.site_favicon" class="max-h-12 mx-auto mb-2 object-contain">
                            </template>
                            <template x-if="!settings.site_favicon">
                                <div class="py-4 text-gray-400">
                                    <i class="fas fa-cloud-upload-alt text-2xl mb-1 block"></i>
                                    <p class="text-xs">Click to upload favicon</p>
                                </div>
                            </template>
                        </div>
                        <input type="file" x-ref="faviconInput" @change="uploadImage('site_favicon', $event)" accept="image/png,image/x-icon,image/svg+xml" class="hidden">
                        <button x-show="settings.site_favicon" @click="removeImage('site_favicon')" class="mt-2 text-xs text-red-500 hover:text-red-700 transition">
                            <i class="fas fa-trash-alt mr-1"></i> Remove favicon
                        </button>
                    </div>
                </div>
            </div>

            {{-- Contact --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-address-card text-amber-500"></i> Contact Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contact Email</label>
                        <input type="email" x-model="settings.contact_email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contact Phone</label>
                        <input type="text" x-model="settings.contact_phone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Address</label>
                        <textarea x-model="settings.address" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]"></textarea>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                    <button @click="saveSection('contact')" :disabled="savingSection === 'contact'"
                            class="px-4 py-2 text-xs font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition disabled:opacity-50 flex items-center gap-1.5">
                        <i class="fas" :class="savingSection === 'contact' ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                        <span x-text="savingSection === 'contact' ? 'Saving...' : 'Save Contact'"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Social Links --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-share-alt text-sky-500"></i> Social Links
                </h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5"><i class="fab fa-facebook text-blue-600 mr-1"></i> Facebook</label>
                        <input type="url" x-model="settings.facebook_url" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="https://facebook.com/...">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5"><i class="fab fa-twitter text-sky-400 mr-1"></i> Twitter</label>
                        <input type="url" x-model="settings.twitter_url" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="https://twitter.com/...">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5"><i class="fab fa-instagram text-pink-500 mr-1"></i> Instagram</label>
                        <input type="url" x-model="settings.instagram_url" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="https://instagram.com/...">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5"><i class="fab fa-youtube text-red-500 mr-1"></i> YouTube</label>
                        <input type="url" x-model="settings.youtube_url" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="https://youtube.com/...">
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                    <button @click="saveSection('social')" :disabled="savingSection === 'social'"
                            class="px-4 py-2 text-xs font-semibold text-white bg-sky-500 rounded-lg hover:bg-sky-600 transition disabled:opacity-50 flex items-center gap-1.5">
                        <i class="fas" :class="savingSection === 'social' ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                        <span x-text="savingSection === 'social' ? 'Saving...' : 'Save Social'"></span>
                    </button>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-shoe-prints text-gray-500"></i> Footer
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Footer Background</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="settings.footer_bg" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                            <input type="text" x-model="settings.footer_bg" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Footer Text Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="settings.footer_text_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                            <input type="text" x-model="settings.footer_text_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Footer Heading Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="settings.footer_heading_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                            <input type="text" x-model="settings.footer_heading_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Footer Link Color</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="settings.footer_link_color" class="w-9 h-9 rounded-lg border border-gray-200 cursor-pointer shrink-0">
                            <input type="text" x-model="settings.footer_link_color" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-[#37a000]">
                        </div>
                    </div>
                    <div class="pt-2 border-t border-gray-100">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Footer Text</label>
                        <textarea x-model="settings.footer_text" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]"></textarea>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                    <button @click="saveSection('footer')" :disabled="savingSection === 'footer'"
                            class="px-4 py-2 text-xs font-semibold text-white bg-gray-600 rounded-lg hover:bg-gray-700 transition disabled:opacity-50 flex items-center gap-1.5">
                        <i class="fas" :class="savingSection === 'footer' ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                        <span x-text="savingSection === 'footer' ? 'Saving...' : 'Save Footer'"></span>
                    </button>
                </div>
            </div>

            {{-- Quick Preview --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-eye text-green-500"></i> Preview
                </h3>
                <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100"
                     :style="{ '--preview-primary': settings.primary_color }">
                    <template x-if="settings.site_logo">
                        <img :src="settings.site_logo" class="max-h-10 mx-auto mb-3 object-contain">
                    </template>
                    <template x-if="!settings.site_logo">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-sm font-bold"
                             :style="{ background: settings.primary_color }">
                            <span x-text="(settings.site_name || 'BT').charAt(0).toUpperCase()"></span>
                        </div>
                    </template>
                    <p class="text-sm font-bold" :style="{ color: settings.text_color }" x-text="settings.site_name || 'BusTicket'"></p>
                    <p class="text-xs mt-1" :style="{ color: settings.secondary_color }">Travel with comfort</p>
                    <div class="mt-3 pt-3 border-t border-gray-200 text-xs text-gray-400" x-text="settings.footer_text"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast.show" x-transition.opacity.duration.300ms
         class="fixed bottom-6 right-6 px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium z-50 flex items-center gap-2.5"
         :class="toast.type === 'success' ? 'bg-green-600' : 'bg-red-600'">
        <i :class="toast.type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
        <span x-text="toast.message"></span>
        <button @click="toast.show = false" class="ml-3 opacity-70 hover:opacity-100">&times;</button>
    </div>
</div>

@push('scripts')
<script>
function preferencesData() {
    return {
        settings: {},
        saving: false,
        savingSection: null,
        toast: { show: false, message: '', type: 'success' },

        sectionKeys: {
            general: ['site_name', 'currency', 'currency_symbol', 'timezone', 'date_format', 'time_format'],
            appearance: ['primary_color', 'secondary_color', 'accent_color', 'text_color', 'header_bg', 'header_text_color', 'navbar_link_color', 'search_bg', 'search_text_color', 'button_bg', 'button_text_color', 'button_hover_bg', 'card_bg', 'card_border_color', 'section_heading_color', 'link_color', 'link_hover_color'],
            contact: ['contact_email', 'contact_phone', 'address'],
            social: ['facebook_url', 'twitter_url', 'instagram_url', 'youtube_url'],
            footer: ['footer_bg', 'footer_text_color', 'footer_heading_color', 'footer_link_color', 'footer_text'],
        },

        async init() {
            const d = await apiFetch('/settings/preferences');
            if (d?.success) {
                d.data.forEach(s => {
                    let val = s.value;
                    if (s.type === 'json' && val) {
                        try { val = JSON.parse(val); } catch(e) {}
                    }
                    if (s.key === 'site_logo' || s.key === 'site_favicon') {
                        if (val && !val.startsWith('http') && !val.startsWith('/')) {
                            val = '/' + val;
                        }
                    }
                    this.settings[s.key] = val;
                });
            }
        },

        async saveSection(section) {
            if (section === 'all') {
                this.saving = true;
            } else {
                this.savingSection = section;
            }
            const keys = section === 'all' ? Object.keys(this.settings) : this.sectionKeys[section];
            const payload = { settings: [] };
            for (const key of keys) {
                if (this.settings[key] === undefined) continue;
                let val = this.settings[key];
                if (Array.isArray(val) || typeof val === 'object') {
                    val = JSON.stringify(val);
                }
                payload.settings.push({ key, value: val ?? '' });
            }
            const d = await apiFetch('/settings/preferences', {
                method: 'PUT',
                body: JSON.stringify(payload),
            });
            this.saving = false;
            this.savingSection = null;
            if (d?.success) {
                const labels = { general: 'General', appearance: 'Appearance', contact: 'Contact', social: 'Social Links', footer: 'Footer' };
                this.showToast(section === 'all' ? 'All settings saved' : (labels[section] || 'Section') + ' saved', 'success');
            } else {
                this.showToast(d?.message || 'Error saving settings', 'error');
            }
        },

        async uploadImage(key, event) {
            const file = event.target.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('key', key);
            formData.append('file', file);
            const d = await apiFetch('/settings/upload', {
                method: 'POST',
                body: formData,
                headers: {},
            });
            if (d?.success) {
                this.settings[key] = '/' + d.data.value.replace(/^\/+/, '');
                this.showToast(key === 'site_logo' ? 'Logo uploaded' : 'Favicon uploaded', 'success');
            } else {
                this.showToast(d?.message || 'Upload failed', 'error');
            }
            event.target.value = '';
        },

        async removeImage(key) {
            if (!confirm('Remove this ' + key.replace('_', ' ') + '?')) return;
            const d = await apiFetch('/settings/delete-image', {
                method: 'POST',
                body: JSON.stringify({ key }),
            });
            if (d?.success) {
                this.settings[key] = null;
                this.showToast(key === 'site_logo' ? 'Logo removed' : 'Favicon removed', 'success');
            }
        },

        showToast(message, type) {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 4000);
        }
    }
}
</script>
@endpush
@endsection
