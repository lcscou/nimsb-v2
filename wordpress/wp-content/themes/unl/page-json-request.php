<?php


get_header();
?>

<main id="primary" class="site-main">

    <!--Breadcrumb-->
    <?php if (!is_front_page()) { ?>
        <div class="container-fluid breadcrumbs pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <?php
                        if (function_exists('custom_wp_breadcrumbs')) {
                            custom_wp_breadcrumbs();
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <!--Page Title-->
    <?php if (!is_front_page() && !get_field('title')) : ?>
        <div class="container">
            <div class="row title-page py-3">
                <div class="col-12 col-md-8 mx-auto text-center">
                    <h1 class="title title-g text-dark my-3 unl-heading"><?php echo get_the_title(); ?></h1>
                </div>
            </div>
        </div>
    <?php elseif (get_field('title')) : ?>
        <div class="container">
            <div class="row title-page py-3">
                <div class="col-12 col-md-8 mx-auto text-center">
                    <h1 class="title title-g text-dark my-3 unl-heading"><?php echo get_field('title'); ?></h1>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container-fluid">
        <div class="container">
            <div id="resultados_ajax" class="row">
                <div class="loading py-5 text-center"><img class="py-5" style="width: 80px;" src="<?php echo home_url() . '/wp-content/uploads/2024/01/loading.gif'; ?>" alt="Loading"></div>
            </div>
        </div>
    </div>

</main><!-- #main -->

<script>
    // request JSON:

    function faz_me_divs(dados_em_json) {
        let novidades_innovation = '';
        dados_em_json.forEach(element => {
            let data_timestamp = Date.parse(element.date);
            console.log("data_timestamp: ", data_timestamp);
            novidades_innovation += '<div id="timestamp_' + data_timestamp + '"class="post_' + element.id + ' post-request d-flex align-items-center col-12 mb-3 py-4 border-top" data-url="' + element.guid.rendered + '">';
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
            let data_orig = new Date(data_timestamp);
            let data_formatada = data_orig.getDate() + "/" + parseInt(data_orig.getMonth() + 1) + "/" + data_orig.getFullYear();
            novidades_innovation += '<p class="date c-gray">' + data_formatada + '</p>';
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
    }
    const urls = [<?php echo "'" . home_url() . '/wp-json/wp/v2/posts?_embed&categories=3&lang=pt-pt' . "'"; ?>, "https://novainnovation.unl.pt/wp-json/wp/v2/posts?_embed&categories=47&lang=pt-pt", "https://novacultura.unl.pt/wp-json/wp/v2/posts?_embed&categories=3&lang=pt-pt"];

    const getData = async () => {
        console.log(urls);
        // setLoading(true);
        const [result1, result2, result3] = await Promise.all(
            urls.map((url) => fetch(url).then((res) => res.json()))
        );
        // setLoading(false);
        // setDataOne(result1);
        // setDataTwo(result2);
        let tudo_junto = result1.concat(result2).concat(result3);
        tudo_junto.sort(function(a, b) {
            return new Date(b.date) - new Date(a.date);
        });
        console.log(tudo_junto);
        console.log(faz_me_divs(tudo_junto));
        jQuery('#resultados_ajax').html(faz_me_divs(tudo_junto));
    };

    getData();
</script>



<?php
get_footer();
