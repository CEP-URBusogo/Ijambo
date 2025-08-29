/**
 * CEP UR Busogo Campus - Enhanced JavaScript
 * 
 * Features:
 * - Mobile navigation toggle
 * - Back to top functionality
 * - Dark mode toggle with localStorage persistence
 * - Read more/less buttons
 * - Image slider with auto-advance
 * - AJAX comment system
 * 
 * @author CEP UR Busogo Campus Development Team
 * @version 2.0
 */

'use strict';

/**
 * Initialize all functionality when DOM is ready
 */
document.addEventListener('DOMContentLoaded', function() {
  // 1) Mobile Nav Toggle
  const nav = document.querySelector("nav ul");
  if (nav) {
    const toggleBtn = document.createElement("button");
    toggleBtn.textContent = "☰ Menu";
    toggleBtn.classList.add("nav-toggle");
    toggleBtn.setAttribute("aria-label", "Toggle navigation");
    nav.parentNode.insertBefore(toggleBtn, nav);
    toggleBtn.addEventListener("click", () => nav.classList.toggle("open"));
  }

  // 2) Back to Top
  const backBtn = document.createElement("button");
  backBtn.innerHTML = "⬆ Top";
  backBtn.classList.add("back-to-top");
  document.body.appendChild(backBtn);
  window.addEventListener("scroll", () => {
    backBtn.style.display = window.scrollY > 200 ? "block" : "none";
  });
  backBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

  // 3) Dark Mode
  const darkBtn = document.createElement("button");
  darkBtn.classList.add("dark-toggle");
  document.body.appendChild(darkBtn);
  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark") { document.body.classList.add("dark-mode"); darkBtn.textContent = "☀️ Light"; }
  else { darkBtn.textContent = "🌙 Dark"; }
  darkBtn.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");
    const isDark = document.body.classList.contains("dark-mode");
    localStorage.setItem("theme", isDark ? "dark" : "light");
    darkBtn.textContent = isDark ? "☀️ Light" : "🌙 Dark";
  });

  // 4) Read More (works for all buttons)
  document.querySelectorAll(".readMoreBtn").forEach(btn => {
    btn.addEventListener("click", () => {
      const p = btn.previousElementSibling;                 // paragraph just before button
      const more = p ? p.querySelector(".moreText") : null; // find .moreText inside it
      if (!more) return;
      const isOpen = more.style.display === "inline";
      more.style.display = isOpen ? "none" : "inline";
      btn.textContent = isOpen ? "Read More" : "Read Less";
    });
  });

  // 5) Slider (uses hidden .gallery images)
  const slider = document.querySelector("#gallery .slider");
  const sliderImg = document.getElementById("slider-img");
  if (slider && sliderImg) {
    const prevBtn = slider.querySelector(".prev");
    const nextBtn = slider.querySelector(".next");

    const galleryImgs = Array.from(document.querySelectorAll("#gallery .gallery img"));
    let images = galleryImgs.length ? galleryImgs.map(img => img.getAttribute("src").trim()) : [sliderImg.getAttribute("src")];
    let current = 0, timer;

    function show(i) {
      if (!images.length) return;
      current = (i + images.length) % images.length;
      sliderImg.style.opacity = 0;
      setTimeout(() => { sliderImg.src = images[current]; sliderImg.style.opacity = 1; }, 200);
    }
    function next() { show(current + 1); }
    function prev() { show(current - 1); }
    function start() { stop(); timer = setInterval(next, 5000); }
    function stop() { if (timer) clearInterval(timer); }

    nextBtn && nextBtn.addEventListener("click", () => { next(); start(); });
    prevBtn && prevBtn.addEventListener("click", () => { prev(); start(); });
    show(0); start();
  }
});

/**
 * Comment System Module
 * Handles AJAX comment submission, loading, and deletion
 */
