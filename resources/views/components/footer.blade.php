<footer class="bg-gray-50 border-t border-gray-100 mt-10 sm:mt-16 relative">
    <div class="h-[3px] w-full bg-gradient-to-r from-[#FF7DA0] to-[#FFC275]"></div>
    <div class="max-w-7xl mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8">

        <!-- Top Half: compact 2 columns on mobile, expanding on larger screens -->
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 sm:gap-10">

            <!-- Column 1: About MJ CHEEZAIN -->
            <div>
                <h3 class="footer-heading text-base sm:text-xl font-serif font-bold text-gray-900 mb-3 sm:mb-6">About MJ CHEEZAIN</h3>
                <ul class="space-y-3">
                    <li><a href="/about" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">About Us</a></li>
                    <li><a href="/future-vision" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Future Vision</a></li>
                    <li><a href="/contact-us" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Contact Us</a></li>
                </ul>
            </div>

            <!-- Column 2: Customer Service -->
            <div>
                <h3 class="footer-heading text-base sm:text-xl font-serif font-bold text-gray-900 mb-3 sm:mb-6">Customer Service</h3>
                <ul class="space-y-3">
                    <li><a href="/FAQs" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">FAQs</a></li>
                    <li><a href="/FAQs?tab=track-your-order" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Track Your Order</a></li>
                    <li><a href="/FAQs?tab=return-refund-policy" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Return &amp; Refund Policy</a></li>
                    <li><a href="/FAQs?tab=shipping-policy" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Shipping Policy</a></li>
                    <li><a href="/FAQs?tab=secure-payment-assurance" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Secure Payment Assurance</a></li>
                </ul>
            </div>

            <!-- Column 3: Vendor Zone -->
            <div>
                <h3 class="footer-heading text-base sm:text-xl font-serif font-bold text-gray-900 mb-3 sm:mb-6">Vendor Zone</h3>
                <ul class="space-y-3">
                    @if($siteAccess['vendor_register'] ?? true)
                    <li><a href="/vendor-zone?tab=become-seller" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Become a Seller</a></li>
                    @endif
                    <li><a href="/vendor-zone?tab=vendor-dashboard" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Vendor Dashboard Features</a></li>
                    @if($siteAccess['vendor_login'] ?? true)
                    <li><a href="/vendor-zone?tab=vendor-login" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Vendor Login</a></li>
                    @endif
                    <li><a href="/vendor-zone?tab=commission-policy" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Commission Policy</a></li>
                    <li><a href="/vendor-zone?tab=product-guidelines" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Product Guidelines</a></li>
                </ul>
            </div>

            <!-- Column 4: Legal & Policies -->
            <div>
                <h3 class="footer-heading text-base sm:text-xl font-serif font-bold text-gray-900 mb-3 sm:mb-6 mt-0">Legal &amp; Policies</h3>
                <ul class="space-y-3">
                    <li><a href="/legal-policies" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Terms &amp; Conditions</a></li>
                    <li><a href="/return-replacement" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Return &amp; Replacement</a></li>
                    <li><a href="/privacy-policy" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Privacy Policy</a></li>
                    <li><a href="/cookie-policy" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Cookie Policy</a></li>
                    <li><a href="/disclaimer" class="text-gray-600 hover:text-pink-600 hover:pl-1 transition-all duration-200 text-sm inline-block">Disclaimer</a></li>
                </ul>
            </div>

            <!-- Column 5: Social & Contact -->
            <div class="grid grid-cols-1 gap-10 col-span-2 md:col-span-2 lg:col-span-1">
                <div>
                    <h3 class="footer-heading text-base sm:text-xl font-serif font-bold text-gray-900 mb-3 sm:mb-6">Social &amp; Contact</h3>

                    <!-- Social Icons (Original Logo Images) -->
                    <div class="flex space-x-3 mb-6">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/mjcheezain?igsh=Nmh2ZnFwdm93Mjg5" target="_blank" rel="noopener"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 shadow-sm hover:shadow-md hover:scale-110 transition duration-200">
                            <img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" alt="Instagram" class="w-5 h-5 object-contain">
                        </a>

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/share/1QqziUcixy/" target="_blank" rel="noopener"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 shadow-sm hover:shadow-md hover:scale-110 transition duration-200">
                            <img src="https://cdn-icons-png.flaticon.com/512/5968/5968764.png" alt="Facebook" class="w-5 h-5 object-contain">
                        </a>

                        <!-- YouTube -->
                        <a href="https://www.youtube.com/@MjCheezain" target="_blank" rel="noopener"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 shadow-sm hover:shadow-md hover:scale-110 transition duration-200">
                            <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube" class="w-5 h-5 object-contain">
                        </a>

                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@mjcheezain" target="_blank" rel="noopener"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 shadow-sm hover:shadow-md hover:scale-110 transition duration-200">
                            <img src="https://cdn-icons-png.flaticon.com/512/3046/3046121.png" alt="TikTok" class="w-5 h-5 object-contain">
                        </a>
                    </div>

                    <!-- Contact Email -->
                    <div>
                        <p class="text-gray-700 text-sm mb-2">Email Support:</p>
                        <a href="mailto:support@mjcheezain.com" class="text-sm font-medium text-pink-600 hover:underline break-words">
                            support@mjcheezain.com
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Section: Copyright -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-center text-gray-500 text-xs sm:text-sm">
                &copy; 2027 MJ Cheezain. All Rights Reserved. | Everything You Need, All in One Place.
            </p>
        </div>

    </div>
</footer>