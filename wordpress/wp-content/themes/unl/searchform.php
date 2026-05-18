<?php

/**
 * Search form template.
 *
 * @package UNL
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="header-search-field"><?php esc_html_e('Search for:', 'unl'); ?></label>
    <input
        type="search"
        id="header-search-field"
        class="search-field"
        placeholder="<?php esc_attr_e('Search...', 'unl'); ?>"
        value="<?php echo esc_attr(get_search_query()); ?>"
        name="s" />
    <button type="submit" class="search-submit" aria-label="<?php esc_attr_e('Search', 'unl'); ?>">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 97.23 97.23" aria-hidden="true" focusable="false">
            <g>
                <path d="m86.65,10.58c-14.11-14.11-37.07-14.11-51.18,0-6.84,6.84-10.6,15.92-10.6,25.59,0,7.64,2.36,14.91,6.71,20.99L1.76,86.99c-2.34,2.34-2.34,6.14,0,8.49,1.17,1.17,2.71,1.76,4.24,1.76s3.07-.59,4.24-1.76l29.82-29.82c6.26,4.46,13.62,6.7,20.99,6.7,9.27,0,18.54-3.53,25.59-10.58,14.11-14.11,14.11-37.07,0-51.18Zm-8.49,42.7c-9.43,9.43-24.78,9.43-34.21,0-4.57-4.57-7.09-10.64-7.09-17.11s2.52-12.54,7.09-17.11c4.72-4.72,10.91-7.07,17.11-7.07s12.39,2.36,17.11,7.07c9.43,9.43,9.43,24.78,0,34.21Z" />
            </g>
        </svg>
    </button>
</form>