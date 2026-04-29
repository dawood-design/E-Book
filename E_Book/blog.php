<?php
/**
 * Cinematic Blog - Enterprise Insights v7.0
 * 
 * Logic Overview:
 * 1. Initialize the global environment and include the premium visual shell.
 * 2. Visual Component: Renders a luxury grid of 'Dummy' articles using the 
 *    high-fidelity 'Midnight & Gold' aesthetic.
 * 3. Interaction Logic: Provides placeholders for upcoming real-time article delivery.
 * 4. Conversion Logic: Features an integrated newsletter acquisition form to build the user engagement funnel.
 */
require_once 'includes/db_connect.php'; // Database bridge
require_once 'includes/header.php';     // Visual shell
?>

<section class="section-padding">
    <div class="container">
        <div class="section-title fade-up">
            <h2>The Digital Archive Blog</h2>
            <p style="color: #666; max-width: 600px; margin: 20px auto;">Insights into the world of electronic literature and antiquity.</p>
            <div class="underline"></div>
        </div>

        <div class="grid grid-3">
            <!-- Blog Post 1 -->
            <div class="card fade-up" style="padding: 0; overflow: hidden; border-radius: 15px;">
                <img src="https://images.unsplash.com/photo-1513001900722-370f803f498d?auto=format&fit=crop&w=400&q=80" alt="Blog 1" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <span style="color: var(--coral); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;">Literary History</span>
                    <h5 style="font-size: 1.2rem; margin: 10px 0;">Searching for the Great Lost Libraries</h5>
                    <p style="font-size: 0.85rem; color: #777; line-height: 1.6; margin-bottom: 20px;">The quest to recover fragments of the Library of Alexandria is still ongoing in the digital realm.</p>
                    <button onclick="alert('Post coming soon!')" style="background: none; border: none; font-family: inherit; color: var(--bg-dark); font-weight: 800; text-decoration: none; border-bottom: 2px solid var(--coral); padding-bottom: 3px; font-size: 0.75rem; cursor: pointer;">READ MORE</button>
                </div>
            </div>

            <!-- Blog Post 2 -->
            <div class="card fade-up" style="padding: 0; overflow: hidden; border-radius: 15px; animation-delay: 0.1s;">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=400&q=80" alt="Blog 2" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <span style="color: var(--coral); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;">Technology</span>
                    <h5 style="font-size: 1.2rem; margin: 10px 0;">The Future of Digital Ink</h5>
                    <p style="font-size: 0.85rem; color: #777; line-height: 1.6; margin-bottom: 20px;">How new e-ink technology is finally capturing the warmth and texture of real paper.</p>
                    <button onclick="alert('Post coming soon!')" style="background: none; border: none; font-family: inherit; color: var(--bg-dark); font-weight: 800; text-decoration: none; border-bottom: 2px solid var(--coral); padding-bottom: 3px; font-size: 0.75rem; cursor: pointer;">READ MORE</button>
                </div>
            </div>

            <!-- Blog Post 3 -->
            <div class="card fade-up" style="padding: 0; overflow: hidden; border-radius: 15px; animation-delay: 0.2s;">
                <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80" alt="Blog 3" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 25px;">
                    <span style="color: var(--coral); font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;">Design</span>
                    <h5 style="font-size: 1.2rem; margin: 10px 0;">Minimalism in Book Cover Design</h5>
                    <p style="font-size: 0.85rem; color: #777; line-height: 1.6; margin-bottom: 20px;">Less is more. Breaking down why white space and simple typography make for iconic covers.</p>
                    <button onclick="alert('Post coming soon!')" style="background: none; border: none; font-family: inherit; color: var(--bg-dark); font-weight: 800; text-decoration: none; border-bottom: 2px solid var(--coral); padding-bottom: 3px; font-size: 0.75rem; cursor: pointer;">READ MORE</button>
                </div>
            </div>
            
            <!-- Extra Feature: Newsletter -->
            <div class="card fade-up" style="grid-column: span 3; background: var(--bg-dark); color: white; display: flex; align-items: center; justify-content: space-between; padding: 60px;">
                <div style="max-width: 500px;">
                    <h2 style="font-size: 2.2rem; margin-bottom: 10px;">Stay Updated</h2>
                    <p style="color: #888;">Get the latest archives and tech news delivered to your inbox weekly.</p>
                </div>
                <div style="display: flex; gap: 10px; width: 400px;">
                    <input type="email" placeholder="enter your email" class="form-control" style="background: #222; border: 1px solid #333; color: white;">
                    <button class="btn-submit" style="white-space: nowrap;">Join Now</button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
