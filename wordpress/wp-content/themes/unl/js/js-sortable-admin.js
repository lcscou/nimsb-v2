

(function ($) {

    $(document).ready(function () {
        
        $('#entity-queue').sortable({
            items: '.list-group-item',
            opacity: 0.6,
            cursor: 'move',
            axis: 'y',
            update: function (event, ui) {
                // Aqui, você pode capturar a nova ordem dos elementos
                var novaOrdem = $(this).sortable('toArray');
                var post_id = $(this).attr('post_id');
                console.log(event, ui);
                // let posts_agora = $('.list-group-item');
                let posts_p_enviar = [];
                $('.list-group-item').each(function( index ) {
                    posts_p_enviar[index] = {post: $(this).attr('post_id'), index: index};
                });
                console.log('posts_p_enviar', posts_p_enviar);
                // Envie as informações de reordenação para o servidor (via AJAX) e atualize o banco de dados
                $.ajax({
                    type: 'POST',
                    url: '/projetos/unl/wp-admin/admin-ajax.php', // URL para o seu endpoint de manipulação
                    data: {
                        action: 'atualizar_ordem_fila',
                        ordem: posts_p_enviar
                    }
                });
            }
        });

    });

}(jQuery)); 
