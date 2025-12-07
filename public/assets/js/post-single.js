// Check if there is any element marked with data-sticky
// If found, initialize Sticky.js to make it fixed on scroll
if (document.querySelector('[data-sticky]')) {
	new Sticky('[data-sticky]');
}
