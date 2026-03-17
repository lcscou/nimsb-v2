<?php
/**
 * Template Name: Oeiras Life Science Campus
 * Description: A custom page template showcasing Oeiras Life Science Campus.
 */

get_header();

$side_nav = get_field('side_navigation');

?>

<main id="primary" class="site-main oeiras-life-science-campus">
	<!-- Side Navigation -->
	<?php if( $side_nav && $side_nav['navigation_items'] ) { ?>
		<nav class="inner__menu">
			<ul class="inner__menu--items js-menu-items">
			</ul>
		</nav>

		<script defer>
			document.addEventListener('DOMContentLoaded', function () {
				const titlesH2 = document.querySelectorAll('#primary h1, #primary h2');
				const menuContainer = document.querySelector('.js-menu-items');

				// Filter for unique titles only
				const uniqueTitles = new Set();
				const sectionMap = new Map();

				titlesH2.forEach(title => {
					if (!uniqueTitles.has(title.textContent)) {
						uniqueTitles.add(title.textContent);

						const parentElement = title.parentElement;
						const idText = title.textContent
							.toLowerCase()
							.trim()
							.replace(/[^a-z0-9]+/g, '-')
							.replace(/^-+|-+$/g, '');

						parentElement.id = `section-${idText}`;

						// Create menu item
						const menuItem = document.createElement('li');
						menuItem.className = 'inner__menu--item';

						const menuLink = document.createElement('a');
						menuLink.className = 'inner__menu--link';
						menuLink.href = `#section-${idText}`;

						const circle = document.createElement('span');
						circle.className = 'inner__menu--link-circle';

						menuLink.appendChild(circle);
						menuLink.appendChild(document.createTextNode(title.textContent));
						menuItem.appendChild(menuLink);
						menuContainer.appendChild(menuItem);

						// Store in map for quick reference
						sectionMap.set(parentElement.id, { menuLink, circle });

						// Click event for smooth scrolling
						menuLink.addEventListener("click", function (event) {
							event.preventDefault();
							document.getElementById(parentElement.id).scrollIntoView({ behavior: 'smooth' });
						});

						// Initialize circle color
						circle.style.backgroundColor = 'transparent';
					}
				});

				// Function to check which section is in view
				function highlightActiveSection() {
					let currentSection = null;

					sectionMap.forEach((value, sectionId) => {
						const section = document.getElementById(sectionId);
						const rect = section.getBoundingClientRect();

						if (rect.top <= window.innerHeight * 0.2 && rect.bottom >= window.innerHeight * 0.2) {
							currentSection = sectionId;
						}
					});

					if (currentSection) {
						// Reset all circles
						document.querySelectorAll('.inner__menu--link-circle').forEach(circle => {
							circle.style.backgroundColor = 'transparent';
						});

						// Highlight the active one
						sectionMap.get(currentSection).circle.style.backgroundColor = '#00ffe8';
					}
				}

				// Run on scroll
				document.addEventListener('scroll', highlightActiveSection);

				// Run on load
				highlightActiveSection();
			});

		</script>
	<?php } ?>

	
	<?php
	while (have_posts()) :
		the_post();

		get_template_part('template-parts/content', 'page');

	endwhile; // End of the loop.
	?>

</main><!-- #main -->

<?php
get_footer();
