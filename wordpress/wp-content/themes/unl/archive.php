<?php

/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package UNL
 */

get_header();

/*ID*/
$archive_id = get_queried_object_id();

/*JSon Variable*/
$json_links = get_field('links_json', 'category_' . $archive_id);
?>

<main id="primary" class="site-main">

	<?php if (have_posts()) : ?>


		<div class="container">
			<!--Title-->
			<div class="row title-page py-3">
				<div class="col-12 col-md-8 mx-auto text-center">
					<?php
					the_archive_title('<h1 class="title title-g text-dark my-3" style="font-weight: 900;">', '</h1>');
					// the_archive_description('<div class="archive-description">', '</div>');
					?>
				</div>
			</div>

			<!--List Articles-->

			<?php if ($json_links) : // se houver rss e/ou jsons para ir ler: 
			?>

				<!-- ajax loader -->
				<div id="resultados_ajax" class="row">
					<div id="loader_ajax" class="loading py-5 text-center"><img class="py-5" style="width: 80px;" src="<?php echo home_url() . '/wp-content/uploads/2024/01/loading.gif'; ?>" alt="Loading"></div>
				</div>

				<?php

				// preenchemos um array com os vários links, começando pelo próprio site onde estamos:
				$array_de_links_json = [[home_url() . '/wp-json/wp/v2/posts?_embed&categories=' . $archive_id . '&lang=pt-pt', false]];
				$array_de_links_rss = [];

				// e começamos com uma string - que vamos usar depois pra fazer comtas:
				$result1 = 'result' . "1";

				// por cada link que tivermos:
				foreach ($json_links as $json_link) :
					// vamos enchendo os arrays com os links, dividindo consoante se é rss ou json:
					if (!$json_link['rss']) {
						array_push($array_de_links_json, [$json_link['link'], $json_link['rss']]);
					} else {
						array_push($array_de_links_rss, [$json_link['link'], $json_link['rss']]);
					}
				endforeach;

				// var_dump($array_de_links_json);
				// var_dump($array_de_links_rss);
				?>

				<script>
					// request JSON:

					// para escrever os nomes em PT, da forma mais fácil :-)
					function getMonthName(month) {
						const monthNames = [
							'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
							'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
						];
						return monthNames[month];
					}

					//  função que formata cada notícia e a devolve 'bonitinha':
					function faz_me_divs(dados_em_json) {
						let novidades_innovation = '';
						dados_em_json.forEach(element => {
							// criamos um timestamp para cada div, para poder ordenar depois:
							let data_timestamp = Date.parse(element.date);
							// console.log("data_timestamp: ", data_timestamp);
							novidades_innovation += '<div id="timestamp_' + data_timestamp + '"class="post_' + element.id + ' post-request d-flex align-items-center col-12 py-4 border-top" data-url="' + element.guid.rendered + '">';
							if (element._embedded['wp:featuredmedia'][0].source_url != undefined) {
								novidades_innovation += '<div class="thumbnail">';
								novidades_innovation += '<img src="' + element._embedded['wp:featuredmedia'][0].source_url + '" alt="' + element.title.rendered + '">';
								novidades_innovation += '</div>';
							}
							novidades_innovation += '<div class="content-box p-3">';
							novidades_innovation += '<h2>';
							novidades_innovation += '<a class="c-black post-list-title fw-bold fs-4 text-decoration-none" href="' + element.link + '" target="_blank">';
							novidades_innovation += element.title.rendered;
							novidades_innovation += '</a>';
							novidades_innovation += '</h2>';

							// e tratamos a data de forma a poder escrevê-la de qualquer forma:
							let data_orig = new Date(data_timestamp);
							let data_formatada = formata_as_datas(data_orig);

							// para a ecrever num p:
							novidades_innovation += '<p class="date c-gray">' + data_formatada + '</p>';

							// se quisermos ter tags também:
							// element._embedded['wp:term'].forEach(tag => {
							//     if (tag.length > 0) {
							//         tag.forEach(tag_nome => {
							//             // console.log(tag_nome);
							//             novidades_innovation += '<span>' + tag_nome.name + '</span>';
							//         });
							//     }
							// });
							novidades_innovation += '</div>';
							novidades_innovation += '</div>';
							novidades_innovation += '</hr>';
						});
						return novidades_innovation;

						// e corremos a nossa função de ordenação:
						// ordena_por_datas();
					}

					// console.log('quantos links?', <?php // echo count($array_de_links_json); 
														?>);

					// os nossos urls para o javascript, criados com php ;-)
					const urls_json = [<?php foreach ($array_de_links_json as $key => $arr) {
											echo '"' . $arr[0];
											if ($key < count($array_de_links_json) - 1) {
												echo '",';
											} else {
												echo '"';
											}
										} ?>];

					// console.log('urls_json', urls_json);



					// uma função (async) que vai buscar os conteúdos dos vários json:
					const getDataJson = async () => {
						// console.log(urls_json);
						// setLoading(true);

						// por cada link que tivermos, vamos buscar os dados e ficamos com eles em json:
						const [<?php $count = 1;
								foreach ($array_de_links_json as $key => $arr) {
									echo 'result' . $count;
									if ($key < count($array_de_links_json) - 1) {
										echo ',';
									} else {
										echo '';
									}
									$count++;
								} ?>] = await Promise.all(
							urls_json.map((url) => fetch(url).then((res) => res.json()))
						);

						// juntamos os dados todos, num array de objectos:
						let tudo_junto =
							<?php
							$count = 2;
							if (count($array_de_links_json) > 1) {
								$js = 'result1';
								for ($i = 2; $i < count($array_de_links_json); $i++) {
									$js .= '.concat(result' . $i . ')';
									$count++;
								}
								$js .= ';';
							} else {

								$js = 'result1;';
							}
							echo $js; ?>
						// console.log("tudo_junto: ", tudo_junto);
						// console.log(faz_me_divs(tudo_junto));

						// e mandamos os dados todos juntos para a função que faz o output:
						jQuery('#resultados_ajax').append(faz_me_divs(tudo_junto));

						// removemos o loader:
						jQuery('#loader_ajax').remove();

						// e ordenamos tudo por datas:
						ordena_por_datas();

					};

					getDataJson();

					// para ir buscar RSS:
					// os nossos urls para o javascript, criados com php ;-)
					const links_rss = [<?php foreach ($array_de_links_rss as $key => $arr) {
											echo '"' . $arr[0];
											if ($key < count($array_de_links_json) - 1) {
												echo '",';
											} else {
												echo '"';
											}
										} ?>];

					// por cada link que tivermos de RSS:
					links_rss.forEach(RSS_URL => {

						// console.log("fetching rss -> ", RSS_URL);
						fetch(RSS_URL)
							.then(response => response.text())
							.then(str => new window.DOMParser().parseFromString(str, "text/xml"))
							.then(data => {
								// console.log(data);
								const items = data.querySelectorAll("item");
								let html = ``;
								items.forEach(el => {
									let data_timestamp = Date.parse(el.querySelector("pubDate").innerHTML);
									// console.log("timestamp rss -> ", data_timestamp);

									let data_formatada = formata_as_datas(data_timestamp);

									html += `
        <div class="post-request d-flex align-items-center col-12 py-4 border-top" id="timestamp_${data_timestamp}" data-url="${el.querySelector("link").innerHTML}">
			<!--<div class="thumbnail">-->
				<!--<img src="#" alt="${el.querySelector("title").innerHTML}">-->
			<!--</div>-->
			<div class="content-box p-3">
				<h2>
					<a class="c-black post-list-title fw-bold fs-4 text-decoration-none" href="${el.querySelector("link").innerHTML}" target="_blank" rel="noopener">
					${el.querySelector("title").innerHTML}
					</a>
				</h2>
				<p class="date c-gray">${data_formatada}</p>
			</div>
		</div>
		`;
								});
								div_p_inject = document.getElementById("resultados_ajax");
								div_p_inject.insertAdjacentHTML("beforeend", html);
								jQuery('#loader_ajax').remove();
								ordena_por_datas();
							});
					});

					// jQuery("body").on('DOMSubtreeModified', "#resultados_ajax", function() {

					function formata_as_datas(timestamps) {
						let data_timestamp = timestamps;
						// console.log("timestamp rss -> ", data_timestamp);

						// tratamos as datas
						let data_orig = new Date(data_timestamp);
						// Extraia o dia, mês e ano
						let day = data_orig.getDate();
						let month = data_orig.getMonth(); // Lembre-se que os meses são de 0 a 11 em JavaScript
						let year = data_orig.getFullYear();
						let monthName = getMonthName(month);
						// Crie a string de data no formato 'dd de m de AAAA'
						let data_formatada = `${day} de ${monthName} de ${year}`;

						return data_formatada;
					}


					function ordena_por_datas() {
						var mylist = jQuery('#resultados_ajax');
						var listitems = mylist.children('div').get();
						listitems.sort(function(a, b) {
							var compA = jQuery(a).attr('id').toUpperCase();
							var compB = jQuery(b).attr('id').toUpperCase();
							return (compA > compB) ? -1 : (compA < compB) ? 1 : 0;
						})
						jQuery.each(listitems, function(idx, itm) {
							// console.log(itm);
							mylist.append(itm);
						});
					};
					// });
				</script>


			<?php else : ?>
				<div class="row list-articles mb-5">
					<?php
					while (have_posts()) :
						the_post();

						get_template_part('template-parts/content', 'archive');

					endwhile;

					the_posts_navigation();
					?>
				</div>
			<?php endif; ?>



		</div>


	<?php
	else :

		get_template_part('template-parts/content', 'none');

	endif;
	?>

</main><!-- #main -->

<?php
get_footer();