(function() {
    'use strict';
    
    // Wait for jQuery to be available
    $(document).ready(function() {
        const $commentsList = $('#commentsList');
        const $commentForm = $('#commentForm');
        const $commentTextarea = $('#comment');
        const $authorName = $('#author_name');
        const $staticComments = $('#staticComments');
        
        /**
         * Load comments from server via AJAX
         * Falls back to static comments if AJAX fails
         */
        function loadComments() {
            $commentsList.html('<p>Loading comments...</p>');
            
            $.get('get_comments.php')
                .done(function(html) {
                    $commentsList.html(html);
                    $staticComments.hide();
                    bindDeleteButtons();
                })
                .fail(function(xhr, status, error) {
                    console.error('Failed to load comments:', error);
                    $commentsList.html('<p style="color: orange;">Unable to load comments. Showing cached version below.</p>');
                    $staticComments.show();
                });
        }
        
        /**
         * Bind delete button events (for admin users)
         */
        function bindDeleteButtons() {
            $commentsList.find('.deleteBtn').off('click').on('click', function() {
                const commentId = $(this).data('id');
                
                if (!commentId) {
                    alert('Invalid comment ID');
                    return;
                }
                
                if (confirm('Are you sure you want to delete this comment?')) {
                    deleteComment(commentId);
                }
            });
        }
        
        /**
         * Delete a comment by ID
         * @param {number} commentId - The ID of the comment to delete
         */
        function deleteComment(commentId) {
            $.post('delete_comments.php', { id: commentId })
                .done(function(response) {
                    try {
                        const data = typeof response === 'string' ? JSON.parse(response) : response;
                        if (data.success) {
                            showMessage('Comment deleted successfully', 'success');
                        } else {
                            showMessage(data.message || 'Failed to delete comment', 'error');
                        }
                    } catch (e) {
                        // Handle legacy 'ok' response
                        showMessage('Comment deleted', 'success');
                    }
                })
                .fail(function(xhr, status, error) {
                    console.error('Delete comment error:', error);
                    showMessage('Failed to delete comment. Please try again.', 'error');
                })
                .always(function() {
                    loadComments();
                });
        }
        
        /**
         * Show temporary message to user
         * @param {string} message - The message to display
         * @param {string} type - Type of message (success, error, info)
         */
        function showMessage(message, type = 'info') {
            const $messageDiv = $('<div>').
                addClass('temp-message')
                .addClass('temp-message-' + type)
                .text(message)
                .css({
                    position: 'fixed',
                    top: '20px',
                    right: '20px',
                    padding: '10px 20px',
                    borderRadius: '5px',
                    zIndex: '1001',
                    backgroundColor: type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db',
                    color: 'white'
                });
            
            $('body').append($messageDiv);
            
            setTimeout(function() {
                $messageDiv.fadeOut(500, function() {
                    $(this).remove();
                });
            }, 3000);
        }
        
        /**
         * Simple comment form submission
         */
        $commentForm.on('submit', function(e) {
            e.preventDefault();
            
            const comment = $commentTextarea.val().trim();
            
            // Simple validation
            if (!comment) {
                alert('Please write a comment!');
                $commentTextarea.focus();
                return;
            }
            
            if (comment.length > 1000) {
                alert('Comment too long (max 1000 characters)');
                return;
            }
            
            // Disable form during submission
            const $submitBtn = $(this).find('button[type="submit"]');
            const originalText = $submitBtn.text();
            $submitBtn.prop('disabled', true).text('Sending...');
            
            // Submit comment
            $.post('save_comment.php', { comment: comment })
                .done(function(response) {
                    try {
                        const data = typeof response === 'string' ? JSON.parse(response) : response;
                        
                        if (data.success) {
                            alert('Comment submitted successfully!');
                            $commentTextarea.val('');
                            loadComments();
                            location.reload(); // Refresh to show new comment
                        } else {
                            alert(data.message || 'Failed to submit comment');
                        }
                    } catch (e) {
                        alert('Comment submitted!');
                        $commentTextarea.val('');
                        location.reload();
                    }
                })
                .fail(function(xhr, status, error) {
                    console.error('Comment submission error:', error);
                    alert('Failed to submit comment. Please try again.');
                })
                .always(function() {
                    $submitBtn.prop('disabled', false).text(originalText);
                });
        });
        
        // Initialize comments loading
        loadComments();
    });
})();
