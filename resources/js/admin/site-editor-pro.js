(function() {
	'use strict';
	
	if (typeof digiflashProBtn === 'undefined') {
		return;
	}
	
	let observer = null;
	
	function createProButton() {
		// Create the navigation item
		const listItem = document.createElement('div');
		listItem.role = 'listitem';
		
		// Create the pro navigation item
		const proNavItem = document.createElement('div');
		proNavItem.className = 'digiflash-pro-nav-item';
		
		// Create the button
		const proBtn = document.createElement('a');
		proBtn.href = digiflashProBtn.url;
		proBtn.target = '_blank';
		proBtn.rel = 'noopener noreferrer';
		proBtn.className = 'digiflash-pro-btn';
		
		proBtn.innerHTML = `
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 250 512"><polygon points="250 202.2535 126.5277 202.2535 188.0896 0 0 309.7465 123.4723 309.7465 61.9104 512 250 202.2535" fill="#ffd83b"/></svg>
			<span class="digiflash-pro-text">${digiflashProBtn.text}</span>
			<span class="digiflash-pro-badge">Pro</span>
		`;
		
		// Assemble the structure
		proNavItem.appendChild(proBtn);
		listItem.appendChild(proNavItem);
		
		return listItem;
	}
	
	function addProButton() {
		// Look for the site editor sidebar navigation
		const navContainer = document.querySelector('.components-item-group.edit-site-sidebar-navigation-screen-main');
		
		// Check if button already exists
		if (navContainer && !document.querySelector('.digiflash-pro-nav-item')) {
			const proButton = createProButton();
			navContainer.appendChild(proButton);
		}
	}
	
	function initProButton() {
		// Try to add button immediately
		addProButton();
		
		// Set up MutationObserver to watch for navigation changes
		if (observer) {
			observer.disconnect();
		}
		
		observer = new MutationObserver(function(mutations) {
			let shouldRecheck = false;
			
			mutations.forEach(function(mutation) {
				// Check if navigation container was added/removed
				if (mutation.type === 'childList') {
					const addedNodes = Array.from(mutation.addedNodes);
					const removedNodes = Array.from(mutation.removedNodes);
					
					// Check if any navigation-related elements were added/removed
					const hasNavChanges = [...addedNodes, ...removedNodes].some(node => {
						return node.nodeType === 1 && (
							node.classList && (
								node.classList.contains('edit-site-sidebar-navigation-screen-main') ||
								node.classList.contains('components-item-group') ||
								node.querySelector && node.querySelector('.edit-site-sidebar-navigation-screen-main')
							)
						);
					});
					
					if (hasNavChanges) {
						shouldRecheck = true;
					}
				}
			});
			
			if (shouldRecheck) {
				// Small delay to ensure DOM is settled
				setTimeout(addProButton, 100);
			}
		});
		
		// Start observing
		observer.observe(document.body, {
			childList: true,
			subtree: true
		});
	}
	
	// Listen for browser navigation (back/forward buttons)
	window.addEventListener('popstate', function() {
		setTimeout(addProButton, 200);
	});
	
	// Listen for programmatic navigation (site editor route changes)
	const originalPushState = history.pushState;
	const originalReplaceState = history.replaceState;
	
	history.pushState = function() {
		originalPushState.apply(history, arguments);
		setTimeout(addProButton, 200);
	};
	
	history.replaceState = function() {
		originalReplaceState.apply(history, arguments);
		setTimeout(addProButton, 200);
	};
	
	// Start when ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initProButton);
	} else {
		initProButton();
	}
	
	// Cleanup on page unload
	window.addEventListener('beforeunload', function() {
		if (observer) {
			observer.disconnect();
		}
	});
})();