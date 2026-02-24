<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SDP_Duplicator {

    public function __construct() {
        add_filter( 'post_row_actions', [ $this, 'add_duplicate_link' ], 10, 2 );
        add_filter( 'page_row_actions', [ $this, 'add_duplicate_link' ], 10, 2 );
        add_action( 'admin_action_sdp_duplicate_post', [ $this, 'duplicate_post' ] );
    }

    public function add_duplicate_link( $actions, $post ) {

        if ( ! current_user_can( 'edit_post', $post->ID ) ) {
            return $actions;
        }

        $url = wp_nonce_url(
            admin_url( 'admin.php?action=sdp_duplicate_post&post=' . $post->ID ),
            'sdp_duplicate_nonce_' . $post->ID
        );
 
        $actions['sdp_duplicate'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Duplicate', 'smart-duplicate-page' ) . '</a>';

        return $actions;
    }

    public function duplicate_post() {

        if ( ! isset( $_GET['post'] ) ) {
            wp_die( esc_html__( 'No post to duplicate.', 'smart-duplicate-page' ) );
        }

         
        $post_id = isset($_GET['post']) ? absint( $_GET['post'] ) : 0;

        if ( ! isset( $_GET['_wpnonce'] ) || 
             ! wp_verify_nonce( $_GET['_wpnonce'], 'sdp_duplicate_nonce_' . $post_id ) ) {
            wp_die( esc_html__( 'Security check failed.', 'smart-duplicate-page' ) );
        }

        $post = get_post( $post_id );

        if ( ! $post ) {
            wp_die( esc_html__( 'Post not found.', 'smart-duplicate-page' ) );
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            wp_die( esc_html__( 'You are not allowed to duplicate this post.', 'smart-duplicate-page' ) );
        }

        $new_post_args = [
            'post_title'   => $post->post_title . ' (Copy)',
            'post_content' => $post->post_content,
            'post_excerpt' => $post->post_excerpt,
            'post_status'  => 'draft',
            'post_type'    => $post->post_type,
            'post_author'  => get_current_user_id(),
        ];

        $new_post_id = wp_insert_post( $new_post_args );

        if ( is_wp_error( $new_post_id ) ) {
            wp_die( esc_html__( 'Error creating duplicate.', 'smart-duplicate-page' ) );
        }

        // Copy taxonomies
        $taxonomies = get_object_taxonomies( $post->post_type );

        foreach ( $taxonomies as $taxonomy ) {
            $terms = wp_get_object_terms( $post_id, $taxonomy, [ 'fields' => 'ids' ] );
            wp_set_object_terms( $new_post_id, $terms, $taxonomy );
        }

        // Copy meta (excluding some system keys)
        $meta = get_post_meta( $post_id );

        foreach ( $meta as $key => $values ) {

            if ( in_array( $key, ['_edit_lock', '_edit_last'] ) ) {
                continue;
            }

            foreach ( $values as $value ) {
                add_post_meta(
                    $new_post_id,
                    $key,
                    maybe_unserialize( $value )
                );
            }
        }

        wp_safe_redirect(
            admin_url( 'post.php?action=edit&post=' . $new_post_id )
        );
        exit;
    }
}