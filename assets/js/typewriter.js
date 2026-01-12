// Typewriter effect function for terminal-like typing
function typeWriter(element, text, speed = 50, cursor = '_') {
    let i = 0;
    element.innerHTML = '';
    element.style.position = 'relative';
    function type() {
        if (i < text.length) {
            element.innerHTML = text.substring(0, i + 1) + '<span class="cursor">' + cursor + '</span>';
            i++;
            setTimeout(type, speed);
        } else {
            element.innerHTML = text; // Remove cursor when done
        }
    }
    type();
}

// Function to apply typewriter to multiple elements
function applyTypewriter(selector, speed = 50) {
    const elements = document.querySelectorAll(selector);
    elements.forEach((el, index) => {
        const text = el.textContent;
        el.textContent = '';
        setTimeout(() => {
            typeWriter(el, text, speed);
        }, index * 500); // Stagger start
    });
}

// Usage: applyTypewriter('.typewriter');