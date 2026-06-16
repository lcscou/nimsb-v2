<?php

/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package UNL
 */

get_header();

$side_nav = get_field('side_navigation');

?>

<main id="primary" class="site-main">
	<!-- Side Navigation -->

	<?php if ($side_nav && $side_nav['navigation_items']) { ?>
		<nav class="inner__menu">
			<ul class="inner__menu--items js-menu-items">
				<?php
				if ($side_nav['sidebar_links']) {
					$links_side = $side_nav['sidebar_links'];
					foreach ($links_side as $link) { ?>
						<li class="inner__menu--item">
							<a class="inner__menu--link" href="#<?php echo $link['id']; ?>">
								<span class="inner__menu--link-circle" style="background-color: transparent;"></span><?php echo $link['label']; ?>
							</a>
						</li>
				<?php }
				}

				?>
			</ul>
		</nav>



		<script defer>
			document.addEventListener('DOMContentLoaded', function() {
				const sectionMap = new Map();

				// Associa os links existentes manualmente
				document.querySelectorAll('.inner__menu--link').forEach(link => {
					const targetId = link.getAttribute('href').replace('#', '');
					const circle = link.querySelector('.inner__menu--link-circle');
					if (document.getElementById(targetId)) {
						sectionMap.set(targetId, {
							menuLink: link,
							circle
						});
					}
				});

				function highlightActiveSection() {
					let currentSection = null;

					sectionMap.forEach((value, sectionId) => {
						const section = document.getElementById(sectionId);
						const rect = section.getBoundingClientRect();

						// Se a parte superior da seção passou pelo topo e ainda não saiu da tela
						if (rect.top <= window.innerHeight * 0.2 && rect.bottom >= window.innerHeight * 0.2) {
							currentSection = sectionId;
						}
					});

					if (currentSection) {
						// Remove active de todos
						document.querySelectorAll('.inner__menu--link').forEach(link => link.classList.remove('active'));
						document.querySelectorAll('.inner__menu--link-circle').forEach(circle => {
							circle.style.backgroundColor = 'transparent';
						});

						// Adiciona active ao atual
						const {
							menuLink,
							circle
						} = sectionMap.get(currentSection);
						menuLink.classList.add('active');
						circle.style.backgroundColor = '#00ffe8';
					}
				}

				// Quando rolar
				document.addEventListener('scroll', highlightActiveSection);

				// Quando carregar a página (já com o scroll posicionado)
				window.addEventListener('load', highlightActiveSection);
				highlightActiveSection(); // chamada inicial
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
