<?php
/**
 * Cinematic Global Footer & Interactive Modal v8.0
 * 
 * Logic Overview:
 * 1. Multi-Column Navigation: Renders core site links and categorized library archives.
 * 2. Subscription Engine: Features a premium newsletter intake for exclusive acquisition alerts.
 * 3. Reactive UI (Checkout Modal): An interactive, glass-morphism overlay that triggers 
 *    upon successful item addition to the cart, providing immediate visual feedback.
 * 4. Closing Tags: Finalizes the HTML structural integrity for all site pages.
 */
?>
    <footer style="background: var(--midnight-deep); border-top: 1px solid var(--glass-border); padding: 100px 0 50px;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 80px; margin-bottom: 80px;">
                <!-- Column 1: Branding -->
                <div>
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px;">
                        <div style="width: 40px; height: 40px; background: var(--gold); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-book-open" style="color: var(--midnight); font-size: 1rem;"></i>
                        </div>
                        <h3 style="color: var(--gold); font-family: var(--font-serif); font-size: 1.5rem;">E-Book<span style="color: var(--ivory); font-weight: 300;">.</span></h3>
                    </div>
                    <p style="color: var(--text-dim); line-height: 1.8; font-size: 0.9rem; margin-bottom: 30px;">
                        The world's premier digital vault for historical preservation. We restore the tactile majesty of ancient masterpieces for the high-end collector of tomorrow.
                    </p>
                    <div style="display: flex; gap: 20px;">
                        <a href="#" style="color: var(--text-dim); font-size: 1.2rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: var(--text-dim); font-size: 1.2rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--text-dim); font-size: 1.2rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Column 2: Library -->
                <div>
                    <h4 style="color: var(--ivory); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 30px;">Library</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;"><a href="collection.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">All Masterpieces</a></li>
                        <li style="margin-bottom: 15px;"><a href="collection.php?category=History" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">Historical Archives</a></li>
                        <li style="margin-bottom: 15px;"><a href="collection.php?category=Tech" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">Tech Collection</a></li>
                        <li style="margin-bottom: 15px;"><a href="author.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">The Visionary</a></li>
                    </ul>
                </div>

                <!-- Column 3: Support -->
                <div>
                    <h4 style="color: var(--ivory); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 30px;">Support</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;"><a href="contact.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">Secure Contact</a></li>
                        <li style="margin-bottom: 15px;"><a href="orders.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">Order Tracking</a></li>
                        <li style="margin-bottom: 15px;"><a href="feedback.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.9rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';">Client Feedback</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div>
                    <h4 style="color: var(--ivory); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 30px;">Newsletter</h4>
                    <p style="color: var(--text-dim); font-size: 0.85rem; margin-bottom: 25px;">Subscribe to receive exclusive insights into new archive acquisitions.</p>
                    <form style="display: flex; gap: 10px;">
                        <input type="email" placeholder="vault@bookvibe.com" style="background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); padding: 12px 20px; border-radius: 12px; color: white; outline: none; width: 100%; font-size: 0.8rem;">
                        <button type="button" class="btn-gold" style="padding: 12px; border-radius: 12px; width: 50px;"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>

            <div style="border-top: 1px solid var(--glass-border); padding-top: 40px; display: flex; justify-content: space-between; align-items: center;">
                <p style="color: var(--text-dim); font-size: 0.75rem; letter-spacing: 1px;">&copy; 2026 E-Book ENTERPRISE. ALL RIGHTS SECURED.</p>
                <div style="display: flex; gap: 30px;">
                    <a href="#" style="color: var(--text-dim); text-decoration: none; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Privacy Policy</a>
                    <a href="#" style="color: var(--text-dim); text-decoration: none; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Hyper-Animated Checkout Modal -->
    <div id="checkoutModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 10000; display: none; align-items: center; justify-content: center; backdrop-filter: blur(30px); transition: var(--transition-smooth);">
        <div class="glass-card zoom-in" style="max-width: 500px; width: 90%; text-align: center; padding: 70px; border-radius: 50px; position: relative; border-color: var(--gold);">
            <button onclick="hideCheckout()" style="position: absolute; top: 30px; right: 30px; background: none; border: none; font-size: 1.5rem; color: var(--gold); cursor: pointer; opacity: 0.4;"><i class="fas fa-times"></i></button>
            <div style="width: 110px; height: 110px; background: var(--gold-glow); color: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 40px; font-size: 3rem; border: 1px solid var(--gold); box-shadow: var(--shadow-gold);">
                <i class="fas fa-check"></i>
            </div>
            <h2 id="modalProductTitle" style="font-family: var(--font-serif); font-size: 2.8rem; color: var(--ivory); margin-bottom: 15px; line-height: 1.1;">Archive <span style="color: var(--gold); font-style: italic;">Updated.</span></h2>
            <p style="color: var(--text-dim); margin-bottom: 40px; line-height: 1.8; font-size: 1.05rem;">The selected masterpiece has been securely integrated into your current session vault.</p>
            
            <div style="height: 4px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden; margin-bottom: 50px;">
                <div id="modalLoadingBar" style="height: 100%; width: 0%; background: var(--gold); box-shadow: 0 0 30px var(--gold);"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <button onclick="hideCheckout()" class="btn-outline" style="width: 100%; border-radius: 12px; padding: 18px; font-size: 0.75rem;">Continue Exploring</button>
                <a href="<?php echo BASE_URL; ?>cart.php" class="btn-gold" style="width: 100%; border-radius: 12px; padding: 18px; font-size: 0.75rem; text-align: center;">View Selections</a>
            </div>
        </div>
    </div>

    <!-- AI Assistant Floating Button -->
    <div class="ai-assistant-btn" id="aiAssistantBtn">
        <span class="ai-badge">AI Active</span>
        <i class="fas fa-robot"></i>
    </div>

    <!-- AI Chat Modal (Hidden by default) -->
    <div id="aiChatModal" style="display: none; position: fixed; bottom: 120px; right: 40px; width: 350px; background: var(--midnight-deep); border: 1px solid var(--neon-blue); border-radius: 20px; z-index: 1002; box-shadow: 0 20px 50px rgba(0,0,0,0.8); overflow: hidden; animation: luxuryReveal 0.5s forwards;">
        <div style="background: var(--neon-blue); padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
            <h4 style="color: var(--midnight); margin: 0; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;"><i class="fas fa-brain"></i> E-Book AI Guide</h4>
            <i class="fas fa-times" id="closeAiChat" style="color: var(--midnight); cursor: pointer;"></i>
        </div>
        <div style="padding: 20px; height: 300px; overflow-y: auto; color: var(--text-dim); font-size: 0.85rem;" id="aiChatContent">
            <p style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 10px; border-left: 3px solid var(--neon-blue);">Hello! I am the E-Book AI. How can I help you navigate our archive today?</p>
        </div>
        <div style="padding: 15px; border-top: 1px solid var(--glass-border); display: flex; gap: 10px;">
            <input type="text" id="aiInput" placeholder="Ask about a book..." style="flex: 1; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); padding: 10px; border-radius: 5px; color: white; font-size: 0.8rem;">
            <button id="sendAiMsg" style="background: var(--neon-blue); border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; color: var(--midnight);"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        // Simple AI Chat Toggle
        const aiBtn = document.getElementById('aiAssistantBtn');
        const aiModal = document.getElementById('aiChatModal');
        const closeAi = document.getElementById('closeAiChat');
        const sendBtn = document.getElementById('sendAiMsg');
        const aiInput = document.getElementById('aiInput');
        const chatContent = document.getElementById('aiChatContent');

        aiBtn.addEventListener('click', () => {
            aiModal.style.display = aiModal.style.display === 'none' ? 'block' : 'none';
        });

        closeAi.addEventListener('click', () => {
            aiModal.style.display = 'none';
        });

        sendBtn.addEventListener('click', () => {
            const msg = aiInput.value;
            if (msg.trim()) {
                chatContent.innerHTML += `<p style="text-align: right; color: var(--gold); margin-top: 10px;">${msg}</p>`;
                aiInput.value = '';
                setTimeout(() => {
                    chatContent.innerHTML += `<p style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 10px; border-left: 3px solid var(--neon-blue); margin-top: 10px;">Analyzing archive for "${msg}"... I recommend checking out our latest tech collection.</p>`;
                    chatContent.scrollTop = chatContent.scrollHeight;
                }, 1000);
            }
        });
    </script>
</body>
</html>
