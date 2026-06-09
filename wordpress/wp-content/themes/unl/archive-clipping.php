<?php get_header(); ?>
<article>
    <div class="container">
        <div class="n__post-meta">
            <h1 class="n__title"><?php the_archive_title(); ?></h1>
        </div>
        <main>
            <div class="n__archive-content">
                <div class="n__mansory">
                    <?php if (have_posts()):
                        while (have_posts()):
                            the_post(); ?>
                            <a target="_blank" href="<?php echo get_field('link'); ?>">

                                <div class="n__clipping-card">
                                    <span class="n__clipping-date"><?php echo get_the_date(); ?></span>
                                    <h2 class="n__clipping-title"><?php the_title(); ?>
                                    </h2>
                                    <span class="n__clipping-font"><?php echo get_field('fonte'); ?></span>
                                </div>
                            </a>
                        <?php endwhile;
                    else: ?>
                        <p><?php _e('No posts found.'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</article>
<?php get_footer(); ?>